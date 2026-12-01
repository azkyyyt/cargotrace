<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 150);
            $table->string('commodity_type', 80)->default('Bulk Grain');
            $table->string('origin_country', 100)->default('Indonesia');
            $table->string('grade', 150)->nullable();
            $table->string('hs_code', 50)->nullable();
            $table->decimal('unit_price_usd', 12, 2)->default(100.00);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
