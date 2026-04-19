<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produit extends Model
{
    use HasFactory;

    protected $table = 'produits';

    protected $fillable = [
        'nom_produit',
        'description',
        'prix',
        'quantite_stock',
        'image_url',
        'id_tailleur',
        'prix_sur_mesure',
        'delai_confection_jours',
        'categorie',
        'tailles',
        'statut',
        'images',
        'quantite_stock',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'prix_sur_mesure' => 'decimal:2',
        'quantite_stock' => 'integer',
        'tailles' => 'array',
        'images' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relations
    public function tailleur()
    {
        return $this->belongsTo(User::class, 'id_tailleur');
    }

    public function panierItems()
    {
        return $this->hasMany(PanierItem::class, 'id_produit');
    }

    public function commandeItems()
    {
        return $this->hasMany(CommandeItem::class, 'id_produit');
    }
    public function isPublished()
    {
        return $this->statut === 'publie';
    }
    // accesseur pour le prix formaté
    public function getPrixAffichageAttribute()
    {
        return $this->prix_sur_mesure ? $this->prix_sur_mesure : $this->prix_base;
    }
    public function getPrixFormatteAttribute()
    {
        return number_format($this->prix_affichage, 0, ',', ' ') . ' FCFA';
    }
}