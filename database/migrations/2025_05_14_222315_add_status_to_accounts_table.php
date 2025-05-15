<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->string('status')->nullable()->after('user_id');
            $table->string('review_status')->nullable()->after('status');
            $table->integer('external_user_id')->nullable()->after('review_status');
        });
    }

    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn(['status', 'review_status', 'external_user_id']);
        });
    }
};
