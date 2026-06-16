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
        Schema::table('consultations', function (Blueprint $table) {
              $table->unsignedBigInteger('rendez_vous_id')->nullable();

            $table->foreign('rendez_vous_id')
                  ->references('id')
                  ->on('rendez_vous')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropForeign(['rendez_vous_id']);

            $table->dropColumn('rendez_vous_id');
        });
    }
};
