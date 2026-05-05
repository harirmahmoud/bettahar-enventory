<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * informationUtilisateur()
     */
    public function index()
    {
        return response()->json(User::all());
    }

    /**
     * informationUtilisateur() for specific user
     */
    public function show(User $user)
    {
        return response()->json($user);
    }

    /**
     * creerCompte()
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'username' => 'required|string|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:maintenancier,maintenance planner,chef de maintenance',
        ]);

        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        // Sync with Spatie roles if needed (optional)
        // $user->assignRole($validated['role']);

        return response()->json($user, 201);
    }

    /**
     * supprimerCompte()
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'Compte supprimé']);
    }
}
