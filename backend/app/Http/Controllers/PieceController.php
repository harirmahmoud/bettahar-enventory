<?php

namespace App\Http\Controllers;

use App\Models\Piece;
use Illuminate\Http\Request;

class PieceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Piece::all());
    }

    /**
     * localiserPiece(nom)
     */
    public function search(Request $request)
    {
        $nom = $request->query('nom');
        $pieces = Piece::where('nom', 'like', "%$nom%")->get();
        return response()->json($pieces);
    }

    /**
     * ajouterPiece(...)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|unique:pieces',
            'nom' => 'required|string',
            'quantite' => 'required|integer',
            'emplacement' => 'nullable|string',
            'seuil_max' => 'nullable|integer',
            'seuil_min' => 'nullable|integer',
        ]);

        $piece = Piece::create($validated);
        return response()->json($piece, 201);
    }

    /**
     * afficherInfo()
     */
    public function show(Piece $piece)
    {
        return response()->json($piece);
    }

    /**
     * modifierPiece()
     */
    public function update(Request $request, Piece $piece)
    {
        $validated = $request->validate([
            'nom' => 'sometimes|string',
            'quantite' => 'sometimes|integer',
            'emplacement' => 'sometimes|string',
            'seuil_max' => 'sometimes|integer',
            'seuil_min' => 'sometimes|integer',
        ]);

        $piece->update($validated);
        return response()->json($piece);
    }

    /**
     * supprimerPiece(ref)
     */
    public function destroy($id)
    {
        $piece = Piece::findOrFail($id);
        $piece->delete();
        return response()->json(['message' => 'Pièce supprimée']);
    }

    /**
     * disponibilitePiece()
     */
    public function checkAvailability($id)
    {
        $piece = Piece::findOrFail($id);
        return response()->json([
            'available' => $piece->quantite > 0,
            'quantite' => $piece->quantite
        ]);
    }
}
