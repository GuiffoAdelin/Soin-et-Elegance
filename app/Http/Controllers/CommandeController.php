<?php

namespace App\Http\Controllers;

use App\Models\Panier;
use App\Models\PanierItem;
use App\Models\Commande;
use App\Models\CommandeItem;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::where('id_client', Auth::id())
            ->with(['items.produit'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('commandes.index', compact('commandes'));
    }

    public function store(Request $request)
{
    // 1. Validation stricte
    $request->validate([
        'adresse_livraison' => 'required|string|max:255',
        'telephone' => 'required|string',
        'mode_paiement' => 'required|in:orange_money,mtn_money,cash'
    ]);

    // 2. Récupération du panier avec chargement des relations
    // Utilise Auth::id() pour être sûr de l'utilisateur
    $panier = Panier::where('id_client', Auth::id())->with('items.produit')->first();

    if (!$panier || $panier->items->isEmpty()) {
        return back()->with('error', 'Votre panier est vide.');
    }

    DB::beginTransaction();

    try {
        // 3. Création de la commande parente
        $commande = Commande::create([
    'id_client' => Auth::id(),
    'date_commande' => now(),
    'statut_commande' => 'validee', // <-- ICI : 'validee' au lieu de 'en_attente'
    'statut_paiement' => 'en_attente',
    'montant_total' => 0,
    'adresse_livraison' => $request->adresse_livraison,
    'telephone' => $request->telephone,
]);

        $montantTotalCalculé = 0;

        // 4. Boucle sur les items
        foreach ($panier->items as $item) {
            // Sécurité : Vérifier si le produit existe encore
            if (!$item->produit) {
                throw new \Exception("Un produit dans votre panier n'existe plus.");
            }

            // Vérification du stock
            if ($item->produit->quantite_stock < $item->quantite) {
                throw new \Exception("Stock insuffisant pour : " . $item->produit->nom_produit);
            }

            $sousTotal = $item->quantite * $item->produit->prix;
            
            // Création de l'item de commande
            CommandeItem::create([
                'id_commande' => $commande->id,
                'id_produit' => $item->id_produit,
                'quantite' => $item->quantite,
                'prix_unitaire' => $item->produit->prix,
                'sous_total' => $sousTotal
            ]);

            // Mise à jour du stock
            $item->produit->decrement('quantite_stock', $item->quantite);
            
            $montantTotalCalculé += $sousTotal;
        }

        // 5. Mise à jour du montant total et création du paiement
        $commande->update(['montant_total' => $montantTotalCalculé]);

        Paiement::create([
            'id_commande' => $commande->id,
            'montant' => $montantTotalCalculé,
            'methode' => $request->mode_paiement,
            'statut' => 'en_attente'
        ]);

        // 6. Nettoyage (Vider le panier)
        // On supprime les items d'abord, puis le panier
        $panier->items()->delete();
        $panier->delete();

        DB::commit();

        return redirect()->route('commandes.index')
                         ->with('success', 'Commande validée avec succès !');

    } catch (\Exception $e) {
    DB::rollback();
    // Le "dd" va stopper le site et afficher l'erreur exacte sur fond noir
    dd([
        'Message' => $e->getMessage(),
        'Ligne' => $e->getLine(),
        'Fichier' => $e->getFile()
    ]);
}
}

    public function show($id)
    {
        $commande = Commande::with(['items.produit', 'paiement', 'client'])
            ->where('id_client', Auth::id())
            ->findOrFail($id);

        return view('commandes.show', compact('commande'));
    }
}