<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // Drop the existing non-nullable FK, re-add as nullable
            $table->dropConstrainedForeignId('user_id');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->after('id');

            // For anonymous submissions
            $table->string('submitter_name')->nullable()->after('views_count');
            $table->string('submitter_phone', 15)->nullable()->after('submitter_name');
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->after('id');
            $table->dropColumn(['submitter_name', 'submitter_phone']);
        });
    }
};
