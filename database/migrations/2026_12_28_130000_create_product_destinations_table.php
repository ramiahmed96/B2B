<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Where a product can actually be shipped, and how long it takes to get there.
     * A row with a null country is the simple way to say "we ship anywhere":
     * buyers see one line instead of a list of every country on earth.
     */
    public function up(): void
    {
        Schema::create('product_destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('lead_time_days')->default(14);
            $table->string('note')->nullable();
            $table->timestamps();

            $table->unique(['product_id', 'country_id']);
            $table->index('country_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_destinations');
    }
};
