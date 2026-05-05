<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Piece;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PieceTest extends TestCase
{
    use RefreshDatabase;

    protected $planner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->planner = User::create([
            'nom' => 'Planner',
            'prenom' => 'John',
            'username' => 'planner',
            'password' => bcrypt('password'),
            'role' => 'maintenance planner',
        ]);
    }

    public function test_planner_can_create_piece()
    {
        $response = $this->actingAs($this->planner)->postJson('/api/pieces', [
            'reference' => 'REF001',
            'nom' => 'Moteur X',
            'quantite' => 10,
            'emplacement' => 'Rayon A1',
            'seuil_min' => 2,
            'seuil_max' => 20,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('pieces', ['reference' => 'REF001']);
    }

    public function test_user_can_search_piece()
    {
        Piece::create([
            'reference' => 'REF001',
            'nom' => 'Moteur X',
            'quantite' => 10,
        ]);

        $user = User::create([
            'nom' => 'User',
            'prenom' => 'Test',
            'username' => 'user',
            'password' => bcrypt('password'),
            'role' => 'maintenancier',
        ]);

        $response = $this->actingAs($user)->getJson('/api/pieces/search?nom=Moteur');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }
}
