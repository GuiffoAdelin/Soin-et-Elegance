<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\SoinsEsthetique;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BoutiqueController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categorie = $request->input('categorie');

        // 1. Récupérer les Produits (Tailleurs)
        //$produitsQuery = Produit::where('statut', 'publie');
        $produitsQuery = Produit::query();
        if ($search) {
            $produitsQuery->where('nom_produit', 'like', "%{$search}%");
        }
        if ($categorie && $categorie !== 'Soins') {
            $produitsQuery->where('categorie', $categorie);
        }
        $produits = $produitsQuery->get()->map(function($item) {
            $item->type = 'produit'; // On marque le type pour la vue
            return $item;
        });

        // 2. Récupérer les Services (Esthéticiens)
        // On ne les prend que si la catégorie est vide ou égale à "Soins"
        $services = collect();
        if (!$categorie || $categorie === 'Soins') {
            $servicesQuery = SoinsEsthetique::where('statut', 'publie');
            if ($search) {
                $servicesQuery->where('nom_soin', 'like', "%{$search}%");
            }
            $services = $servicesQuery->get()->map(function($item) {
                $item->type = 'service';
                $item->nom_produit = $item->nom_soin; // Normalisation pour la vue
                $item->image_url = $item->image_soin; // Normalisation
                $item->categorie = 'Soins';
                return $item;
            });
        }

        // 3. Fusionner et Paginer
        $allItems = $produits->concat($services)->sortByDesc('created_at');

        // Pagination manuelle pour la collection fusionnée
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 12;
        $currentItems = $allItems->slice(($currentPage - 1) * $perPage, $perPage)->all();
        $items = new LengthAwarePaginator($currentItems, $allItems->count(), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'query' => $request->query(),
        ]);

        return view('boutique.index', ['produits' => $items]);
    }

    public function show($id)
    {
        // On cherche d'abord dans les produits
        $produit = Produit::find($id);

        if ($produit) {
            // Si c'est un produit, on affiche la vue show classique
            $produitsSimilaires = Produit::where('categorie', $produit->categorie)
                ->where('id', '!=', $produit->id)
                ->limit(4)
                ->get();
                
            return view('boutique.show', compact('produit', 'produitsSimilaires'));
        }

        // Si ce n'est pas un produit, on cherche dans les soins
        $soin = SoinsEsthetique::find($id);
        
        if ($soin) {
            // Si c'est un soin, on redirige vers la création de rendez-vous
            return redirect()->route('rendez-vous.create', $soin->id);
        }

        abort(404, 'Élément introuvable');
    }
}