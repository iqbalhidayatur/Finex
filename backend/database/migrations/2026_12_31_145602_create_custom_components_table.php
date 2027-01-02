<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_calculation_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');
            $table->decimal('quantity', 15, 3);
            $table->decimal('price_per_unit', 15, 2);

            $table->timestamps();

            $table->index('custom_calculation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_components');
    }
};