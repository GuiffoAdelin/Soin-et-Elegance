<?php

namespace App\Http\Controllers\Tailleur;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Commande;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // 1. Nombre de produits créés par ce tailleur
        $produitsCount = Produit::where('id_tailleur', $userId)->count();

        // 2. Récupérer les 5 dernières commandes contenant ses produits
        // On utilise whereHas pour filtrer la commande par rapport aux items
        $dernieresCommandes = Commande::whereHas('items', function($query) use ($userId) {
            $query->whereHas('produit', function($q) use ($userId) {
                $q->where('id_tailleur', $userId);
            });
        })->with(['client', 'items.produit']) // Eager loading pour éviter les erreurs N+1
          ->latest()
          ->take(5)
          ->get();

        // 3. Calcul des revenus (somme des sous-totaux de ses produits uniquement)
        $revenusTotal = \App\Models\CommandeItem::whereHas('produit', function($q) use ($userId) {
            $q->where('id_tailleur', $userId);
        })->sum('sous_total');

        return view('tailleur.dashboard', compact(
            'produitsCount', 
            'dernieresCommandes', 
            'revenusTotal'
        ));
    }
}