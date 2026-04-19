<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'nom',
        'prenom',
        'email',
        'password',
        'telephone',
        'date_naissance',
        'sexe',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'date_naissance'    => 'date',
            'password'          => 'hashed',
            'role'              => 'string',
        ];
    }

    // ────────────────────────────────────────────────
    // Méthodes helpers pour gérer les rôles facilement
    // ────────────────────────────────────────────────
    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public function isTailleur(): bool
    {
        return $this->role === 'tailleur';
    }

    public function isEstheticien(): bool
    {
        return $this->role === 'estheticien';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // ────────────────────────────────────────────────
    // Relations avec les autres tables
    // ────────────────────────────────────────────────
    public function produits()
    {
        return $this->hasMany(Produit::class, 'id_tailleur');
    }

    public function soinsEsthetiques()
    {
        return $this->hasMany(SoinsEsthetique::class, 'id_estheticien');
    }

    public function panier()
    {
        return $this->hasOne(Panier::class, 'id_client');
    }

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'id_client');
    }

    public function rendezVous()
{
    return $this->hasMany(RendezVous::class, 'id_client')
                ->setModel(new RendezVous())  // force le modèle
                ->setTable('rendez_vous');    // force le nom exact de la table
}

    // Bonus : RDV où l'utilisateur est l'esthéticien
    public function rendezVousRecus()
    {
        return $this->hasMany(RendezVous::class, 'id_estheticien');
    }
}