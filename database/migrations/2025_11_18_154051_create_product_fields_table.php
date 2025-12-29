<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_fields', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('subcategory_id');
            $table->string('field_name');
            $table->enum('field_type', ['text','number','textarea','checkbox','radio','dropdown']);
            $table->boolean('is_required')->default(false);
            $table->json('options')->nullable();
            $table->timestamps();

            $table->foreign('subcategory_id')->references('id')->on('subcategories')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_fields');
    }
};
