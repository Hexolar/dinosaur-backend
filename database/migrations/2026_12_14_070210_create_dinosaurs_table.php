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
        Schema::create('dinosaurs', function (Blueprint $table) {
            $table->id();                        // unikāls numurs
            $table->string('name');              // nosaukums
            $table->string('period');            // Triass, Jura vai Krīts
            $table->string('diet');              // ko ēda
            $table->text('description');         // apraksts
            $table->string('image')->nullable(); // attēla ceļš, var būt tukšs
            $table->timestamps();                // kad izveidots un labots
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dinosaurs');
    }
};
