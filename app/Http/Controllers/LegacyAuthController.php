<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Responses\ApiResponse;
use Illuminate\Support\Facades\DB;

class LegacyAuthController extends Controller
{

    use ApiResponse;

    /**
     * Login para el CRM
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        // Device name por defecto
        $deviceName = $data['device_name'] ?? 'web-browser';

        // Buscar usuario por email
        $user = User::where('email', $data['email'])->first();

        if (!$user) {
            return $this->error('Credenciales inválidas', 401);
        }

        // Verificar si el usuario está inactivo
        if ($user->isInactive()) {
            return $this->error('Usuario bloqueado o inactivo', 403);
        }

        // Verificar contraseña
        if (!Hash::check($data['password'], $user->password)) {
            return $this->error('Credenciales inválidas', 401);
        }

        // Actualizar último login
        $user->last_login_at = now();
        $user->save();

        // Obtener abilities según el rol
        $abilities = $this->abilitiesFor($user);

        // Crear token de acceso
        $token = $user->createToken($deviceName, $abilities);

        return $this->success([
            'access_token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'sede_id' => $user->sede_id,
            ],
            'abilities' => $abilities,
        ], 'Login exitoso');
    }

    /**
     * Obtener abilities según el rol del usuario
     * 
     * @param User $user
     * @return array
     */
    protected function abilitiesFor(User $user): array
    {
        return match ($user->role) {
            'admin' => ['*'], // Acceso total
            'gerente' => [
                'leads:*',
                'clientes:*',
                'campanas:*',
                'reportes:*',
                'usuarios:read',
                'productos:*',
                'servicios:*',
            ],
            'vendedor' => [
                'leads:*',
                'clientes:*',
                'campanas:read',
                'interacciones:*',
                'productos:read',
                'servicios:read',
            ],
            'usuario' => [
                'leads:read',
                'clientes:read',
                'productos:read',
                'servicios:read',
            ],
            default => ['leads:read'],
        };
    }

    public function me(Request $request)
    {
        return $this->success($request->user());
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        // 1) Caso normal: ruta con auth:sanctum y token activo
        if ($user && method_exists($user, 'currentAccessToken')) {
            $pat = $user->currentAccessToken();
            if ($pat) {
                $pat->delete();
                return $this->success(null, 'Token revocado');
            }
        }

        // 2) Fallback: revocar por el Bearer recibido, aunque no haya pasado por auth:sanctum
        if ($bearer = $request->bearerToken()) {
            $parts = explode('|', $bearer, 2);
            $id = null;
            $plain = $bearer;
            if (count($parts) === 2) {
                $id = (int) $parts[0];
                $plain = $parts[1];
            }
            $hash = hash('sha256', $plain);

            $deleted = DB::table('personal_access_tokens')
                ->when($id, fn($q) => $q->where('id', $id))
                ->where('token', $hash)
                ->delete();

            if ($deleted) {
                return $this->success(null, 'Token revocado');
            }
        }

        // 3) Si llegaste por sesión web (loginWeb)
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return $this->success(null, 'Sesión cerrada');
        }

        return $this->error('No se encontró token ni sesión activa', 400);
    }

}