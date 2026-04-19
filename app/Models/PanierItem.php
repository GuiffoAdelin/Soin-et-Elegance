<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PanierItem extends Model
{
    use HasFactory;

    protected $table = 'panier_items';
    public $timestamps = false;

    protected $fillable = [
        'id_panier',
        'id_produit',
        'quantite',
        'date_ajout',
    ];

    protected $casts = [
        'quantite' => 'integer',
        'date_ajout' => 'datetime',
    ];

    // Relations
    public function panier()
    {
        return $this->belongsTo(Panier::class, 'id_panier');
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit');
    }
}