<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_chef_can_manage_users()
    {
        $chef = User::create([
            'nom' => 'Admin',
            'prenom' => 'Chef',
            'username' => 'chef',
            'password' => bcrypt('password'),
            'role' => 'chef de maintenance',
        ]);

        // Create user
        $response = $this->actingAs($chef)->postJson('/api/users', [
            'nom' => 'New',
            'prenom' => 'User',
            'username' => 'newuser',
            'password' => 'password',
            'role' => 'maintenancier',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('users', ['username' => 'newuser']);

        // Delete user
        $newUser = User::where('username', 'newuser')->first();
        $response = $this->actingAs($chef)->deleteJson("/api/users/{$newUser->id}");
        
        $response->assertStatus(200);
        $this->assertDatabaseMissing('users', ['username' => 'newuser']);
    }
}
