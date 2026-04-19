<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // On transforme l'ENUM en STRING pour accepter tes nouvelles valeurs
            $table->string('statut')->default('disponible')->change();
        });
    }

    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // Revenir en arrière si besoin (Optionnel)
            $table->enum('statut', ['brouillon', 'publie', 'indisponible'])->default('brouillon')->change();
        });
    }
};