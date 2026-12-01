<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Evidencias: facturas, recibos, fotos, entrevistas
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evidences', function (Blueprint $table) {
            $table->id();
            $table->morphs('evidenceable');          // a qué registro respalda
            $table->string('field')->nullable();     // qué dato exacto respalda
            $table->string('title');
            $table->enum('type', ['factura', 'cotizacion', 'recibo', 'ticket', 'entrevista', 'foto', 'estado_financiero', 'otro']);
            $table->string('file_path')->nullable();
            $table->string('source')->nullable();
            $table->date('date')->nullable();
            $table->string('annex')->nullable();     // número de anexo del informe
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidences');
    }
};