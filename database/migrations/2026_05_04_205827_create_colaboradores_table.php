<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('colaboradores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();

            // Dados pessoais
            $table->string('numero_funcionario', 20)->unique();
            $table->string('nome_completo');
            $table->string('bi', 30)->unique()->nullable();
            $table->date('data_nascimento')->nullable();
            $table->enum('sexo', ['M', 'F', 'Outro'])->nullable();
            $table->string('telefone', 30)->nullable();
            $table->text('morada')->nullable();

            // Dados profissionais
            $table->date('data_admissao');
            $table->date('data_saida')->nullable();
            $table->decimal('salario_base', 12, 2);
            $table->enum('tipo_contrato', ['indeterminado', 'determinado', 'estagio', 'prestacao_servicos'])
                  ->default('indeterminado');

            // Relações
            $table->foreignId('departamento_id')->constrained('departamentos')->restrictOnDelete();
            $table->foreignId('cargo_id')->constrained('cargos')->restrictOnDelete();
            $table->foreignId('gestor_linha_id')->nullable()
                  ->constrained('colaboradores')->nullOnDelete();

            $table->enum('status', ['activo', 'inactivo', 'suspenso', 'demitido'])->default('activo');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colaboradores');
    }
};