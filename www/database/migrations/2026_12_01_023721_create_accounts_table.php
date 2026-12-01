<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Catálogo de cuentas
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->enum('type', ['activo', 'pasivo', 'patrimonio', 'ingreso', 'costo', 'gasto']);
            $table->enum('nature', ['deudora', 'acreedora']);
            $table->enum('cost_element', ['MPD', 'MOD', 'CIF'])->nullable(); // solo para cuentas de costo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};