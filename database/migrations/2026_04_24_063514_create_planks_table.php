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
        Schema::create('planks', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->decimal('length', 10, 2);
            $table->decimal('width', 10, 2);
            $table->decimal('thickness', 10, 2)->nullable();
            $table->integer('quantity');
            $table->date('production_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planks');
    }
};
