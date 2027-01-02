<?php

namespace Tests\Feature;

use App\Filament\Pharmacy\Pages\BulkMedicineUpload;
use App\Filament\Pharmacy\Pages\PharmacySettings;
use App\Filament\Pharmacy\Resources\GalleryItemResource;
use App\Filament\Pharmacy\Resources\MedicineResource;
use App\Filament\Pharmacy\Resources\PharmacyInquiryResource;
use App\Filament\Pharmacy\Resources\PharmacyStaffResource;
use App\Filament\Pharmacy\Resources\PurchaseResource;
use App\Filament\Pharmacy\Resources\TenantResource;
use App\Models\DemoAccount;
use App\Models\Medicine;
use App\Models\Purchase;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Pharmacy\BulkMedicineImportService;
use App\Services\Pharmacy\StockService;
use Database\Seeders\PharmacySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PharmacyPlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PharmacySeeder::class);
    }

    public function test_agency_storefront_and_onboarding_booking_work(): void
    {
        $this->get('/pharmacy')
            ->assertOk()
            ->assertSee('Live Your Pharmacy With Us')
            ->assertSee('Workboat Media Private Limited');

        $res = $this->postJson('/pharmacy/book-design', [
            'template_name' => 'Retail Chemist Pro',
            'pharmacy_name' => 'CityMed Rx',
            'contact_name'  => 'Amit Kumar',
            'phone'         => '+91 9876543210',
            'city'          => 'Lucknow',
        ]);

        $res->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('pharmacy_inquiries', [
            'type'  => 'onboarding_lead',
            'name'  => 'Amit Kumar',
            'phone' => '+91 9876543210',
        ]);
    }

    public function test_tenant_storefront_pages_and_live_demo_customizer(): void
    {
        $tenant = Tenant::where('slug', 'apollocare-rx')->firstOrFail();
        $medicine = Medicine::where('tenant_id', $tenant->id)->firstOrFail();

        $this->get("/p/{$tenant->slug}?q=Dolo")
            ->assertOk()
            ->assertSee('Dolo 650mg Tablet');

        $this->get("/p/{$tenant->slug}?theme=emergency-24x7&primary=%23dc2626&bg=%230f172a")
            ->assertOk()
            ->assertSee('--rx-primary: #dc2626');

        $this->get("/p/{$tenant->slug}/medicine/{$medicine->slug}")
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee($medicine->name);

        $this->get("/p/{$tenant->slug}/about")->assertOk()->assertSee($tenant->drug_license_no);
        $this->get("/p/{$tenant->slug}/gallery")->assertOk();

        $this->post("/p/{$tenant->slug}/contact", [
            'name'    => 'Ramesh Gupta',
            'phone'   => '+91 9988776655',
            'message' => 'Need Telma 40 home delivery.',
        ])->assertRedirect();

        $this->assertDatabaseHas('pharmacy_inquiries', [
            'tenant_id' => $tenant->id,
            'type'      => 'contact',
            'name'      => 'Ramesh Gupta',
        ]);
    }

    public function test_rbac_matrix_for_super_admin_owner_purchase_and_dispenser(): void
    {
        $super = User::where('email', 'super@platform.com')->firstOrFail();
        $owner = User::where('email', 'owner@apollocare-rx.com')->firstOrFail();
        $purchase = User::where('email', 'purchase@apollocare-rx.com')->firstOrFail();
        $dispenser = User::where('email', 'dispenser@apollocare-rx.com')->firstOrFail();

        $this->actingAs($super);
        $this->assertTrue(TenantResource::canViewAny());

        $this->actingAs($owner);
        $this->assertFalse(TenantResource::canViewAny());
        $this->assertTrue(PharmacySettings::canAccess());
        $this->assertTrue(GalleryItemResource::canViewAny());
        $this->assertTrue(PharmacyStaffResource::canViewAny());
        $this->assertTrue(PharmacyInquiryResource::canViewAny());

        $this->actingAs($purchase);
        $this->assertTrue(MedicineResource::canViewAny());
        $this->assertTrue(PurchaseResource::canViewAny());
        $this->assertTrue(BulkMedicineUpload::canAccess());
        $this->assertFalse(PharmacySettings::canAccess());
        $this->assertFalse(GalleryItemResource::canViewAny());
        $this->assertFalse(PharmacyStaffResource::canViewAny());

        $this->actingAs($dispenser);
        $this->assertTrue(MedicineResource::canViewAny());
        $this->assertFalse(PurchaseResource::canViewAny());
        $this->assertFalse(BulkMedicineUpload::canAccess());
        $this->assertFalse(PharmacySettings::canAccess());
    }

    public function test_purchase_procurement_increments_stock_and_logs_movement(): void
    {
        $tenant = Tenant::where('slug', 'apollocare-rx')->firstOrFail();
        $medicine = Medicine::where('tenant_id', $tenant->id)->firstOrFail();
        $beforeQty = $medicine->stock_qty;

        $purchase = Purchase::create([
            'tenant_id'      => $tenant->id,
            'supplier_name'  => 'Apex Pharma Supply',
            'invoice_no'     => 'INV-TEST-101',
            'purchase_date'  => now()->format('Y-m-d'),
            'payment_status' => 'paid',
        ]);

        app(StockService::class)->applyPurchaseItems($purchase, [[
            'medicine_id'    => $medicine->id,
            'batch_no'       => 'TEST-BATCH-99',
            'expiry_date'    => '2028-12-31',
            'qty'            => 25,
            'purchase_price' => 19.00,
            'mrp'            => 35.00,
            'selling_price'  => 31.00,
        ]]);

        $medicine->refresh();
        $this->assertSame($beforeQty + 25, $medicine->stock_qty);
        $this->assertDatabaseHas('medicine_batches', [
            'medicine_id'   => $medicine->id,
            'batch_no'      => 'TEST-BATCH-99',
            'qty_available' => 25,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'medicine_id' => $medicine->id,
            'type'        => 'purchase',
            'qty_change'  => 25,
        ]);
    }

    public function test_bulk_csv_validation_import_and_qr_label_sheet(): void
    {
        $tenant = Tenant::where('slug', 'apollocare-rx')->firstOrFail();
        $service = app(BulkMedicineImportService::class);

        $rows = [
            [
                '_row_number'   => 2,
                'name'          => 'Calpol 500mg Tablet',
                'generic_salt'  => 'Paracetamol 500mg',
                'brand'         => 'GSK',
                'category'      => 'Fever & Pain',
                'schedule_type' => 'OTC',
                'batch_no'      => 'CAL-500-A',
                'expiry_date'   => '2028-06-30',
                'purchase_price'=> '10.00',
                'mrp'           => '16.50',
                'selling_price' => '15.00',
                'stock_qty'     => '50',
            ],
            [
                '_row_number' => 3,
                'name'        => '',
                'batch_no'    => '',
                'expiry_date' => 'invalid-date',
                'mrp'         => '-5',
                'stock_qty'   => '-1',
            ],
        ];

        $validated = $service->validateRows($rows);
        $this->assertCount(1, $validated['valid']);
        $this->assertCount(1, $validated['errors']);

        $summary = $service->importValidRows($tenant, $validated['valid']);
        $this->assertSame(1, $summary['inserted']);
        $this->assertSame(0, $summary['failed']);

        $imported = Medicine::where('tenant_id', $tenant->id)->where('name', 'Calpol 500mg Tablet')->firstOrFail();
        $this->assertDatabaseHas('medicine_qr_codes', ['medicine_id' => $imported->id]);

        $dispenser = User::where('email', 'dispenser@apollocare-rx.com')->firstOrFail();
        $this->actingAs($dispenser)->get('/pharmacy-admin/qr-labels')->assertOk()->assertSee('Calpol 500mg Tablet');

        $purchaseStaff = User::where('email', 'purchase@apollocare-rx.com')->firstOrFail();
        $this->actingAs($purchaseStaff)->get('/pharmacy-admin/qr-labels')->assertOk();

        $contentStaff = User::where('email', 'gallery@apollocare-rx.com')->firstOrFail();
        $this->actingAs($contentStaff);
        $this->assertTrue(GalleryItemResource::canViewAny());
        $this->assertTrue(PharmacyInquiryResource::canViewAny());
        $this->assertFalse(MedicineResource::canViewAny());
        $this->assertFalse(PurchaseResource::canViewAny());
    }

    public function test_demo_portal_one_click_login_and_reset_work(): void
    {
        $this->get('/demo')
            ->assertOk()
            ->assertSee('Demo Pharmacy Admin Login')
            ->assertSee('Reset Demo Data');

        $demoAcc = DemoAccount::where('role_key', 'dispenser_staff')->firstOrFail();

        $this->post("/demo/login/{$demoAcc->id}")
            ->assertRedirect($demoAcc->portal_url);

        $this->assertAuthenticatedAs($demoAcc->user);

        $this->post('/demo/reset')->assertRedirect();
    }

    public function test_unified_landing_page_preserves_hospital_and_includes_pharmacy_suite(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Multispecialty Pro')
            ->assertSee('Kashi Vision Eye Care')
            ->assertSee('U80302UP2019PTC120912')
            ->assertSee('workboatmedia@gmail.com')
            ->assertSee('+91 7607777883')
            ->assertSee('Interactive Hospital &amp; Pharmacy Demo Showcase', false)
            ->assertSee('ApolloCare Rx Pharmacy')
            ->assertSee('Unified RBAC, Database CMS')
            ->assertDontSee('.localhost:8000');
    }

    public function test_path_based_hospital_and_pharmacy_portals_work(): void
    {
        \App\Models\Hospital::create([
            'slug'   => 'heritage-hospital',
            'name'   => 'Heritage Hospital',
            'status' => 'active',
        ]);

        $this->get('/heritage-hospital')->assertOk()->assertSee('Heritage Hospital');
        $this->get('/heritage-hospital/departments')->assertOk();
        $this->get('/heritage-hospital/doctors')->assertOk();
        $this->get('/heritage-hospital/appointment')->assertOk();

        $this->get('/apollocare-rx')->assertOk()->assertSee('ApolloCare Rx Pharmacy');
        $this->get('/apollocare-rx/medicine/dolo-650mg-tablet')->assertOk()->assertSee('<svg', false);
        $this->get('/apollocare-rx/about')->assertOk();
        $this->get('/apollocare-rx/gallery')->assertOk();
        $this->get('/apollocare-rx/contact')->assertOk();
    }

    public function test_pharmacy_dashboard_and_sales_report_with_rbac(): void
    {
        $owner = User::where('email', 'owner@apollocare-rx.com')->firstOrFail();
        $dispenser = User::where('email', 'dispenser@apollocare-rx.com')->firstOrFail();
        $purchase = User::where('email', 'purchase@apollocare-rx.com')->firstOrFail();

        $this->actingAs($owner)
            ->get('/pharmacy-admin')
            ->assertOk()
            ->assertSee('Pharmacy Operations Dashboard')
            ->assertSee('Sales vs. Purchase Spend');

        $this->actingAs($owner)
            ->get('/pharmacy-admin/sales-report')
            ->assertOk()
            ->assertSee('Pharmacy Sales Report')
            ->assertSee('Taxable Subtotal')
            ->assertSee('Reset Filters')
            ->assertSee('Gross Profit')
            ->assertSee('RX-2026-1001');

        $this->actingAs($owner)
            ->get('/pharmacy-admin/sales-report?page=2')
            ->assertOk()
            ->assertSee('RX-2026-1011')
            ->assertSee('RX-2026-1012');

        // Dispenser can view Sales Report but COGS/Gross Profit are hidden
        $this->flushSession();
        $this->actingAs($dispenser)
            ->get('/pharmacy-admin/sales-report')
            ->assertOk()
            ->assertDontSee('Gross Profit');

        // Purchase staff cannot access Sales Report
        $this->flushSession();
        $this->actingAs($purchase)
            ->get('/pharmacy-admin/sales-report')
            ->assertForbidden();
    }

    public function test_seven_method_suite_landing_page_renders_cleanly(): void
    {
        $this->get('/suite')
            ->assertOk()
            ->assertSee('One Unified Platform for Hospitals &amp; Pharmacies.', false)
            ->assertSee('hero-three-canvas')
            ->assertSee('design-system.css')
            ->assertSee('scroll-motion.js');
    }

    public function test_dashboard_and_sales_report_degrade_gracefully_without_sales_table(): void
    {
        \Illuminate\Support\Facades\Schema::dropIfExists('sale_items');
        \Illuminate\Support\Facades\Schema::dropIfExists('sales');

        $owner = User::where('email', 'owner@apollocare-rx.com')->firstOrFail();

        $this->actingAs($owner)->get('/pharmacy-admin')->assertOk()->assertSee('Live Inventory');
        $this->actingAs($owner)->get('/pharmacy-admin/sales-report')->assertOk()->assertSee('No invoices matched');
    }

    public function test_pharmacy_admin_post_login_works_without_405(): void
    {
        $this->get('/pharmacy-admin/login')->assertOk()->assertSee('pharmacy-admin/login');

        $this->post('/pharmacy-admin/login', [
            'email'    => 'owner@apollocare-rx.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/pharmacy-admin/login', [
            'email'    => 'owner@apollocare-rx.com',
            'password' => 'password',
        ])->assertRedirect();

        $this->assertAuthenticated();
    }

    public function test_website_qr_flyer_scan_logging_and_quick_callback(): void
    {
        $owner = User::where('email', 'owner@apollocare-rx.com')->firstOrFail();
        $contentStaff = User::where('email', 'gallery@apollocare-rx.com')->firstOrFail();

        $this->actingAs($owner)
            ->get('/pharmacy-admin/website-qr-flyer')
            ->assertOk()
            ->assertSee('A4 Counter / Standee QR Flyer')
            ->assertSee('<svg', false);

        $this->flushSession();
        $this->actingAs($contentStaff)
            ->get('/pharmacy-admin/website-qr-flyer')
            ->assertForbidden();

        // Public scan logs to qr_scan_logs and renders WhatsApp, SMS, and Callback form
        $this->get('/apollocare-rx?src=qr')
            ->assertOk()
            ->assertSee('Contact on WhatsApp')
            ->assertSee('Send SMS')
            ->assertSee('Quick Inquiry / Callback Request');

        $this->assertDatabaseHas('qr_scan_logs', [
            'source' => 'website_qr',
        ]);

        // Quick callback submission saves to pharmacy_inquiries
        $this->post('/apollocare-rx/contact', [
            'name'            => 'Sonia Verma',
            'phone'           => '+91 9876500111',
            'medicine_needed' => 'Dolo 650mg',
            'message'         => '2 strips needed',
        ])->assertRedirect();

        $this->assertDatabaseHas('pharmacy_inquiries', [
            'type'    => 'medicine_request',
            'name'    => 'Sonia Verma',
            'subject' => 'Dolo 650mg',
        ]);
    }

    public function test_bhagirathi_legal_and_about_pages_render_cleanly(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Upchar Website Shop')
            ->assertSee('Bhagirathi Enterprises')
            ->assertSee('100+ Websites Delivered')
            ->assertSee('Pathology Labs &amp; Diagnostic Centers', false)
            ->assertSee('Hotel Management Websites')
            ->assertSee('Other Custom Business Websites')
            ->assertSee('+91 6393591977');

        foreach ([
            '/about' => '100+ Websites Delivered Across Healthcare',
            '/terms-and-conditions' => 'Terms &amp; Conditions',
            '/cancellation-policy' => 'Cancellation Policy',
            '/refund-policy' => 'Refund Policy',
        ] as $path => $heading) {
            $this->get($path)
                ->assertOk()
                ->assertSee($heading, false)
                ->assertSee('Upchar Website Shop')
                ->assertSee('Bhagirathi Enterprises')
                ->assertSee('Ledhupur, Varanasi, Uttar Pradesh, India')
                ->assertSee('+91 6393591977');
        }
    }

    public function test_pharmacy_and_hospital_launch_provision_isolated_drives_with_rbac(): void
    {
        // Invalid drive slug rejected (422)
        $this->postJson('/pharmacy/book-design', [
            'pharmacy_name' => 'Bad Slug Store',
            'owner_name'    => 'Rahul',
            'phone'         => '6393591977',
            'drive_slug'    => 'bad.slug!',
        ])->assertStatus(422)->assertJsonValidationErrors(['drive_slug']);

        // Valid pharmacy booking with user's test inputs
        $res = $this->postJson('/pharmacy/book-design', [
            'pharmacy_name' => 'testing pharmacy 2',
            'owner_name'    => 'rahul',
            'phone'         => '6393591977',
            'city'          => 'varanasi',
            'email'         => 'amitctu67@gmail.com',
            'drive_slug'    => 'testing2',
            'theme_key'     => 'retail-chemist-pro',
        ]);

        $res->assertOk()
            ->assertJson([
                'success'    => true,
                'drive_slug' => 'testing2',
                'drive_path' => 'storage/drives/pharmacy/testing2',
            ]);

        $driveRoot = storage_path('drives/pharmacy/testing2');
        $this->assertFileExists("{$driveRoot}/config.json");
        $this->assertFileExists("{$driveRoot}/uploads/.htaccess");
        $this->assertDirectoryExists("{$driveRoot}/qr");
        $this->assertDirectoryExists("{$driveRoot}/imports");
        $this->assertDirectoryExists("{$driveRoot}/exports");

        // Duplicate slug rejected (422)
        $this->postJson('/pharmacy/book-design', [
            'pharmacy_name' => 'Duplicate Store',
            'owner_name'    => 'Rahul',
            'phone'         => '6393591977',
            'drive_slug'    => 'testing2',
        ])->assertStatus(422)->assertJsonValidationErrors(['drive_slug']);

        // Scoped drive storefront renders
        $this->get('/drives/pharmacy/testing2')
            ->assertOk()
            ->assertSee('testing pharmacy 2');

        // Cross-drive RBAC enforcement: ApolloCare owner (tenant 1) cannot access testing2 admin
        $apolloOwner = User::where('email', 'owner@apollocare-rx.com')->firstOrFail();
        $this->actingAs($apolloOwner)
            ->get('/drives/pharmacy/testing2/admin')
            ->assertForbidden();

        // Hospital isolated drive booking
        $hospRes = $this->postJson('/platform/book-design', [
            'template_name' => 'Multispecialty Pro',
            'hospital_name' => 'Kashi Care Hospital',
            'contact_name'  => 'Dr. Sharma',
            'phone'         => '6393591977',
            'city'          => 'Varanasi',
            'drive_slug'    => 'kashi-care',
        ]);

        $hospRes->assertOk()
            ->assertJson([
                'success'    => true,
                'drive_slug' => 'kashi-care',
                'drive_path' => 'storage/drives/hospital/kashi-care',
            ]);

        $this->assertFileExists(storage_path('drives/hospital/kashi-care/config.json'));
        $this->get('/drives/hospital/kashi-care')
            ->assertOk()
            ->assertSee('Kashi Care Hospital');

        // Clean up test drive folders
        \Illuminate\Support\Facades\File::deleteDirectory(storage_path('drives/pharmacy/testing2'));
        \Illuminate\Support\Facades\File::deleteDirectory(storage_path('drives/hospital/kashi-care'));
    }
}
