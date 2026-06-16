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
    
    // 🔥 patient lié
    $table->unsignedBigInteger('patient_id');

    // 🔥 médecin lié
    $table->unsignedBigInteger('medecin_id');

    $table->date('date_rdv');

    $table->time('heure_rdv');

    $table->string('motif');

    $table->string('statut')->default('en attente');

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
