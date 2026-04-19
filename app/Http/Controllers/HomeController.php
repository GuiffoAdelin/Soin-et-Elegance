<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\SoinsEsthetique;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Page d'accueil principale
     */
    public function index()
    {
        $produitsRecommandes = Produit::with('tailleur')
            ->where('statut', 'publie')
            ->latest()
            ->take(8)
            ->get();
$produits = Produit::with('tailleur')
        
        ->latest()
        ->paginate(12);

        $categoriesPopulaires = Produit::where('statut', 'publie')
            ->select('categorie')
            ->selectRaw('COUNT(*) as produits_count')
            ->groupBy('categorie')
            ->having('produits_count', '>', 0)
            ->take(4)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'nom' => $item->categorie,
                    'slug' => Str::slug($item->categorie),
                    'produits_count' => $item->produits_count,
                    'image' => $this->getCategoryImage($item->categorie)
                ];
            });

        $servicesEsthetique = SoinsEsthetique::latest()->take(3)->get();

        $tailleursEnVedette = User::where('role', 'tailleur')
            ->withCount(['produits' => function ($q) {
                $q->where('statut', 'publie');
            }])
            ->having('produits_count', '>', 0)
            ->orderBy('produits_count', 'desc')
            ->take(4)
            ->get();

        return view('welcome', compact(
            'produitsRecommandes',
            'produits',
            'categoriesPopulaires',
            'servicesEsthetique',
            'tailleursEnVedette'
        ));
    }

    /**
     * Boutique publique
     */
    public function boutique()
    {
        $produits = Produit::where('statut', 'publie')
            ->with('tailleur')
            ->latest()
            ->paginate(12);

        return view('boutique.index', compact('produits'));
    }

    /**
     * Détail d'un produit
     */
    public function show(Produit $produit)
    {
        $produitsSimilaires = Produit::where('categorie', $produit->categorie)
            ->where('id', '!=', $produit->id)
            ->where('statut', 'publie')
            ->take(4)
            ->get();

            $tailleur = \App\Models\User::find($produit->id_tailleur);

        return view('boutique.show', compact('produit', 'produitsSimilaires', 'tailleur'));
    }

    /**
     * Recherche AJAX
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (empty($query)) {
            return response()->json([]);
        }

        // Recherche produits
        $produits = Produit::where('statut', 'publie')
            ->where(function ($q) use ($query) {
                $q->where('nom_produit', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->take(8)
            ->get()
            ->map(function ($produit) {
                return [
                    'id'   => $produit->id,
                    'nom'  => $produit->nom_produit,
                    'prix' => number_format($produit->prix, 0, ',', ' ') . ' FCFA',
                    'image'=> $produit->image_url ? asset('storage/' . $produit->image_url) : null,
                    'url'  => route('produit.show', $produit),
                    'type' => 'produit'
                ];
            });

        // Recherche services
        $services = SoinsEsthetique::where('nom_soin', 'like', "%{$query}%")
            ->take(5)
            ->get()
            ->map(function ($service) {
                return [
                    'id'   => $service->id,
                    'nom'  => $service->nom_soin,
                    'prix' => number_format($service->prix, 0, ',', ' ') . ' FCFA',
                    'image'=> $service->image_url ?? null,
                    'url'  => '#', // À remplacer plus tard par route('service.show', $service)
                    'type' => 'service'
                ];
            });

        return response()->json($produits->concat($services));
    }

    private function getCategoryImage($categorie)
    {
        $images = [
            'vetements'   => asset('images/categories/vetements.jpg'),
            'onglerie'    => asset('images/categories/onglerie.jpg'),
            'soins'       => asset('images/categories/soins.jpg'),
            'coiffure'    => asset('images/categories/coiffure.jpg'),
        ];

        return $images[$categorie] ?? asset('images/categories/default.jpg');
    }
}