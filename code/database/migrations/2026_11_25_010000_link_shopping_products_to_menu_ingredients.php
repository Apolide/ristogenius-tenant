<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('shopping_products', function (Blueprint $table) {
            $table->foreignUuid('ingredient_id')->nullable()->constrained('digital_menu_ingredients')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('shopping_products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ingredient_id');
        });
    }
};
