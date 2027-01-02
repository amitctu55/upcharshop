<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (! Schema::hasColumn('tenants', 'vertical')) {
                $table->string('vertical', 30)->default('pharmacy')->after('slug');
            }
            if (! Schema::hasColumn('tenants', 'drive_slug')) {
                $table->string('drive_slug', 60)->nullable()->after('vertical');
            }
            if (! Schema::hasColumn('tenants', 'drive_path')) {
                $table->string('drive_path', 255)->nullable()->after('drive_slug');
            }
            $table->unique(['vertical', 'drive_slug'], 'tenants_vertical_drive_slug_unique');
        });

        Schema::table('hospitals', function (Blueprint $table) {
            if (! Schema::hasColumn('hospitals', 'vertical')) {
                $table->string('vertical', 30)->default('hospital')->after('slug');
            }
            if (! Schema::hasColumn('hospitals', 'drive_slug')) {
                $table->string('drive_slug', 60)->nullable()->after('vertical');
            }
            if (! Schema::hasColumn('hospitals', 'drive_path')) {
                $table->string('drive_path', 255)->nullable()->after('drive_slug');
            }
            $table->unique(['vertical', 'drive_slug'], 'hospitals_vertical_drive_slug_unique');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropUnique('tenants_vertical_drive_slug_unique');
            $table->dropColumn(['vertical', 'drive_slug', 'drive_path']);
        });

        Schema::table('hospitals', function (Blueprint $table) {
            $table->dropUnique('hospitals_vertical_drive_slug_unique');
            $table->dropColumn(['vertical', 'drive_slug', 'drive_path']);
        });
    }
};
