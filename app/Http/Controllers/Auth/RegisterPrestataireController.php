<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class RegisterPrestataireController extends Controller
{
    public function show()
    {
        return view('auth.register-prestataire');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'sexe' => 'nullable|in:M,F',
            'role' => 'required|in:tailleur,estheticien',
        ]);

        $user = User::create([
            'name' => trim($request->prenom . ' ' . $request->nom),
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telephone' => $request->telephone,
            'date_naissance' => $request->date_naissance,
            'sexe' => $request->sexe,
            'role' => $request->role,
        ]);

        event(new Registered($user));
        auth()->login($user);

        return redirect('/dashboard')->with('success', 'Inscription réussie !');
    }
}