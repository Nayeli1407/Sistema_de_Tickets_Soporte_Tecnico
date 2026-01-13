<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            // Relación con el formulario
            $table->foreignId('form_id')->constrained()->cascadeOnDelete();

            // Usuario que creó la solicitud
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Técnico asignado
            $table->foreignId('technician_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Estado del ticket
            $table->enum('status', [
                'ingresado',
                'en_reparacion',
                'reparado'
            ])->default('ingresado');

            // Prioridad (copiada del form)
            $table->enum('priority', ['baja', 'media', 'alta'])
                ->default('media');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
