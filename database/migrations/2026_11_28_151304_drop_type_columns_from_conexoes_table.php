<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['solicitante_type', 'destinatario_type'] as $coluna) {
            if (Schema::hasColumn('conexoes', $coluna)) {
                Schema::table('conexoes', function (Blueprint $table) use ($coluna) {
                    $table->dropColumn($coluna);
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['solicitante_type', 'destinatario_type'] as $coluna) {
            if (!Schema::hasColumn('conexoes', $coluna)) {
                Schema::table('conexoes', function (Blueprint $table) use ($coluna) {
                    $table->string($coluna)->default('App\\Models\\Egresso');
                });
            }
        }
    }
};