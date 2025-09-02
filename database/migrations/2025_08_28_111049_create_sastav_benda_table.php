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
        Schema::create('sastav_benda', function (Blueprint $table) {
            $table->foreignId('IdMuzicara')->constrained('muzicari', 'IdMuzicara')->onDelete('cascade');
            $table->foreignId('idBenda')->constrained('bendovi','idBenda')->onDelete('cascade');
            $table->timestamps();
            $table->date('datum1');
            $table->date('datum2')->nullable();

            $table->primary(['idMuzicara','idBenda', 'datum1']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sastav_benda');
    }
};
