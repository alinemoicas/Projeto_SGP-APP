<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cargos', function (Blueprint $table) {
            $table->id();
            $table->string('nome')->unique();
            $table->string('codigo', 20)->unique();
            $table->text('descricao')->nullable();
            $table->integer('nivel')->default(1)->comment('1=Junior, 2=Pleno, 3=Senior, 4=Chefia, 5=Direcção');
            $table->decimal('salario_min', 12, 2)->nullable();
            $table->decimal('salario_max', 12, 2)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cargos');
    }
};