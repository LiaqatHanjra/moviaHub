<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entertainments', function (Blueprint $table) {
            $table->unsignedInteger('latest_movie_order')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('entertainments', function (Blueprint $table) {
            $table->dropColumn('latest_movie_order');
        });
    }
};
