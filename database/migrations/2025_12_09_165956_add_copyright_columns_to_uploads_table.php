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
        Schema::table('uploads', function (Blueprint $table) {
            // Add columns only if they don't exist
            if (!Schema::hasColumn('uploads', 'file_hash')) {
                $table->string('file_hash')->nullable()->after('file_path'); // SHA256 hash
            }
            if (!Schema::hasColumn('uploads', 'copyright_status')) {
                $table->string('copyright_status')->default('safe')->after('file_hash'); // safe / possible_issue
            }
            if (!Schema::hasColumn('uploads', 'copyright_message')) {
                $table->text('copyright_message')->nullable()->after('copyright_status'); // warning message
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('uploads', function (Blueprint $table) {
            if (Schema::hasColumn('uploads', 'file_hash')) {
                $table->dropColumn('file_hash');
            }
            if (Schema::hasColumn('uploads', 'copyright_status')) {
                $table->dropColumn('copyright_status');
            }
            if (Schema::hasColumn('uploads', 'copyright_message')) {
                $table->dropColumn('copyright_message');
            }
        });
    }
};
