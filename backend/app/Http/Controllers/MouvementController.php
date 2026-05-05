<?php

namespace App\Http\Controllers;

use App\Models\Mouvement;
use App\Models\Piece;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MouvementController extends Controller
{
    /**
     * consulterHistorique()
     */
    public function index()
    {
        return response()->json(Mouvement::with(['user', 'piece'])->latest()->get());
    }

    /**
     * sortirPiece(nom, quantite)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'piece_id' => 'required|exists:pieces,id',
            'type' => 'required|in:in,out',
            'quantite_mouvement' => 'required|integer|min:1',
        ]);

        $piece = Piece::findOrFail($validated['piece_id']);

        if ($validated['type'] === 'out' && $piece->quantite < $validated['quantite_mouvement']) {
            return response()->json(['message' => 'Quantité insuffisante'], 400);
        }

        // Update Piece quantity
        if ($validated['type'] === 'out') {
            $piece->decrement('quantite', $validated['quantite_mouvement']);
        } else {
            $piece->increment('quantite', $validated['quantite_mouvement']);
        }

        $mouvement = Mouvement::create([
            'type' => $validated['type'],
            'quantite_mouvement' => $validated['quantite_mouvement'],
            'date' => now(),
            'user_id' => Auth::id(),
            'piece_id' => $piece->id,
        ]);

        return response()->json($mouvement, 201);
    }
}
