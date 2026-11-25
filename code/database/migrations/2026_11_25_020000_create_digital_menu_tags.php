<?php

use App\Models\DigitalMenuTag;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digital_menu_tags', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->json('labels');
            $table->string('fingerprint', 64)->unique();
            $table->timestamps();
        });

        Schema::create('digital_menu_product_tag', function (Blueprint $table): void {
            $table->foreignUuid('product_id')->constrained('digital_menu_products', indexName: 'dm_pt_product_fk')->cascadeOnDelete();
            $table->foreignUuid('tag_id')->constrained('digital_menu_tags', indexName: 'dm_pt_tag_fk')->cascadeOnDelete();
            $table->primary(['product_id', 'tag_id']);
        });

        foreach (DB::table('digital_menu_category_product')->whereNotNull('badge')->select('badge')->distinct()->cursor() as $placement) {
            $labels = json_decode($placement->badge, true);
            if (is_array($labels) && collect($labels)->contains(fn ($label) => is_string($label) && trim($label) !== '')) {
                DigitalMenuTag::fromLabels($labels);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_menu_product_tag');
        Schema::dropIfExists('digital_menu_tags');
    }
};
