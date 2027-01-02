<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('price', 15, 2);
            $table->string('unit', 30);
            $table->string('supplier_name')->nullable();
            $table->enum('source_type', ['manual', 'internet'])
                ->default('manual');
            $table->text('source_url')->nullable();
            $table->string('location')->nullable();
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();

            $table->index(['raw_material_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_prices');
    }
};