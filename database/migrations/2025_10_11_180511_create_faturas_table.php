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
        Schema::create('faturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id");
            $table->foreignId("categoria_id");
            $table->string("nome");
            $table->string("extra");
            $table->float("valor");
            $table->integer("tipo_pagamento");
            $table->integer("quantidade");
            $table->uuid();
            $table->date("data");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faturas');
    }
};
