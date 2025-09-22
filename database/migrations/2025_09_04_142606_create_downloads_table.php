<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('downloads', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // customer
        $table->foreignId('upload_id')->constrained()->onDelete('cascade'); // jo file download hui
        $table->timestamp('downloaded_at')->useCurrent();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('downloads');
}

};
