<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documentosSubcomites', function (Blueprint $table) {
            $table->enum('tipo_documento', ['Informe', 'Acta', 'Programa', 'Minuta'])->default('Informe')->change();
        });
    }

    public function down(): void
    {
        if (DB::table('documentosSubcomites')->where('tipo_documento', 'Minuta')->exists()) {
            throw new RuntimeException('No se puede revertir la migración mientras existan documentos de tipo Minuta.');
        }

        Schema::table('documentosSubcomites', function (Blueprint $table) {
            $table->enum('tipo_documento', ['Informe', 'Acta', 'Programa'])->default('Informe')->change();
        });
    }
};
