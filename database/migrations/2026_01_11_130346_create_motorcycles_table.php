<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motorcycles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name_models');
            $table->string('type', 100)->nullable();
            $table->integer('engine_cc');
            $table->string('stroke', 10)->default('4T');
            $table->decimal('power', 6, 2)->nullable();
            $table->bigInteger('price')->nullable();
            $table->string('price_label', 50)->default('normal'); // normal | prototype | concept
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motorcycles');
    }
};
