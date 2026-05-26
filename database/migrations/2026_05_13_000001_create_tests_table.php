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
    Schema::create('tests', function (Blueprint $table) {
        $table->id();
        $table->string('slug')->unique(); // ex: asrs, mews, aq10
        $table->string('title');
        $table->text('description')->nullable();
        $table->string('domaine'); // tdah, autisme, emotions...
        $table->string('icon')->nullable();
        $table->string('color')->nullable();
        $table->string('source')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};
