<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Alternativas de inversión (equipo nuevo / usado)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investment_alternatives', function (Blueprint $table) {
            $table->id();
            $table->string('code', 5)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('initial_cost', 12, 2);
            $table->unsignedSmallInteger('useful_life');
            $table->decimal('salvage_value', 12, 2)->default(0);
            $table->decimal('annual_operating_cost', 12, 2);
            $table->decimal('annual_income', 12, 2);
            $table->decimal('tmar', 6, 4);                    // 12 % se guarda como 0.12
            $table->decimal('tax_rate', 6, 4)->default(0.25); // 25 % se guarda como 0.25
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_alternatives');
    }
};