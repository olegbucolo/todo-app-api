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
        Schema::create('todos', function (Blueprint $table) {
            $table->id(); // unique identifier
            $table->string('content'); // todo text
            $table->boolean('completed')->default(false); // done or not
            $table->bigInteger('date')->nullable(); // timestamp
            $table->tinyInteger('difficulty')->default(1); // difficulty 1-3
            $table->timestamps(); // created_at + updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
