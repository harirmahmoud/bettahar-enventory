<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'nom' => 'Test',
            'prenom' => 'User',
            'username' => 'testuser',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'maintenancier',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['token', 'user']);
        
        $this->assertDatabaseHas('users', ['username' => 'testuser']);
    }

    public function test_user_can_login()
    {
        User::create([
            'nom' => 'Test',
            'prenom' => 'User',
            'username' => 'testuser',
            'password' => bcrypt('password'),
            'role' => 'maintenancier',
        ]);

        $response = $this->postJson('/api/login', [
            'username' => 'testuser',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token']);
    }

    public function test_user_can_update_password()
    {
        $user = User::create([
            'nom' => 'Test',
            'prenom' => 'User',
            'username' => 'testuser',
            'password' => bcrypt('password'),
            'role' => 'maintenancier',
        ]);

        $response = $this->actingAs($user)->postJson('/api/update-password', [
            'current_password' => 'password',
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertStatus(200);
    }
}
