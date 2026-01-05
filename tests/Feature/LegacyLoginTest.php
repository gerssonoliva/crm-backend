<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LegacyLoginTest extends TestCase
{

  use RefreshDatabase;

  /** @test */
  public function legacy_md5_password_is_upgraded_on_login()
  {
      // Simula usuario con MD5
      $user = User::create([
          'tb_usuario_use' => 'usuario1',
          'tb_usuario_pas' => md5('Secret123'),
          'tb_usuario_cla' => 'Secret123',
          'tb_usuario_nom' => 'Juan',
          'tb_usuario_ape' => 'Pérez',
          'tb_usuario_ema' => 'jp@example.com',
          'tb_usuario_tel' => '999999',
          'tb_usuario_dir' => 'Direccion',
          'tb_usuario_dni' => '12345678',
          'tb_usuario_reg' => now(),
          'tb_usuario_mod' => now(),
          'tb_usuario_ultvis' => now(),
      ]);

      $res = $this->postJson('/api/auth/legacy/login', [
          'usuario' => 'usuario1',
          'password' => 'Secret123',
          'device_name' => 'phpunit',
      ]);

      $res->assertOk()->assertJsonPath('data.user.name', 'Juan Pérez');
      $user->refresh();
      $this->assertNotNull($user->password_laravel);
      $this->assertTrue(Hash::check('Secret123', $user->password_laravel));
  }

  /** @test */
  public function blocked_user_cannot_login()
  {
      $user = User::create([
          'tb_usuario_use' => 'usuario2',
          'tb_usuario_pas' => md5('Secret123'),
          'tb_usuario_nom' => 'Ana',
          'tb_usuario_ape' => 'García',
          'tb_usuario_ema' => 'ag@example.com',
          'tb_usuario_tel' => '999999',
          'tb_usuario_dir' => 'Direccion',
          'tb_usuario_dni' => '99999999',
          'tb_usuario_blo' => 1,
          'tb_usuario_reg' => now(),
          'tb_usuario_mod' => now(),
          'tb_usuario_ultvis' => now(),
      ]);

      $res = $this->postJson('/api/auth/legacy/login', [
          'usuario' => 'usuario2',
          'password' => 'Secret123',
          'device_name' => 'phpunit',
      ]);

      $res->assertStatus(403);
  }
  
}