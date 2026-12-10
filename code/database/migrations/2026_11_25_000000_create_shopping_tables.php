<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shopping_suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('agent')->nullable();
            $table->string('agent_phone')->nullable();
            $table->string('carrier_phone')->nullable();
            $table->string('language', 10)->default('it');
            $table->boolean('active')->default(true);
            $table->boolean('official')->default(false);
            $table->json('departments');
            $table->json('schedule');
            $table->timestamps();
        });

        Schema::create('shopping_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('shopping_suppliers');
            $table->string('product_id', 100);
            $table->string('name');
            $table->string('category_name')->nullable();
            $table->string('unit_name', 40);
            $table->decimal('pack_quantity', 12, 3);
            $table->unsignedInteger('minimum_order_quantity');
            $table->unsignedInteger('stock_quantity')->nullable();
            $table->decimal('price', 12, 4);
            $table->decimal('vat', 5, 2)->nullable();
            $table->boolean('active')->default(true);
            $table->foreignUuid('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->timestamps();
            $table->unique(['supplier_id', 'product_id']);
        });

        Schema::create('shopping_orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->uuid('checkout');
            $table->foreignId('supplier_id')->constrained('shopping_suppliers');
            $table->json('requester');
            $table->string('supplier_name');
            $table->json('lines');
            $table->string('notes', 2000)->nullable();
            $table->timestamps();
            $table->unique(['supplier_id', 'checkout']);
        });

        Schema::create('shopping_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('shopping_orders');
            $table->uuid('uuid')->unique();
            $table->uuid('link_key');
            $table->uuid('operation')->unique();
            $table->string('kind');
            $table->json('receipt')->nullable();
            $table->string('recipient');
            $table->string('email_status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopping_documents');
        Schema::dropIfExists('shopping_orders');
        Schema::dropIfExists('shopping_products');
        Schema::dropIfExists('shopping_suppliers');
    }
};
