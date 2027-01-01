<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['tenant_id', 'slug']);
            $table->index(['tenant_id', 'is_active']);
        });

        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('generic_salt')->nullable();
            $table->string('brand')->nullable();
            $table->string('manufacturer')->nullable();
            $table->enum('schedule_type', ['OTC', 'Rx'])->default('OTC');
            $table->string('dosage_form', 80)->nullable();
            $table->string('pack_size', 80)->nullable();
            $table->string('rack_shelf', 60)->nullable();
            $table->decimal('mrp', 10, 2)->default(0);
            $table->decimal('selling_price', 10, 2)->default(0);
            $table->decimal('purchase_price', 10, 2)->default(0);
            $table->integer('stock_qty')->default(0);
            $table->integer('reorder_level')->default(10);
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['tenant_id', 'slug']);
            $table->index(['tenant_id', 'name']);
            $table->index(['tenant_id', 'generic_salt']);
            $table->index(['tenant_id', 'schedule_type']);
            $table->index(['tenant_id', 'stock_qty']);
        });

        Schema::create('medicine_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines')->cascadeOnDelete();
            $table->string('batch_no', 80);
            $table->date('mfg_date')->nullable();
            $table->date('expiry_date');
            $table->decimal('purchase_price', 10, 2)->default(0);
            $table->decimal('mrp', 10, 2)->default(0);
            $table->decimal('selling_price', 10, 2)->default(0);
            $table->integer('qty_received')->default(0);
            $table->integer('qty_available')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['tenant_id', 'medicine_id', 'batch_no']);
            $table->index(['tenant_id', 'expiry_date']);
        });

        Schema::create('medicine_qr_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('medicine_batches')->nullOnDelete();
            $table->string('qr_code_token', 64)->unique();
            $table->string('payload_url');
            $table->json('payload_json')->nullable();
            $table->longText('svg_markup')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'medicine_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_qr_codes');
        Schema::dropIfExists('medicine_batches');
        Schema::dropIfExists('medicines');
        Schema::dropIfExists('categories');
    }
};
