<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    use RefreshDatabase;

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /* 
     *  Test registrar en el api TDD productos
     */

    public function test_r_u()
    {
        $userData = [
            'name' => 'Test Usuario francisco',
            'email' => Str::random(5) . '@example.com',
            'password' => 'p12345678',
            'password_confirmation' => 'p12345678',
        ];

        $response = $this->postJson('/api/register', $userData);
        $response->assertStatus(200)->assertJsonStructure([
            'user' => [
                'id',
                'name',
                'email',
                'created_at',
                'updated_at',
            ],
            'token',
        ])->assertJson([
            'user' => [
                'name' => $userData['name'],
                'email' => $userData['email'],
            ],
        ]);

        //Verifica que se guardó en la BD
        $this->assertDatabaseHas('users', [
            'email' => $userData['email'],
        ]);

        // Verifica que el token no esté vacío
        $this->assertNotEmpty($response->json('token'));
    }
    /**
     * Test: Login Usuario puede iniciar sesion
     */
    public function test_user_can_login() {
        $user = User::factory()->create([
            'password' => bcrypt('123456'),
        ]);

        $response = $this->postJson('/api/login/', [
            'email' => $user->email,
            'password' => '123456'
        ]);

        $response->assertStatus(200)
        ->assertJsonStructure(['user', 'token'])
        ->assertJson([
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
            ]
        ]);
    }

    /**
     * Test: Logout Usuario puede cerrar sesion
     */

    public function test_user_can_logout() {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/logout');

        dump([
            'Usuario' => $user->email,
            'ID' => $user->id,
            'Token' => $token,
        ]);

        //Registrar en logs quien cerro sesion
        Log::info('Usuario ha cerrado sesion', [
            'id' => $user->id,
            'email' => $user->email,
            'fecha' => now()->toDateTimeString(),
        ]);

        $response->assertStatus(200)->assertJson([
            'message' => 'Sesión cerrada correctamente',
        ]);

        //Verifica que el token se haya eliminado
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);
    }
}
