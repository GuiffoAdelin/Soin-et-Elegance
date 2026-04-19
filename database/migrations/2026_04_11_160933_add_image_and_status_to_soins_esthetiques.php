<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('soins_esthetiques', function (Blueprint $table) {
        $table->string('image_soin')->nullable()->after('duree_minutes');
        $table->string('statut')->default('publie')->after('image_soin');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('soins_esthetiques', function (Blueprint $table) {
            //
        });
    }
};
