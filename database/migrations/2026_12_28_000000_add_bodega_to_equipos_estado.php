<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * El formulario ofrecía "Bodega", pero la columna no lo aceptaba.
     */
    public function up(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->enum('estado', ['Activo', 'Mantenimiento', 'Bodega', 'Baja'])->default('Activo')->change();
        });
    }

    public function down(): void
    {
        // "Bodega" deja de existir: esos equipos pasan a "Mantenimiento"
        DB::table('equipos')->where('estado', 'Bodega')->update(['estado' => 'Mantenimiento']);

        Schema::table('equipos', function (Blueprint $table) {
            $table->enum('estado', ['Activo', 'Baja', 'Mantenimiento'])->default('Activo')->change();
        });
    }
};
