<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professores', function (Blueprint $table): void {
            $table->id();
            $table->string('nome', 100);
            $table->string('email', 254)->unique();
            $table->string('telefone', 50);
            $table->string('especialidade', 120);
            $table->string('senha', 200);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professores');
    }
};
