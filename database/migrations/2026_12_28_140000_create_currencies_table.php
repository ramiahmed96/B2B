<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Currencies the marketplace can price in. Prices are stored in the base
     * currency (USD) and converted for display with the rate held here, so an
     * admin changing a rate re-prices the site without touching any product.
     */
    public function up(): void
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 3)->unique();
            $table->string('name');
            $table->string('name_ar')->nullable();
            $table->string('symbol', 8);
            $table->decimal('rate', 14, 6)->default(1);
            $table->boolean('is_enabled')->default(true);
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
