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
        Schema::create('commandes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_client')->constrained('users')->onDelete('cascade');
        $table->timestamp('date_commande')->useCurrent();
        $table->enum('statut_commande', ['panier', 'validee', 'expediee', 'livree'])->default('panier');
        $table->enum('statut_paiement', ['en_attente', 'paye', 'echoue'])->default('en_attente');
        $table->decimal('montant_total', 10, 2)->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
