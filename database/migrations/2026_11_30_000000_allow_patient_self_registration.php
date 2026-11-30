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
            $table->string('email')->nullable()->change();
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->string('gender', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        if (
            DB::table('users')->whereNull('email')->exists()
            || DB::table('patients')->whereNull('gender')->exists()
        ) {
            throw new RuntimeException(
                'Lengkapi email pengguna dan jenis kelamin pasien sebelum membatalkan migrasi ini.'
            );
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->string('gender', 20)->nullable(false)->change();
        });
    }
};