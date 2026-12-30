<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'google_sub')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('google_sub')->nullable()->unique();
            });
        }

        if (! Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('avatar', 2048)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'google_sub')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropUnique(['google_sub']);
                $table->dropColumn('google_sub');
            });
        }

        if (Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropColumn('avatar');
            });
        }
    }
};
