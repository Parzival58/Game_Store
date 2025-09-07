<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('game_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('rating'); // 1-5 stars
            $table->text('review')->nullable(); // optional review text
            $table->boolean('is_positive')->default(true); // like Steam's positive/negative
            $table->timestamps();

            // Ensure one review per user per game
            $table->unique(['user_id', 'game_id']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('reviews');
    }

};
