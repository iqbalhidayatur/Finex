<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resell_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resell_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('description');
            $table->decimal('amount', 15, 2);

            $table->timestamps();

            $table->index('resell_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resell_costs');
    }
};