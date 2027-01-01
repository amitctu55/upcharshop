<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (! Schema::hasColumn('tenants', 'store_photo')) {
                $table->string('store_photo')->nullable()->after('logo');
            }
            if (! Schema::hasColumn('tenants', 'sms_number')) {
                $table->string('sms_number', 30)->nullable()->after('whatsapp');
            }
            if (! Schema::hasColumn('tenants', 'qr_slug')) {
                $table->string('qr_slug')->nullable()->after('slug');
            }
            if (! Schema::hasColumn('tenants', 'website_qr_svg')) {
                $table->longText('website_qr_svg')->nullable()->after('seo');
            }
        });

        Schema::create('qr_scan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('medicine_id')->nullable()->constrained('medicines')->nullOnDelete();
            $table->string('source', 40)->default('website_qr');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('referrer', 500)->nullable();
            $table->timestamp('scanned_at')->useCurrent();
            $table->timestamps();

            $table->index(['tenant_id', 'scanned_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_scan_logs');
        Schema::table('tenants', function (Blueprint $table) {
            foreach (['store_photo', 'sms_number', 'qr_slug', 'website_qr_svg'] as $col) {
                if (Schema::hasColumn('tenants', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
