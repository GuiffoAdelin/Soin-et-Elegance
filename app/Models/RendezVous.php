<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RendezVous extends Model
{
    use HasFactory;

    protected $table = 'rendez_vous';  // Correction du pluriel : pas 'rendez_vouses'
    public $timestamps = true;
    
    protected $fillable = [
        'id_client',
        'id_soin',
        'id_estheticien',
        'date_heure_rdv',
        'statut',
    ];

    protected $casts = [
        'date_heure_rdv' => 'datetime',
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(User::class, 'id_client');
    }

    public function soin()
    {
        return $this->belongsTo(SoinsEsthetique::class, 'id_soin');
    }

    public function estheticien()
    {
        return $this->belongsTo(User::class, 'id_estheticien');
    }
}