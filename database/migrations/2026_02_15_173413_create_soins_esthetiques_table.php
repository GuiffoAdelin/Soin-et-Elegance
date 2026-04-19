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
        Schema::create('soins_esthetiques', function (Blueprint $table) {
        $table->id();
        $table->string('nom_soin');
        $table->text('description')->nullable();
        $table->decimal('prix', 10, 2);
        $table->integer('duree_minutes')->nullable();
        $table->foreignId('id_estheticien')->constrained('users')->onDelete('cascade');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soins_esthetiques');
    }
};
