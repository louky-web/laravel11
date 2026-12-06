<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['previous_hash', 'record_hash', 'hashed_at']);
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('previous_hash', 64)->nullable();
            $table->string('record_hash', 64)->nullable();
            $table->timestamp('hashed_at')->nullable();
        });
    }
};