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
        Schema::create('lineup_festivala', function (Blueprint $table) {
            $table->foreignId('idFestivala')->constrained('festivali', 'idFestivala')->onDelete('cascade');
            $table->foreignId('idBenda')->constrained('bendovi', 'idBenda')->onDelete('cascade'); 
            $table->year('godina');
            $table->integer('dan');

            $table->primary(['idFestivala','idBenda', 'godina', 'dan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lineup_festivala');
    }
};
