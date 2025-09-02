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
        Schema::create('karte', function (Blueprint $table) {
            $table->foreignId('idFestivala')->constrained('festivali', 'idFestivala')->onDelete('cascade');
            $table->foreignId('idPosetioca')->constrained('posetioci','idPosetioca')->onDelete('cascade');
            $table->year('godina');
            $table->integer('dan');
            $table->decimal('cena', 8 ,2);

             $table->primary(['idFestivala', 'idPosetioca', 'godina', 'dan' ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karte');
    }
};
