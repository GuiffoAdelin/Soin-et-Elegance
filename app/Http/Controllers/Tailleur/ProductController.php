<?php

namespace App\Http\Controllers\Tailleur;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    public function index()
    {
        $produits = Produit::where('id_tailleur', Auth::id())
                    ->latest()
                    ->paginate(12);

        return view('tailleur.produits.index', compact('produits'));
    }

    public function create()
    {
        return view('tailleur.produits.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nom_produit'          => 'required|string|max:255',
        'description'          => 'nullable|string',
        'prix'                 => 'required|numeric|min:100',
        'prix_sur_mesure'      => 'nullable|numeric|min:0',
        'delai_confection_jours' => 'nullable|integer|min:1',
        'categorie'            => 'required|string|max:100',
        'tailles'              => 'nullable|string',
        'statut'               => 'required|in:disponible,indisponible,en_cours_de_confection',
        'quantite_stock'       => 'nullable|integer|min:0',
        'images'               => 'nullable|array',
        'images.*'             => 'image|mimes:jpg,jpeg,png,webp|max:5120',
    ]);

    $produit = Produit::create([
        'nom_produit'          => $validated['nom_produit'],
        'description'          => $validated['description'] ?? null,
        'prix'                 => $validated['prix'],
        'prix_sur_mesure'      => $validated['prix_sur_mesure'] ?? null,
        'delai_confection_jours' => $validated['delai_confection_jours'] ?? null,
        'categorie'            => $validated['categorie'],
        'tailles'              => $validated['tailles'] ?? null,
        'statut'               => $validated['statut'],
        'quantite_stock'       => $validated['quantite_stock'] ?? 0,
        'id_tailleur'          => Auth::id(),
    ]);

    if ($request->hasFile('images')) {
        $imagePaths = [];
        foreach ($request->file('images') as $image) {
            $path = $image->store('produits', 'public');
            $imagePaths[] = $path;
        }
        $produit->images = $imagePaths;
        $produit->image_url = $imagePaths[0] ?? null;
        $produit->save();
    }

    return redirect()->route('tailleur.produits.index')
                     ->with('success', 'Produit créé avec succès !');
}

public function update(Request $request, Produit $produit)
{
    $this->authorizeProduct($produit);

    $validated = $request->validate([
        'nom_produit'          => 'required|string|max:255',
        'description'          => 'nullable|string',
        'prix'                 => 'required|numeric|min:100',
        'prix_sur_mesure'      => 'nullable|numeric|min:0',
        'delai_confection_jours' => 'nullable|integer|min:1',
        'categorie'            => 'required|string|max:100',
        'tailles'              => 'nullable|string',
        'statut'               => 'required|in:disponible,indisponible,en_cours_de_confection',
        'quantite_stock'       => 'nullable|integer|min:0',
    ]);

    $produit->update($validated);

    return redirect()->route('tailleur.produits.index')
                     ->with('success', 'Produit mis à jour avec succès.');
}
    public function edit(Produit $produit)
    {
        $this->authorizeProduct($produit);
        return view('tailleur.produits.edit', compact('produit'));
    }

    public function destroy(Produit $produit)
    {
        $this->authorizeProduct($produit);

        // Suppression des images du disque
        if ($produit->images) {
            foreach ($produit->images as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $produit->delete();

        return redirect()->route('tailleur.produits.index')
                         ->with('success', 'Produit supprimé avec succès.');
    }

    private function authorizeProduct(Produit $produit)
    {
        if ($produit->id_tailleur !== Auth::id()) {
            abort(403, 'Vous n’êtes pas autorisé à modifier ce produit.');
        }
    }
}