<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('publishers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade'); // one-to-one with user
            $table->text('bio')->nullable();
            $table->string('country')->nullable();
            $table->string('contact')->nullable();
            $table->string('payout_method')->nullable();
            $table->integer('total_uploads')->default(0);
            $table->decimal('total_earnings', 12, 2)->default(0.00);
            $table->enum('status', ['pending','active','suspended','rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publishers');
    }
};
