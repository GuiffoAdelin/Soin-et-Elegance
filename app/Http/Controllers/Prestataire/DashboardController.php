<?php

namespace App\Http\Controllers\Prestataire;

use App\Http\Controllers\Controller;
use App\Models\SoinsEsthetique;
use App\Models\RendezVous;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $servicesCount = SoinsEsthetique::where('id_estheticien', $userId)->count();
        
        // On récupère les rendez-vous liés aux soins de cet esthéticien
        $prochainsRdv = RendezVous::whereHas('soin', function($query) use ($userId) {
    $query->where('id_estheticien', $userId);
})
->where('date_heure_rdv', '>=', now()) // Correction du nom ici
->orderBy('date_heure_rdv', 'asc')     // Correction du nom ici
->take(5)
->get();

        return view('prestataire.dashboard', compact('servicesCount', 'prochainsRdv'));
    }
}