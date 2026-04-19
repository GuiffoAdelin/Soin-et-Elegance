<?php
// app/Http/Controllers/PanierController.php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Panier;
use App\Models\PanierItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanierController extends Controller
{
    // Supprimez le constructeur avec middleware
    
    public function index()
    {
        $panier = Panier::firstOrCreate(
            ['id_client' => Auth::id()]
        );
        
        // Chargez les items avec les produits
        $panier->load('items.produit');
        
        // Récupérez les items du panier
        $panierItems = $panier->items;
        
        // Calculer le total
        $total = $panierItems->sum(function($item) {
            return $item->quantite * $item->produit->prix;
        });
        
        // Passez les variables à la vue
        return view('panier.index', compact('panier', 'panierItems', 'total'));
    }

    public function add(Request $request)
{
    $request->validate([
        'id_produit' => 'required|exists:produits,id',
        'quantite' => 'required|integer|min:1|max:100'
    ]);

    $userId = Auth::id();
    $panier = Panier::firstOrCreate(['id_client' => $userId]);

    $item = PanierItem::where('id_panier', $panier->id)
                      ->where('id_produit', $request->id_produit)
                      ->first();

    if ($item) {
        $item->increment('quantite', $request->quantite);
    } else {
        PanierItem::create([
            'id_panier' => $panier->id,
            'id_produit' => $request->id_produit,
            'quantite' => $request->quantite,
            'date_ajout' => now()
        ]);
    }

    // Si la requête attend du JSON (AJAX), on répond en JSON
    if ($request->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Produit ajouté au panier !',
            'count' => PanierItem::where('id_panier', $panier->id)->sum('quantite')
        ]);
    }

    // Sinon, redirection classique
    return redirect()->route('panier.index')->with('success', 'Produit ajouté au panier !');
}

    public function mettreAJour(Request $request, $id)
    {
        $request->validate([
            'quantite' => 'required|integer|min:1|max:100'
        ]);

        $panierItem = PanierItem::findOrFail($id);
        
        $panier = Panier::findOrFail($panierItem->id_panier);
        if ($panier->id_client !== Auth::id()) {
            abort(403);
        }

        $panierItem->quantite = $request->quantite;
        $panierItem->save();

        return redirect()->route('panier.index')->with('success', 'Panier mis à jour');
    }

    public function supprimer($id)
    {
        $panierItem = PanierItem::findOrFail($id);
        
        $panier = Panier::findOrFail($panierItem->id_panier);
        if ($panier->id_client !== Auth::id()) {
            abort(403);
        }

        $panierItem->delete();

        return redirect()->route('panier.index')->with('success', 'Article supprimé');
    }

    public function vider()
    {
        $panier = Panier::where('id_client', Auth::id())->first();

        if ($panier) {
            PanierItem::where('id_panier', $panier->id)->delete();
        }

        return redirect()->route('panier.index')->with('success', 'Panier vidé');
    }
}