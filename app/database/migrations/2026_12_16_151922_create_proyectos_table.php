<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cliente_id')
                ->constrained('usuarios')
                ->restrictOnDelete();

            $table->string('nombre', 150);
            $table->text('descripcion');
            $table->decimal('presupuesto_inicial', 12, 2);
            $table->date('fecha_entrega_prevista');
            $table->timestamps();
        });

	if (DB::getDriverName() === 'pgsql') {
    		DB::statement('ALTER TABLE proyectos ADD CONSTRAINT proyectos_presupuesto_positivo CHECK (presupuesto_inicial >= 0)');
	}
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
