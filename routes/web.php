<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterClientController;
use App\Http\Controllers\Auth\RegisterPrestataireController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Tailleur\ProductController as TailleurProductController;
use App\Http\Controllers\Prestataire\ProductController as PrestataireProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\BoutiqueController;
use App\Http\Controllers\Prestataire\DashboardController ;
     

// ====================== ROUTES PUBLIQUES ======================
Route::get('/', [HomeController::class, 'index'])->name('accueil');

// Boutique publique
Route::get('/boutique', [HomeController::class, 'boutique'])->name('boutique.index');

// Détail d'un produit
Route::get('/produit/{produit}', [HomeController::class, 'show'])->name('produit.show');

// ====================== AUTHENTIFICATION ======================
Route::get('/register', fn() => redirect()->route('register.client'));

Route::get('/register/client', [RegisterClientController::class, 'show'])->name('register.client');
Route::post('/register/client', [RegisterClientController::class, 'store']);

Route::get('/register/prestataire', [RegisterPrestataireController::class, 'show'])->name('register.prestataire');
Route::post('/register/prestataire', [RegisterPrestataireController::class, 'store']);

// ====================== DASHBOARD PROTÉGÉ ======================
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
});

// ====================== ADMIN ======================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
});

// ====================== TAILLEUR ======================
Route::middleware(['auth', 'role:tailleur'])->prefix('tailleur')->name('tailleur.')->group(function () {
    Route::resource('produits', TailleurProductController::class);
});

// ====================== PRESTATAIRE (ESTHÉTICIEN) ======================
Route::middleware(['auth', 'role:estheticien'])->prefix('prestataire')->name('prestataire.')->group(function () {
    Route::get('/dashboard', fn() => view('prestataire.dashboard'))->name('dashboard');
    Route::resource('produits', PrestataireProductController::class);
    Route::get('/dashboard', [App\Http\Controllers\Prestataire\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('services', App\Http\Controllers\Prestataire\ServiceController::class);
});

// Rendez-vous (client)
Route::middleware(['auth'])->group(function () {
    Route::get('/rendez-vous/creer/{serviceId}', [RendezVousController::class, 'create'])->name('rendez-vous.create');
    Route::post('/rendez-vous', [RendezVousController::class, 'store'])->name('rendez-vous.store');
    Route::get('/mes-rendez-vous', [RendezVousController::class, 'index'])->name('rendez-vous.index');
    Route::get('/mes-rendez-vous/{id}', [RendezVousController::class, 'show'])->name('rendez-vous.show');
    Route::delete('/rendez-vous/{id}', [RendezVousController::class, 'annuler'])->name('rendez-vous.annuler');
    
    // API
    Route::get('/api/disponibilites', [RendezVousController::class, 'disponibilites'])->name('api.disponibilites');
});

// ====================== TAILLEUR ======================
Route::middleware(['auth', 'role:tailleur'])->prefix('tailleur')->name('tailleur.')->group(function () {
    Route::resource('produits', TailleurProductController::class);
});

// ====================== PRESTATAIRE (ESTHÉTICIEN) ======================
Route::middleware(['auth', 'role:estheticien'])->prefix('prestataire')->name('prestataire.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Prestataire\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('services', App\Http\Controllers\Prestataire\ServiceController::class);
});

// Routes client
Route::get('/boutique', [HomeController::class, 'boutique'])->name('boutique.index');
Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
Route::get('/mes-commandes', [CommandeController::class, 'index'])->name('commandes.index');
Route::get('/mes-rendez-vous', [RendezVousController::class, 'index'])->name('rendez-vous.index');

/*Route::middleware(['auth'])->group(function () {
    Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
    Route::post('/panier/ajouter', [PanierController::class, 'ajouter'])->name('panier.ajouter');
    Route::post('/panier/ajouter', [PanierController::class, 'add'])->name('panier.add');
    Route::put('/panier/{id}', [PanierController::class, 'mettreAJour'])->name('panier.mettreAJour');
    Route::delete('/panier/{id}', [PanierController::class, 'supprimer'])->name('panier.supprimer');
    Route::delete('/panier/vider', [PanierController::class, 'vider'])->name('panier.vider');
});

/*Route::get('/boutique', [BoutiqueController::class, 'index'])->name('boutique.index');
Route::get('/produit/{produit}', [BoutiqueController::class, 'show'])->name('produit.show');

Route::get('/api/disponibilites', [RendezVousController::class, 'disponibilites'])->name('api.disponibilites');

/*Route::middleware(['auth'])->group(function () {
    // Page de liste des commandes
    Route::get('/mes-commandes', [CommandeController::class, 'index'])->name('commandes.index');
    
    // Action de création de la commande (le formulaire pointera ici)
    Route::post('/commander', [CommandeController::class, 'store'])->name('commandes.store');
    
    // Détail d'une commande précise
    Route::get('/commande/{id}', [CommandeController::class, 'show'])->name('commandes.show');
});*/

Route::get('/boutique', [BoutiqueController::class, 'index'])->name('boutique.index');
Route::get('/produit/{produit}', [BoutiqueController::class, 'show'])->name('produit.show');

// Actions protégées par Auth
Route::middleware(['auth'])->group(function () {
    
    // Panier
    Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
    Route::post('/panier/ajouter', [PanierController::class, 'add'])->name('panier.add'); // On pointe vers 'add'
    Route::put('/panier/{id}', [PanierController::class, 'mettreAJour'])->name('panier.mettreAJour');
    Route::delete('/panier/{id}', [PanierController::class, 'supprimer'])->name('panier.supprimer');
    Route::delete('/panier-vider', [PanierController::class, 'vider'])->name('panier.vider');
    
    // Commandes
    Route::get('/mes-commandes', [CommandeController::class, 'index'])->name('commandes.index');
    Route::post('/commander', [CommandeController::class, 'store'])->name('commandes.store');
    Route::get('/commande/{id}', [CommandeController::class, 'show'])->name('commandes.show');
    
    // Rendez-vous
    Route::get('/rendez-vous/creer/{serviceId}', [RendezVousController::class, 'create'])->name('rendez-vous.create');
});

// Groupe pour le Tailleur
Route::middleware(['auth', 'role:tailleur'])->prefix('tailleur')->name('tailleur.')->group(function () {
    // CETTE LIGNE MANQUE PROBABLEMENT :
    Route::get('/dashboard', [App\Http\Controllers\Tailleur\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('produits', App\Http\Controllers\Tailleur\ProductController::class);
});

// Groupe pour le Prestataire (Esthéticien)
Route::middleware(['auth', 'role:estheticien'])->prefix('prestataire')->name('prestataire.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Prestataire\DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('services', App\Http\Controllers\Prestataire\ServiceController::class);
});