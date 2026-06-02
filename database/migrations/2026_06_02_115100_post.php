<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
/**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('materiais', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('text');
        $table->string('cor')->nullable();
        $table->string('tamanho')->nullable();
        $table->string('image')->nullable();
        $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
        

        $table->integer('estoque')->default(0); 
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
		Schema::dropIfExists('materiais');
    }
};
