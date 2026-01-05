<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Responses\ApiResponse;

class PasswordController extends Controller
{

  use ApiResponse;

  public function update(Request $request)
  {
    $data = $request->validate([
        'current_password' => ['required'],
        'new_password'     => ['required','min:8'],
    ]);

    $user = $request->user();

    // Verificar actual (puede ser hash moderno o legacy MD5)
    $ok = false;
    if ($user->password_laravel && Hash::check($data['current_password'], $user->password_laravel)) {
        $ok = true;
    } elseif (md5($data['current_password']) === $user->tb_usuario_pas) {
        $ok = true;
    }

    if (! $ok) {
        return $this->error('Contraseña actual incorrecta', 422);
    }

    $user->password_laravel = Hash::make($data['new_password']);
    $user->tb_usuario_pas = md5($data['new_password']); // opcional mantener mientras migras
    $user->tb_usuario_cla = null; // borra texto plano
    $user->force_password_reset = 0;
    $user->save();

    return $this->success(null, 'Contraseña actualizada');
  }

}