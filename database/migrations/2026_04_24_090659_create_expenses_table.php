<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $col) {
            $col->id();
            $col->date('date');
            $col->string('description'); // Jenis
            $col->decimal('quantity', 10, 2);
            $col->decimal('price', 15, 2);
            $col->decimal('total_amount', 15, 2);
            $col->enum('category', ['cash_out', 'operational']);
            $col->text('notes')->nullable();
            $col->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
