<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {
       // $table->renameColumn('nom_produit', 'titre');
        $table->decimal('prix_sur_mesure', 10, 2)->nullable()->after('prix');
        $table->integer('delai_confection_jours')->nullable()->after('prix_sur_mesure');
        $table->string('categorie')->after('delai_confection_jours');
        $table->json('tailles')->nullable()->after('categorie');
        $table->enum('statut', ['brouillon', 'publie', 'indisponible'])->default('brouillon')->after('tailles');
        $table->json('images')->nullable()->after('statut');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            //
        });
    }
};
