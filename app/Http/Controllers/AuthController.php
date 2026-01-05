<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Responses\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
  use ApiResponse;

  // POST /api/auth/token
  public function issueToken(Request $request)
  {
    $validated = $request->validate([
      'email'       => ['required','email'],
      'password'    => ['required'],
      'device_name' => ['required','string','max:100'],
    ]);

    $user = \App\Models\User::where('email', $validated['email'])->first();

    if (! $user || ! Hash::check($validated['password'], $user->password)) {
      return $this->error('Credenciales inválidas', 401);
    }

    //$abilities = ['pawn:read']; // Ajusta según rol. Puedes usar ['*'] durante desarrollo
    $abilities = ['*']; // Ajusta según rol. Puedes usar ['*'] durante desarrollo
    $token = $user->createToken($validated['device_name'], $abilities);

    return $this->success([
      'access_token' => $token->plainTextToken,
      'token_type'   => 'Bearer',
    ], 'Token emitido');
  }

  // GET /api/me
  public function me(Request $request)
  {
    return $this->success($request->user(), 'Usuario autenticado');
  }

  // POST /api/auth/token/revoke
  /* public function revokeCurrentToken(Request $request)
  {
      $request->user()?->currentAccessToken()?->delete();
      return $this->success(null, 'Token revocado');
  } */

  // Login "stateful" para Vue3 (cookies + sesion) sin token
  public function loginWeb(Request $request)
  {
    $credentials = $request->validate([
        'email'    => ['required','email'],
        'password' => ['required'],
    ]);

    if (! Auth::attempt($credentials)) {
        return $this->error('Credenciales inválidas', 401);
    }

    $request->session()->regenerate();

    return $this->success(Auth::user(), 'Login web exitoso');
  }

  public function logoutWeb(Request $request)
  {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return $this->success(null, 'Logout web exitoso');
  }

}