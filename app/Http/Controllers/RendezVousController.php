<?php
// app/Http/Controllers/RendezVousController.php

namespace App\Http\Controllers;

use App\Models\SoinsEsthetique;
use App\Models\RendezVous;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RendezVousController extends Controller
{
    // Supprimez la méthode __construct() ou utilisez la nouvelle syntaxe
    // Pour Laravel 12, le middleware se définit dans les routes, pas dans le contrôleur
    
   public function index()
{
    $user = Auth::user();

    if ($user->role === 'estheticien') {
        // L'esthéticien voit les RDV qui lui sont adressés
        $rendezVous = RendezVous::with(['soin', 'client'])
            ->where('id_estheticien', $user->id)
            ->orderBy('date_heure_rdv', 'asc')
            ->paginate(10);
    } else {
        // Le client voit les RDV qu'il a pris
        $rendezVous = RendezVous::with(['soin', 'estheticien'])
            ->where('id_client', $user->id)
            ->orderBy('date_heure_rdv', 'asc')
            ->paginate(10);
    }

    return view('rendez-vous.index', compact('rendezVous'));
}

    public function create($serviceId)
    {
        $service = SoinsEsthetique::findOrFail($serviceId);
        
        return view('rendez-vous.create', compact('service'));
    }

    public function store(Request $request)
{
    $request->validate([
        'id_soin' => 'required|exists:soins_esthetiques,id',
        'date_heure_rdv' => 'required|date|after:now',
    ]);

    $service = SoinsEsthetique::findOrFail($request->id_soin);
    $dateHeure = Carbon::parse($request->date_heure_rdv);

    // Sécurité double : on vérifie si entre-temps quelqu'un n'a pas pris le créneau
    $dejaPris = RendezVous::where('id_estheticien', $service->id_estheticien)
        ->where('date_heure_rdv', $dateHeure)
        ->where('statut', '!=', 'annule')
        ->exists();

    if ($dejaPris) {
        return back()->with('error', 'Désolé, ce créneau vient d\'être réservé par un autre client.');
    }

    RendezVous::create([
        'id_client' => Auth::id(),
        'id_soin' => $service->id,
        'id_estheticien' => $service->id_estheticien,
        'date_heure_rdv' => $dateHeure,
        'statut' => 'confirme'
    ]);

    return redirect()->route('rendez-vous.index')->with('success', 'Rendez-vous enregistré !');
}

    public function show($id)
    {
        $rendezVous = RendezVous::with(['soin', 'estheticien'])
            ->where('id_client', Auth::id())
            ->findOrFail($id);

        return view('rendez-vous.show', compact('rendezVous'));
    }

    public function annuler($id)
    {
        $rendezVous = RendezVous::where('id_client', Auth::id())
            ->whereIn('statut', ['confirme'])
            ->findOrFail($id);

        $rendezVous->statut = 'annule';
        $rendezVous->save();

        return redirect()
            ->route('rendez-vous.show', $rendezVous->id)
            ->with('success', 'Rendez-vous annulé');
    }

    public function disponibilites(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'service_id' => 'required|exists:soins_esthetiques,id'
        ]);

        $service = SoinsEsthetique::find($request->service_id);
        $date = Carbon::parse($request->date);
        
        $creneaux = [];
        for ($heure = 9; $heure <= 18; $heure++) {
            $h = str_pad($heure, 2, '0', STR_PAD_LEFT);
            $creneaux[] = "{$h}:00";
            if ($heure != 18) {
                $creneaux[] = "{$h}:30";
            }
        }

        $dateDebut = $date->copy()->startOfDay();
        $dateFin = $date->copy()->endOfDay();
        
        $reserves = RendezVous::where('id_estheticien', $service->id_estheticien)
            ->whereBetween('date_heure_rdv', [$dateDebut, $dateFin])
            ->whereNotIn('statut', ['annule'])
            ->get()
            ->map(function($rdv) {
                return Carbon::parse($rdv->date_heure_rdv)->format('H:i');
            })
            ->toArray();

        $disponibles = array_diff($creneaux, $reserves);

        return response()->json(array_values($disponibles));
    }
}