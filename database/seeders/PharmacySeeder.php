<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CmsPage;
use App\Models\DemoAccount;
use App\Models\GalleryItem;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\PharmacyInquiry;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\TenantThemeConfig;
use App\Models\User;
use App\Services\Pharmacy\QrCodeService;
use App\Services\Pharmacy\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PharmacySeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $pharmacyPermissions = [
            'medicines.view',
            'medicines.create',
            'medicines.edit',
            'medicines.update',
            'medicines.delete',
            'medicines.bulk_upload',
            'bulk_upload.run',
            'qr.generate',
            'qr.export',
            'purchases.view',
            'purchases.create',
            'stock.adjust',
            'gallery.manage',
            'inquiries.manage',
            'cms.edit',
            'settings.edit',
            'tenants.manage',
            'staff.manage',
            'reports.sales.view',
            'reports.sales.export',
        ];

        foreach ($pharmacyPermissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->givePermissionTo($pharmacyPermissions);

        Role::firstOrCreate(['name' => 'pharmacy_admin', 'guard_name' => 'web'])->syncPermissions([
            'medicines.view', 'medicines.create', 'medicines.edit', 'medicines.update', 'medicines.delete',
            'medicines.bulk_upload', 'bulk_upload.run', 'qr.generate', 'qr.export',
            'purchases.view', 'purchases.create', 'stock.adjust',
            'gallery.manage', 'inquiries.manage', 'cms.edit', 'settings.edit', 'staff.manage',
            'reports.sales.view', 'reports.sales.export',
        ]);

        Role::firstOrCreate(['name' => 'purchase_staff', 'guard_name' => 'web'])->syncPermissions([
            'medicines.view', 'medicines.create', 'medicines.edit', 'medicines.update',
            'purchases.view', 'purchases.create', 'stock.adjust',
            'medicines.bulk_upload', 'bulk_upload.run', 'qr.generate', 'qr.export',
        ]);

        Role::firstOrCreate(['name' => 'dispenser_staff', 'guard_name' => 'web'])->syncPermissions([
            'medicines.view', 'medicines.update', 'stock.adjust', 'qr.export', 'inquiries.manage',
            'reports.sales.view',
        ]);

        Role::firstOrCreate(['name' => 'content_staff', 'guard_name' => 'web'])->syncPermissions([
            'gallery.manage', 'inquiries.manage',
        ]);

        // Ensure Super Admin user exists
        $super = User::firstOrCreate(
            ['email' => 'super@platform.com'],
            ['name' => 'Upchar Super Admin', 'password' => Hash::make('password'), 'is_active' => true]
        );
        if (! $super->hasRole('super_admin')) {
            $super->assignRole('super_admin');
        }

        // 1. Demo Pharmacy 1: ApolloCare Rx
        $apollo = Tenant::updateOrCreate(
            ['slug' => 'apollocare-rx'],
            [
                'name'                 => 'ApolloCare Rx Pharmacy',
                'tagline'              => '24x7 Cold-Chain Certified Retail & Online Pharmacy',
                'drug_license_no'      => 'DL-UP-20B-2024-8841',
                'pharmacist_in_charge' => 'Dr. Ananya Sharma, B.Pharm',
                'pharmacist_reg_no'    => 'UPPC-49201',
                'gstin'                => '09AABCA4412K1Z9',
                'phone'                => '+91 7607777883',
                'whatsapp'             => '+917607777883',
                'email'                => 'care@apollocare-rx.com',
                'address'              => '14, Hazratganj Medical Plaza',
                'city'                 => 'Lucknow',
                'working_hours'        => ['Mon–Sat' => '8:00 AM – 11:00 PM', 'Sunday' => '9:00 AM – 9:00 PM'],
                'status'               => 'active',
                'is_demo'              => true,
                'features'             => ['qr_labels' => true, 'bulk_upload' => true, 'whatsapp_orders' => true],
            ]
        );

        $theme1 = TenantThemeConfig::THEMES['retail-chemist-pro'];
        TenantThemeConfig::updateOrCreate(
            ['tenant_id' => $apollo->id],
            [
                'theme_key'       => 'retail-chemist-pro',
                'primary_color'   => $theme1['primary_color'],
                'secondary_color' => $theme1['secondary_color'],
                'bg_color'        => $theme1['bg_color'],
                'surface_color'   => $theme1['surface_color'],
                'font_family'     => $theme1['font_family'],
                'header_style'    => $theme1['header_style'],
            ]
        );

        // 2. Demo Pharmacy 2: Sanjeevani 24x7 Emergency
        $sanjeevani = Tenant::updateOrCreate(
            ['slug' => 'sanjeevani-24x7'],
            [
                'name'                 => 'Sanjeevani 24x7 Emergency Chemist',
                'tagline'              => 'Round-the-Clock Trauma, Cardiac & Critical Care Medicines',
                'drug_license_no'      => 'DL-DL-21B-2025-1109',
                'pharmacist_in_charge' => 'Rohan Deshmukh, M.Pharm',
                'pharmacist_reg_no'    => 'DLPC-88120',
                'gstin'                => '07AAACS9912L1Z2',
                'phone'                => '+91 9811002233',
                'whatsapp'             => '+919811002233',
                'email'                => 'desk@sanjeevani24x7.in',
                'address'              => 'Opposite Trauma Gate 2, AIIMS Road',
                'city'                 => 'New Delhi',
                'working_hours'        => ['All Days' => 'Open 24 Hours'],
                'status'               => 'active',
                'is_demo'              => true,
                'features'             => ['qr_labels' => true, 'bulk_upload' => true, 'whatsapp_orders' => true],
            ]
        );

        $theme2 = TenantThemeConfig::THEMES['emergency-24x7'];
        TenantThemeConfig::updateOrCreate(
            ['tenant_id' => $sanjeevani->id],
            [
                'theme_key'       => 'emergency-24x7',
                'primary_color'   => $theme2['primary_color'],
                'secondary_color' => $theme2['secondary_color'],
                'bg_color'        => $theme2['bg_color'],
                'surface_color'   => $theme2['surface_color'],
                'font_family'     => $theme2['font_family'],
                'header_style'    => $theme2['header_style'],
            ]
        );

        // Seed Staff & Demo Accounts for ApolloCare Rx (1 Admin + 3 Role-Scoped Staff)
        $staffSpecs = [
            [
                'email' => 'owner@apollocare-rx.com',
                'name'  => 'ApolloCare Owner',
                'role'  => 'pharmacy_admin',
                'label' => 'Pharmacy Admin (Owner)',
                'desc'  => 'Full control over staff RBAC, CMS, theme/colors, purchases, stock, bulk upload & QR labels.',
                'url'   => '/pharmacy-admin',
                'order' => 1,
            ],
            [
                'email' => 'purchase@apollocare-rx.com',
                'name'  => 'Vikram Purchase Staff',
                'role'  => 'purchase_staff',
                'label' => 'Stock & Purchase Staff',
                'desc'  => 'Supplier purchase invoices, stock-in/expiry tracking, CSV/XLSX bulk upload & QR labels.',
                'url'   => '/pharmacy-admin/purchases',
                'order' => 2,
            ],
            [
                'email' => 'dispenser@apollocare-rx.com',
                'name'  => 'Neha Dispenser Staff',
                'role'  => 'dispenser_staff',
                'label' => 'Counter / Dispenser Staff',
                'desc'  => 'Medicine lookup, QR scan/export, stock availability check & inquiry follow-up.',
                'url'   => '/pharmacy-admin/medicines',
                'order' => 3,
            ],
            [
                'email' => 'gallery@apollocare-rx.com',
                'name'  => 'Ritu Content Staff',
                'role'  => 'content_staff',
                'label' => 'Content / Gallery Staff',
                'desc'  => 'Gallery photo uploads/captions and basic customer inquiry viewing.',
                'url'   => '/pharmacy-admin/gallery-items',
                'order' => 4,
            ],
        ];
        foreach ($staffSpecs as $spec) {
            $u = User::firstOrCreate(
                ['email' => $spec['email']],
                [
                    'name'      => $spec['name'],
                    'password'  => Hash::make('password'),
                    'tenant_id' => $apollo->id,
                    'is_active' => true,
                ]
            );
            $u->syncRoles([$spec['role']]);

            DemoAccount::updateOrCreate(
                ['tenant_id' => $apollo->id, 'user_id' => $u->id],
                [
                    'label'       => $spec['label'],
                    'role_key'    => $spec['role'],
                    'description' => $spec['desc'],
                    'portal_url'  => $spec['url'],
                    'is_active'   => true,
                    'sort_order'  => $spec['order'],
                ]
            );
        }

        // Seed Medicines for ApolloCare Rx (10 medicines) + Sanjeevani (2 medicines)
        $qrService = app(QrCodeService::class);
        $apolloMedicines = [
            ['Dolo 650mg Tablet', 'Paracetamol 650mg', 'Micro Labs', 'Fever & Pain', 'OTC', '15 Tablets', 'A-01', 21.50, 33.60, 30.00, 120, 'DL650-26A', '2028-01-14'],
            ['Augmentin 625 Duo', 'Amoxycillin 500mg + Clavulanic Acid 125mg', 'GSK', 'Antibiotics', 'Rx', '10 Tablets', 'B-04', 145.00, 223.00, 198.00, 45, 'AUG-99B', '2027-11-30'],
            ['Pan-D Capsule', 'Pantoprazole 40mg + Domperidone 30mg', 'Alkem', 'Gastro Care', 'Rx', '15 Capsules', 'A-08', 132.00, 210.00, 185.00, 60, 'PND-44C', '2027-08-20'],
            ['Glycomet-GP 1', 'Glimepiride 1mg + Metformin 500mg', 'USV', 'Diabetes Care', 'Rx', '15 Tablets', 'C-02', 95.00, 148.00, 132.00, 80, 'GLY-12X', '2027-12-15'],
            ['Telma 40 Tablet', 'Telmisartan 40mg', 'Glenmark', 'Cardiac Care', 'Rx', '15 Tablets', 'C-05', 148.00, 232.00, 205.00, 50, 'TLM-71K', '2028-03-10'],
            ['Azithral 500 Tablet', 'Azithromycin 500mg', 'Alembic', 'Antibiotics', 'Rx', '5 Tablets', 'B-02', 78.00, 119.50, 108.00, 8, 'AZI-50M', now()->addDays(40)->format('Y-m-d')],
            ['Shelcal 500 Tablet', 'Calcium 500mg + Vitamin D3', 'Torrent', 'Vitamins & Supplements', 'OTC', '15 Tablets', 'D-01', 88.00, 144.30, 128.00, 95, 'SHL-18D', '2028-05-01'],
            ['Montair LC Tablet', 'Montelukast 10mg + Levocetirizine 5mg', 'Cipla', 'Respiratory', 'Rx', '15 Tablets', 'E-03', 155.00, 246.00, 218.00, 35, 'MNT-21L', '2027-09-25'],
            ['ORS Electral Powder', 'Oral Rehydration Salts IP', 'FDC', 'First Aid & Hydration', 'OTC', '21.8g Sachet', 'F-01', 14.00, 22.50, 20.00, 150, 'ORS-09E', '2028-06-30'],
            ['Becosules Capsule', 'Vitamin B-Complex + Vitamin C', 'Pfizer', 'Vitamins & Supplements', 'OTC', '20 Capsules', 'D-04', 36.00, 54.60, 49.00, 5, 'BEC-33P', now()->addDays(35)->format('Y-m-d')],
        ];

        $seededMeds = [];
        foreach ($apolloMedicines as [$name, $salt, $brand, $catName, $sched, $pack, $rack, $pp, $mrp, $sp, $qty, $batchNo, $exp]) {
            $cat = Category::firstOrCreate(
                ['tenant_id' => $apollo->id, 'slug' => Str::slug($catName)],
                ['name' => $catName, 'is_active' => true]
            );
            $med = Medicine::updateOrCreate(
                ['tenant_id' => $apollo->id, 'slug' => Str::slug($name)],
                [
                    'category_id'    => $cat->id,
                    'name'           => $name,
                    'generic_salt'   => $salt,
                    'brand'          => $brand,
                    'schedule_type'  => $sched,
                    'pack_size'      => $pack,
                    'rack_shelf'     => $rack,
                    'purchase_price' => $pp,
                    'mrp'            => $mrp,
                    'selling_price'  => $sp,
                    'stock_qty'      => $qty,
                    'reorder_level'  => 15,
                    'is_active'      => true,
                ]
            );
            $batch = MedicineBatch::updateOrCreate(
                ['tenant_id' => $apollo->id, 'medicine_id' => $med->id, 'batch_no' => $batchNo],
                [
                    'mfg_date'       => now()->subMonths(3)->format('Y-m-d'),
                    'expiry_date'    => $exp,
                    'purchase_price' => $pp,
                    'mrp'            => $mrp,
                    'selling_price'  => $sp,
                    'qty_received'   => $qty,
                    'qty_available'  => $qty,
                    'is_active'      => true,
                ]
            );
            $qrService->generateForMedicine($med, $batch);
            $seededMeds[] = [$med, $batch];
        }

        // Seed 2 medicines for Sanjeevani 24x7
        foreach ([
            ['Ecosprin 75 Tablet', 'Aspirin 75mg', 'USV', 'Cardiac Care', 'Rx', '14 Tablets', 'EM-01', 4.50, 7.20, 6.50, 200, 'ECO-75A', '2028-04-01'],
            ['Sorbitrate 5mg Tablet', 'Isosorbide Dinitrate 5mg', 'Abbott', 'Emergency Cardiac', 'Rx', '50 Tablets', 'EM-02', 28.00, 44.50, 40.00, 65, 'SRB-05E', '2028-02-15'],
        ] as [$name, $salt, $brand, $catName, $sched, $pack, $rack, $pp, $mrp, $sp, $qty, $batchNo, $exp]) {
            $cat = Category::firstOrCreate(
                ['tenant_id' => $sanjeevani->id, 'slug' => Str::slug($catName)],
                ['name' => $catName, 'is_active' => true]
            );
            $med = Medicine::updateOrCreate(
                ['tenant_id' => $sanjeevani->id, 'slug' => Str::slug($name)],
                [
                    'category_id' => $cat->id, 'name' => $name, 'generic_salt' => $salt, 'brand' => $brand,
                    'schedule_type' => $sched, 'pack_size' => $pack, 'rack_shelf' => $rack,
                    'purchase_price' => $pp, 'mrp' => $mrp, 'selling_price' => $sp, 'stock_qty' => $qty, 'is_active' => true,
                ]
            );
            $batch = MedicineBatch::updateOrCreate(
                ['tenant_id' => $sanjeevani->id, 'medicine_id' => $med->id, 'batch_no' => $batchNo],
                [
                    'mfg_date' => now()->subMonths(2)->format('Y-m-d'), 'expiry_date' => $exp,
                    'purchase_price' => $pp, 'mrp' => $mrp, 'selling_price' => $sp,
                    'qty_received' => $qty, 'qty_available' => $qty, 'is_active' => true,
                ]
            );
            $qrService->generateForMedicine($med, $batch);
        }

        // Seed 1 Supplier + 1 Purchase Invoice (if not already seeded)
        if (Purchase::where('tenant_id', $apollo->id)->where('invoice_no', 'INV-2026-8801')->doesntExist()) {
            $supplier = Supplier::firstOrCreate(
                ['tenant_id' => $apollo->id, 'name' => 'MedLine Distributors Pvt Ltd'],
                ['gstin' => '09AAACM1234F1Z5', 'phone' => '+91 9911223344', 'address' => 'Aminabad Pharma Market, Lucknow']
            );
            $purchase = Purchase::create([
                'tenant_id'      => $apollo->id,
                'supplier_id'    => $supplier->id,
                'supplier_name'  => $supplier->name,
                'gstin'          => $supplier->gstin,
                'invoice_no'     => 'INV-2026-8801',
                'purchase_date'  => now()->subDays(2)->format('Y-m-d'),
                'payment_status' => 'paid',
                'tax_amount'     => 180.00,
                'notes'          => 'Monthly restock invoice',
            ]);
            app(StockService::class)->applyPurchaseItems($purchase, [
                [
                    'medicine_id'    => $seededMeds[0][0]->id,
                    'batch_no'       => 'DL650-26B',
                    'mfg_date'       => now()->subMonth()->format('Y-m-d'),
                    'expiry_date'    => '2028-04-30',
                    'qty'            => 40,
                    'purchase_price' => 21.00,
                    'mrp'            => 33.60,
                    'selling_price'  => 30.00,
                ],
                [
                    'medicine_id'    => $seededMeds[1][0]->id,
                    'batch_no'       => 'AUG-99C',
                    'mfg_date'       => now()->subMonth()->format('Y-m-d'),
                    'expiry_date'    => '2028-01-31',
                    'qty'            => 20,
                    'purchase_price' => 142.00,
                    'mrp'            => 223.00,
                    'selling_price'  => 198.00,
                ],
            ]);
        }

        // Seed About Us CMS Page + Gallery + Sample Inquiry
        CmsPage::updateOrCreate(
            ['tenant_id' => $apollo->id, 'slug' => 'about'],
            [
                'title'        => 'Licensed, Cold-Chain Certified Pharmacy in Lucknow',
                'subtitle'     => 'Serving patients with 100% genuine medicines and transparent batch tracking.',
                'body'         => "ApolloCare Rx Pharmacy operates under strict CDSCO guidelines with continuous 2°C–8°C cold-chain monitoring for insulin, vaccines, and biologics.\n\nEvery medicine dispensed carries verified batch and expiry details accessible via QR code.",
                'is_published' => true,
            ]
        );

        foreach ([
            ['Storefront & Reception', 'storefront', 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=900&q=80', 'Modern patient-friendly pharmacy counter'],
            ['Organized Medicine Racks', 'racks', 'https://images.unsplash.com/photo-1576602976047-174e57a47881?auto=format&fit=crop&w=900&q=80', 'Alphabetical & temperature-zoned shelving'],
            ['Cold Chain Refrigeration', 'cold_chain', 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=900&q=80', '2°C–8°C digital temperature monitored units'],
            ['Pharmacist Team', 'team', 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=900&q=80', 'Registered pharmacists on duty'],
        ] as $idx => [$title, $cat, $img, $cap]) {
            GalleryItem::firstOrCreate(
                ['tenant_id' => $apollo->id, 'title' => $title],
                ['category' => $cat, 'image_path' => $img, 'caption' => $cap, 'sort_order' => $idx, 'is_active' => true]
            );
        }

        PharmacyInquiry::firstOrCreate(
            ['reference_no' => 'INQ-DEMO01'],
            [
                'tenant_id' => $apollo->id,
                'type'      => 'contact',
                'name'      => 'Priya Verma',
                'phone'     => '+91 9876543210',
                'subject'   => 'Monthly Diabetes Refill',
                'message'   => 'Please confirm availability of Glycomet-GP 1 (2 strips).',
                'status'    => 'new',
            ]
        );

        // Seed 12 Realistic Sales Invoices for Dashboard & Sales Report
        if (Sale::where('tenant_id', $apollo->id)->doesntExist() && count($seededMeds) >= 8) {
            $ownerUser = User::where('email', 'owner@apollocare-rx.com')->first();
            $dispUser = User::where('email', 'dispenser@apollocare-rx.com')->first();
            $payments = ['upi', 'cash', 'card', 'upi', 'credit', 'cash', 'upi', 'card', 'upi', 'cash', 'upi', 'card'];
            $customers = [
                'Aarav Tiwari', 'Meera Singh', 'Walk-in Customer', 'Rajesh Khanna',
                'Sunita Devi', 'Walk-in Customer', 'Karan Malhotra', 'Pooja Nair',
                'Deepak Joshi', 'Anjali Mishra', 'Walk-in Customer', 'Suresh Gupta',
            ];

            for ($i = 0; $i < 12; $i++) {
                $daysAgo = $i === 0 ? 0 : ($i <= 3 ? $i : ($i * 2));
                $medPair = $seededMeds[$i % count($seededMeds)];
                $medPair2 = $seededMeds[($i + 3) % count($seededMeds)];
                [$m1, $b1] = $medPair;
                [$m2, $b2] = $medPair2;

                $q1 = ($i % 3) + 1;
                $q2 = ($i % 2) + 1;
                $sub = round(($m1->selling_price * $q1) + ($m2->selling_price * $q2), 2);
                $disc = $i % 4 === 0 ? round($sub * 0.05, 2) : 0;
                $tax = round(($sub - $disc) * 0.12, 2);
                $refund = $i === 5 ? round($m1->selling_price, 2) : 0;
                $net = round($sub - $disc + $tax - $refund, 2);
                $cogs = round(($m1->purchase_price * $q1) + ($m2->purchase_price * $q2), 2);

                $sale = Sale::create([
                    'tenant_id'       => $apollo->id,
                    'invoice_no'      => 'RX-2026-' . str_pad((string) (1001 + $i), 4, '0', STR_PAD_LEFT),
                    'sale_date'       => now()->subDays($daysAgo)->subHours($i % 6),
                    'customer_name'   => $customers[$i],
                    'customer_phone'  => '+91 98' . str_pad((string) (10000000 + $i * 123456), 8, '0', STR_PAD_LEFT),
                    'payment_method'  => $payments[$i],
                    'subtotal'        => $sub,
                    'discount_amount' => $disc,
                    'tax_amount'      => $tax,
                    'refund_amount'   => $refund,
                    'net_amount'      => $net,
                    'cogs_amount'     => $cogs,
                    'status'          => $refund > 0 ? 'partial_refund' : 'completed',
                    'served_by'       => ($i % 2 === 0 ? $dispUser?->id : $ownerUser?->id),
                ]);

                SaleItem::create([
                    'tenant_id'       => $apollo->id,
                    'sale_id'         => $sale->id,
                    'medicine_id'     => $m1->id,
                    'batch_id'        => $b1->id,
                    'batch_no'        => $b1->batch_no,
                    'qty'             => $q1,
                    'unit_price'      => $m1->selling_price,
                    'cost_price'      => $m1->purchase_price,
                    'discount_amount' => $disc,
                    'tax_amount'      => round($tax * 0.6, 2),
                    'line_total'      => round($m1->selling_price * $q1, 2),
                ]);

                SaleItem::create([
                    'tenant_id'       => $apollo->id,
                    'sale_id'         => $sale->id,
                    'medicine_id'     => $m2->id,
                    'batch_id'        => $b2->id,
                    'batch_no'        => $b2->batch_no,
                    'qty'             => $q2,
                    'unit_price'      => $m2->selling_price,
                    'cost_price'      => $m2->purchase_price,
                    'discount_amount' => 0,
                    'tax_amount'      => round($tax * 0.4, 2),
                    'line_total'      => round($m2->selling_price * $q2, 2),
                ]);
            }
        }
    }
}
