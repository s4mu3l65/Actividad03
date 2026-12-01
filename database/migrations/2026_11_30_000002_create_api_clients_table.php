<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_clients', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            // Solo se guarda el hash SHA-256 de la clave; la clave completa nunca se almacena.
            $table->string('key_hash', 64)->unique();
            // Primeros caracteres de la clave, solo para identificarla visualmente (no sirve para autenticar).
            $table->string('key_prefix', 12);
            $table->boolean('activa')->default(true);
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('deactivated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_clients');
    }
};
