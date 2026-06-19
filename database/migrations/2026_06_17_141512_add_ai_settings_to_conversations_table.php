<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->decimal('temperature', 3, 2)->default(0.70)->after('model');
            $table->integer('max_tokens')->default(1024)->after('temperature');
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn(['temperature', 'max_tokens']);
        });
    }
};
