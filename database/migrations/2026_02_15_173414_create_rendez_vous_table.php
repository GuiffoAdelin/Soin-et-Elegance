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
        Schema::create('rendez_vous', function (Blueprint $table) {
        $table->id();
        $table->foreignId('id_client')->constrained('users')->onDelete('cascade');
        $table->foreignId('id_soin')->constrained('soins_esthetiques')->onDelete('cascade');
        $table->foreignId('id_estheticien')->constrained('users')->onDelete('cascade');
        $table->dateTime('date_heure_rdv');
        $table->enum('statut', ['confirme', 'annule', 'termine'])->default('confirme');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};
