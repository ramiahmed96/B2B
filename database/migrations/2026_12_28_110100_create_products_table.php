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
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->decimal('price_min', 12, 2);
            $table->decimal('price_max', 12, 2)->nullable();
            $table->char('currency', 3)->default('USD');
            $table->unsignedInteger('moq')->default(1)->comment('Minimum order quantity');
            $table->string('unit', 24)->default('kg');
            $table->string('status', 24)->default('published')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamps();

            $table->index(['category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
