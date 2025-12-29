<?php

// database/migrations/xxxx_create_blogs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('excerpt');
    $table->longText('content');
    $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
    $table->string('image')->nullable();
    $table->date('date');
    $table->integer('views')->default(0);
    $table->integer('comments')->default(0);
    $table->integer('likes')->default(0);
    $table->decimal('price', 8, 2)->default(0.00);
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
