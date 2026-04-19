<?php

namespace App\Http\Controllers\Prestataire;

use App\Http\Controllers\Controller;
use App\Models\SoinsEsthetique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    // Affiche la liste des soins
    public function index()
    {
        $services = SoinsEsthetique::where('id_estheticien', Auth::id())->latest()->get();
        return view('prestataire.services.index', compact('services'));
    }

    // Affiche le formulaire de création (C'est cette méthode qui manquait !)
    public function create()
    {
        return view('prestataire.services.create');
    }

    // Enregistre le nouveau soin
    public function store(Request $request)
    {
        $request->validate([
            'nom_soin' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'duree_minutes' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image_soin' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $service = new SoinsEsthetique();
        $service->nom_soin = $request->nom_soin;
        $service->prix = $request->prix;
        $service->duree_minutes = $request->duree_minutes;
        $service->description = $request->description;
        $service->id_estheticien = Auth::id();
        $service->statut = 'publie';

        if ($request->hasFile('image_soin')) {
            $service->image_soin = $request->file('image_soin')->store('services', 'public');
        }

        $service->save();

        return redirect()->route('prestataire.services.index')->with('success', 'Le soin a été ajouté avec succès.');
    }

    // Affiche le formulaire de modification
    public function edit(SoinsEsthetique $service)
    {
        // Sécurité : on vérifie que c'est bien le propriétaire
        if ($service->id_estheticien !== Auth::id()) {
            abort(403);
        }
        return view('prestataire.services.edit', compact('service'));
    }

    // Met à jour le soin
    public function update(Request $request, SoinsEsthetique $service)
    {
        if ($service->id_estheticien !== Auth::id()) { abort(403); }

        $request->validate([
            'nom_soin' => 'required|string|max:255',
            'prix' => 'required|numeric',
            'duree_minutes' => 'required|integer',
            'image_soin' => 'nullable|image|max:2048',
        ]);

        $service->fill($request->except('image_soin'));

        if ($request->hasFile('image_soin')) {
            // Optionnel : supprimer l'ancienne image
            if ($service->image_soin) { Storage::disk('public')->delete($service->image_soin); }
            $service->image_soin = $request->file('image_soin')->store('services', 'public');
        }

        $service->save();

        return redirect()->route('prestataire.services.index')->with('success', 'Soin mis à jour.');
    }

    // Supprime le soin
    public function destroy(SoinsEsthetique $service)
    {
        if ($service->id_estheticien !== Auth::id()) { abort(403); }
        
        if ($service->image_soin) { Storage::disk('public')->delete($service->image_soin); }
        $service->delete();

        return redirect()->route('prestataire.services.index')->with('success', 'Soin supprimé.');
    }
}