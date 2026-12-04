<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('nome', 120);
            $table->string('slug', 140)->unique();
            $table->string('descricao_curta', 180);
            $table->text('descricao');
            $table->decimal('preco', 8, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->string('marca', 80)->nullable();
            $table->unsignedSmallInteger('potencia_w')->nullable();
            $table->unsignedSmallInteger('temperatura_cor_k')->nullable();
            $table->string('casquilho', 20)->nullable();
            $table->string('voltagem', 30)->nullable();
            $table->string('imagem_url', 255)->nullable();
            $table->timestamps();

            $table->index(['categoria_id', 'preco']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
