<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    
    public function up(): void
    {
        Schema::table('product_materials', function (Blueprint $table) {
            $table->index('product_id', 'product_materials_product_id_index');
        });

        Schema::table('product_materials', function (Blueprint $table) {
            $table->dropUnique('product_material_unique');
            $table->dropIndex('product_materials_raw_material_id_foreign');
            $table->dropColumn('raw_material_id');
        });
    }

    public function down(): void
    {
        Schema::table('product_materials', function (Blueprint $table) {
            $table->foreignId('raw_material_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->dropColumn(['material_name', 'price_per_unit']);
        });
    }
};