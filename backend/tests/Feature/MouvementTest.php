<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Piece;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MouvementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_record_movement()
    {
        $user = User::create([
            'nom' => 'Tech',
            'prenom' => 'Marc',
            'username' => 'tech',
            'password' => bcrypt('password'),
            'role' => 'maintenancier',
        ]);

        $piece = Piece::create([
            'reference' => 'REF001',
            'nom' => 'Moteur',
            'quantite' => 10,
        ]);

        $response = $this->actingAs($user)->postJson('/api/mouvements/sortir', [
            'piece_id' => $piece->id,
            'type' => 'out',
            'quantite_mouvement' => 2,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('pieces', ['id' => $piece->id, 'quantite' => 8]);
        $this->assertDatabaseHas('mouvements', ['piece_id' => $piece->id, 'quantite_mouvement' => 2]);
    }
}
