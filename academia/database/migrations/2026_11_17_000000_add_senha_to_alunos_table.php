<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('alunos', 'senha')) {
            Schema::table('alunos', function (Blueprint $table): void {
                $table->string('senha', 200)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('alunos', 'senha')) {
            Schema::table('alunos', function (Blueprint $table): void {
                $table->dropColumn('senha');
            });
        }
    }
};
