<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Piece;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlerteTest extends TestCase
{
    use RefreshDatabase;

    public function test_planner_can_view_alerts()
    {
        $planner = User::create([
            'nom' => 'Planner',
            'prenom' => 'John',
            'username' => 'planner',
            'password' => bcrypt('password'),
            'role' => 'maintenance planner',
        ]);

        $piece = Piece::create([
            'reference' => 'REF001',
            'nom' => 'Moteur',
            'quantite' => 1,
            'seuil_min' => 2,
        ]);

        $response = $this->actingAs($planner)->getJson('/api/alertes');

        $response->assertStatus(200);
        $this->assertDatabaseHas('alertes', ['piece_id' => $piece->id, 'type_alerte' => 'Stock Faible']);
    }
}
