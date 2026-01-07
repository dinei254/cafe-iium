<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // 1️⃣ Drop foreign key first
            $table->dropForeign(['cafeteria_id']);

            // 2️⃣ Then drop the column
            $table->dropColumn('cafeteria_id');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('cafeteria_id')
                  ->constrained()
                  ->cascadeOnDelete();
        });
    }
};
