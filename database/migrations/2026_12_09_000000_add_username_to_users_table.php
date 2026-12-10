<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->nullable()->unique()->after('name');
        });

        // Backfill existing users with a unique username derived from their email.
        $taken = [];
        DB::table('users')->orderBy('id')->select('id', 'email')->each(function ($user) use (&$taken) {
            $base = strtolower(preg_replace('/[^A-Za-z0-9_]/', '', explode('@', (string) $user->email)[0]));
            $base = substr($base !== '' ? $base : 'user', 0, 22);
            $username = $base;
            if (isset($taken[$username])) {
                $username = $base . $user->id;
            }
            $taken[$username] = true;
            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
