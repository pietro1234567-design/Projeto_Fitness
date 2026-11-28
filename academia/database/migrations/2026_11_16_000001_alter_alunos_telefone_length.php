<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alunos', function (Blueprint $table): void {
            $table->string('email', 254)->change();
            $table->string('telefone', 50)->change();
        });
    }

    public function down(): void
    {
        Schema::table('alunos', function (Blueprint $table): void {
            $table->string('email', 50)->change();
            $table->string('telefone', 20)->change();
        });
    }
};
