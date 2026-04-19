<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Panier extends Model
{
    use HasFactory;

    protected $table = 'panier';

    protected $fillable = [
        'id_client',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(User::class, 'id_client');
    }

    public function items()
    {
        return $this->hasMany(PanierItem::class, 'id_panier');
    }
}