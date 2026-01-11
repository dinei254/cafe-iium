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
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
        $table->tinyInteger('rating'); // 1–5 stars
        $table->text('comment')->nullable();
        $table->timestamps();

        $table->unique(['user_id', 'menu_item_id']); // one review per user per item
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
