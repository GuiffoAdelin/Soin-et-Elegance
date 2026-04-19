<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SoinsEsthetique extends Model
{
    use HasFactory;

    protected $table = 'soins_esthetiques';

    protected $fillable = [
        'nom_soin',
        'description',
        'prix',
        'duree_minutes',
        'image_soin',
        'id_estheticien',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'duree_minutes' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function estheticien()
    {
        return $this->belongsTo(User::class, 'id_estheticien');
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class, 'id_soin');
    }
}