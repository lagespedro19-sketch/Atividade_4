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
            $table->string('nome');
            $table->string('codigo')->unique();
            $table->string('fabricante');
            $table->decimal('preco', 10, 2);
            $table->integer('quantidade');
            $table->integer('nivel_minimo');
            $table->boolean('controlado')->default(false);
            $table->string('lote');
            $table->date('data_validade');
            $table->string('principio_ativo');
            $table->string('categoria');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};