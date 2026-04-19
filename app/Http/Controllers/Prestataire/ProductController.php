<?php

namespace App\Http\Controllers\Prestataire;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $produits = Produit::where('id_tailleur', Auth::id())->latest()->paginate(12);
        return view('prestataire.produits.index', compact('produits'));
    }

    public function create()
    {
        return view('prestataire.produits.create');
    }

    public function store(Request $request)
    {
        // On validera plus tard, pour l'instant on se concentre sur l'interface
        $request->validate([
            'nom_produit' => 'required|string|max:255',
            'description' => 'required',
            'prix' => 'required|numeric',
            'categorie' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $produit = Produit::create([
            'nom_produit' => $request->nom_produit,
            'description' => $request->description,
            'prix' => $request->prix,
            'prix_sur_mesure' => $request->prix_sur_mesure,
            'delai_confection_jours' => $request->delai_confection_jours,
            'categorie' => $request->categorie,
            'tailles' => $request->tailles,
            'statut' => $request->statut ?? 'brouillon',
            'id_tailleur' => Auth::id(),
            'quantite_stock' => $request->quantite_stock ?? 0,
        ]);

        // Gestion des images multiples (on verra l'upload plus tard)
        if ($request->hasFile('images')) {
            // Pour l'instant on stocke juste le premier
            $produit->image_url = $request->file('images')[0]->store('produits', 'public');
            $produit->save();
        }

        return redirect()->route('prestataire.produits.index')
                         ->with('success', 'Produit/Service ajouté avec succès !');
    }

    // edit, update, destroy à venir dans la prochaine étape
}