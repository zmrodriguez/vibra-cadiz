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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->dateTime('event_date');
            $table->string('municipality'); // Cádiz, Jerez, El Puerto, Chiclana, etc.
            $table->string('venue');        // Teatro Falla, Baluarte, Sala Momart...
            $table->decimal('price', 8, 2)->default(0.00);
            $table->integer('capacity')->default(100);
            $table->string('image_path')->nullable();
            $table->boolean('is_external')->default(false);
            $table->string('external_url')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
