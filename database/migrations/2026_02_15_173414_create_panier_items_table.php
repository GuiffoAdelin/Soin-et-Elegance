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
        Schema::create('panier_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_panier')->constrained('panier')->onDelete('cascade');
        $table->foreignId('id_produit')->constrained('produits')->onDelete('cascade');
        $table->integer('quantite')->default(1);
        $table->timestamp('date_ajout')->useCurrent();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('panier_items');
    }
};
