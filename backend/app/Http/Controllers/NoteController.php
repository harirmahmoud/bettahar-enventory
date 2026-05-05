<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * ecrireNote(text)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'contenue' => 'required|string',
            'mouvement_id' => 'required|exists:mouvements,id',
        ]);

        $note = Note::create([
            'contenue' => $validated['contenue'],
            'date_note' => now(),
            'mouvement_id' => $validated['mouvement_id'],
        ]);

        return response()->json($note, 201);
    }

    public function index()
    {
        return response()->json(Note::all());
    }
}
