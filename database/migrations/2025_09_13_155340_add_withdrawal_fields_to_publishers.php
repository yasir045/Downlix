<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('publishers', function (Blueprint $table) {
        $table->string('bank_name')->nullable();
        $table->string('account_number')->nullable();
        $table->string('ifsc_code')->nullable();
        $table->string('paypal_email')->nullable();
        $table->string('crypto_wallet')->nullable();
    });
}

public function down(): void
{
    Schema::table('publishers', function (Blueprint $table) {
        $table->dropColumn([
            'bank_name', 'account_number', 'ifsc_code', 'paypal_email', 'crypto_wallet'
        ]);
    });
}

};
