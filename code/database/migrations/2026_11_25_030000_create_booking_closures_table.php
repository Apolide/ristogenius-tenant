<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('booking_closures', function (Blueprint $table): void {
            $table->date('booking_date');
            $table->string('scope', 5);
            $table->boolean('closed')->default(false);
            $table->string('updated_by')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->primary(['booking_date', 'scope']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_closures');
    }
};
