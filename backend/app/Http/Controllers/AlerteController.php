<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\Piece;
use Illuminate\Http\Request;

class AlerteController extends Controller
{
    /**
     * alerteSecurite()
     */
    public function index()
    {
        // Automatically check for stock alerts based on seuilMin/seuilMax
        $this->generateAlerts();

        return response()->json(Alerte::with('piece')->latest()->get());
    }

    /**
     * Logic to generate alerts based on piece stock levels
     */
    private function generateAlerts()
    {
        $pieces = Piece::all();
        foreach ($pieces as $piece) {
            if ($piece->seuil_min !== null && $piece->quantite <= $piece->seuil_min) {
                Alerte::firstOrCreate([
                    'type_alerte' => 'Stock Faible',
                    'piece_id' => $piece->id
                ]);
            }
            if ($piece->seuil_max !== null && $piece->quantite >= $piece->seuil_max) {
                Alerte::firstOrCreate([
                    'type_alerte' => 'Stock Excessif',
                    'piece_id' => $piece->id
                ]);
            }
        }
    }
}
