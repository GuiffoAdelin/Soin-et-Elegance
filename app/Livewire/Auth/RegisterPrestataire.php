<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RegisterPrestataire extends Component
{
    public $nom = '';
    public $prenom = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $telephone = '';
    public $date_naissance = '';
    public $sexe = '';
    public $role = '';  // ← Vide → force le choix dans le formulaire

    protected $rules = [
        'nom'              => 'required|string|max:100',
        'prenom'           => 'required|string|max:100',
        'email'            => 'required|email|unique:users,email',
        'password'         => 'required|min:8|confirmed',
        'telephone'        => 'nullable|string|max:20',
        'date_naissance'   => 'nullable|date',
        'sexe'             => 'nullable|in:M,F',
        'role'             => 'required|in:tailleur,estheticien',  // ← Obligatoire
    ];

    public function register()
    {
        $this->validate();

        try {
            $user = User::create([
                'name'             => trim($this->prenom . ' ' . $this->nom),  // ← OBLIGATOIRE pour Jetstream
                'nom'              => $this->nom,
                'prenom'           => $this->prenom,
                'email'            => $this->email,
                'password'         => Hash::make($this->password),
                'telephone'        => $this->telephone ?: null,
                'date_naissance'   => $this->date_naissance ?: null,
                'sexe'             => $this->sexe ?: null,
                'role'             => $this->role,  // ← Choisi dans le formulaire
            ]);

            event(new Registered($user));
            Auth::login($user);

            session()->flash('success', 'Inscription réussie ! Vous faites maintenant partie de nos prestataires.');
            return redirect()->route('dashboard');
        } catch (\Exception $e) {
            Log::error('Erreur inscription prestataire : ' . $e->getMessage());
            session()->flash('error', 'Une erreur est survenue lors de l’inscription. Veuillez réessayer.');
            return back();
        }
    }

    public function render()
    {
        return view('livewire.auth.register-prestataire')->layout('layouts.guest');
    }
}