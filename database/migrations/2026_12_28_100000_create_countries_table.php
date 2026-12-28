<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->char('code', 2)->unique()->comment('ISO 3166-1 alpha-2');
            $table->string('name');
            $table->string('native_name')->nullable();
            $table->string('dial_code', 8)->nullable();
            $table->string('currency_code', 3)->nullable();
            $table->string('flag_emoji', 8)->nullable();
            $table->boolean('is_default')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('allows_registration')->default(true);
            $table->boolean('allows_buying')->default(true);
            $table->boolean('allows_selling')->default(true);
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
