<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('custom_domain')->nullable()->unique();
            $table->string('tagline')->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('drug_license_no', 100)->nullable();
            $table->string('pharmacist_in_charge')->nullable();
            $table->string('pharmacist_reg_no', 100)->nullable();
            $table->string('gstin', 30)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->json('working_hours')->nullable();
            $table->text('map_embed')->nullable();
            $table->enum('status', ['active', 'suspended', 'maintenance'])->default('active');
            $table->boolean('is_demo')->default(false);
            $table->json('features')->nullable();
            $table->json('seo')->nullable();
            $table->timestamps();

            $table->index(['status', 'is_demo']);
        });

        Schema::create('tenant_theme_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->unique()->constrained('tenants')->cascadeOnDelete();
            $table->string('theme_key', 60)->default('retail-chemist-pro');
            $table->string('primary_color', 20)->default('#0d9488');
            $table->string('secondary_color', 20)->default('#0f172a');
            $table->string('bg_color', 20)->default('#f8fafc');
            $table->string('surface_color', 20)->default('#ffffff');
            $table->string('font_family', 80)->default('Plus Jakarta Sans');
            $table->string('header_style', 40)->default('classic');
            $table->text('custom_css')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'tenant_id')) {
                $table->foreignId('tenant_id')->nullable()->after('hospital_id')->constrained('tenants')->nullOnDelete();
                $table->index('tenant_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'tenant_id')) {
                $table->dropConstrainedForeignId('tenant_id');
            }
        });
        Schema::dropIfExists('tenant_theme_configs');
        Schema::dropIfExists('tenants');
    }
};
