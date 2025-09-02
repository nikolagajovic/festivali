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
        Schema::create('muzicari', function (Blueprint $table) {
            $table->id('idMuzicara'); 
            $table->string('ime', 50);
            $table->string('prezime', 50);
            $table->foreignId('idTipainstrumenta')->constrained('tip_instrumenta', 'idTipa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('muzicari');
    }
};
