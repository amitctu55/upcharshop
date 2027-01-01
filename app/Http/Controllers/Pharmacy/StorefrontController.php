<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Http\Middleware\ResolvePharmacyTenant;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\CmsPage;
use App\Models\GalleryItem;
use App\Models\Medicine;
use App\Models\PharmacyInquiry;
use App\Models\QrScanLog;
use App\Models\Tenant;
use App\Services\Pharmacy\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class StorefrontController extends Controller
{
    public function home(Request $request, ?Tenant $tenant = null)
    {
        $tenant = $tenant ?? app('current.tenant');
        $theme = ResolvePharmacyTenant::effectiveTheme($tenant, $request);

        if ($request->query('src') === 'qr' && Schema::hasTable('qr_scan_logs')) {
            QrScanLog::create([
                'tenant_id'  => $tenant->id,
                'source'     => 'website_qr',
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
                'referrer'   => substr((string) $request->headers->get('referer', ''), 0, 500) ?: null,
                'scanned_at' => now(),
            ]);
        }

        $categories = Category::where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $query = Medicine::with(['category', 'batches', 'latestQrCode'])
            ->where('tenant_id', $tenant->id)
            ->where('is_active', true);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('generic_salt', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($catSlug = $request->query('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $catSlug));
        }

        if (in_array($request->query('schedule'), ['Rx', 'OTC'], true)) {
            $query->where('schedule_type', $request->query('schedule'));
        }

        if ($stock = $request->query('stock')) {
            if ($stock === 'in_stock') {
                $query->whereColumn('stock_qty', '>', 'reorder_level');
            } elseif ($stock === 'low_stock') {
                $query->where('stock_qty', '>', 0)->whereColumn('stock_qty', '<=', 'reorder_level');
            } elseif ($stock === 'out_of_stock') {
                $query->where('stock_qty', '<=', 0);
            }
        }

        $medicines = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('pharmacy.storefront.home', compact('tenant', 'theme', 'categories', 'medicines'));
    }

    public function medicine(Request $request, Tenant $tenant, string $medicineSlug, QrCodeService $qrService)
    {
        $theme = ResolvePharmacyTenant::effectiveTheme($tenant, $request);

        $medicine = Medicine::with(['category', 'batches', 'latestQrCode'])
            ->where('tenant_id', $tenant->id)
            ->where(fn ($q) => $q->where('slug', $medicineSlug)->orWhere('id', is_numeric($medicineSlug) ? (int) $medicineSlug : 0))
            ->firstOrFail();

        $qrCode = $medicine->latestQrCode ?? $qrService->generateForMedicine($medicine);

        if ($request->query('src') === 'qr' && Schema::hasTable('qr_scan_logs')) {
            QrScanLog::create([
                'tenant_id'   => $tenant->id,
                'medicine_id' => $medicine->id,
                'source'      => 'medicine_qr',
                'ip_address'  => $request->ip(),
                'user_agent'  => substr((string) $request->userAgent(), 0, 500),
                'referrer'    => substr((string) $request->headers->get('referer', ''), 0, 500) ?: null,
                'scanned_at'  => now(),
            ]);
        }

        $related = Medicine::where('tenant_id', $tenant->id)
            ->where('id', '!=', $medicine->id)
            ->where('is_active', true)
            ->when($medicine->category_id, fn ($q) => $q->where('category_id', $medicine->category_id))
            ->limit(4)
            ->get();

        return view('pharmacy.storefront.medicine', compact('tenant', 'theme', 'medicine', 'qrCode', 'related'));
    }

    public function about(Request $request, Tenant $tenant)
    {
        $theme = ResolvePharmacyTenant::effectiveTheme($tenant, $request);
        $aboutPage = CmsPage::where('tenant_id', $tenant->id)
            ->where('slug', 'about')
            ->first();

        return view('pharmacy.storefront.about', compact('tenant', 'theme', 'aboutPage'));
    }

    public function gallery(Request $request, Tenant $tenant)
    {
        $theme = ResolvePharmacyTenant::effectiveTheme($tenant, $request);
        $activeCategory = $request->query('category', 'all');

        $items = GalleryItem::where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->when($activeCategory !== 'all', fn ($q) => $q->where('category', $activeCategory))
            ->orderBy('sort_order')
            ->get();

        $categories = GalleryItem::CATEGORIES;

        return view('pharmacy.storefront.gallery', compact('tenant', 'theme', 'items', 'categories', 'activeCategory'));
    }

    public function contact(Request $request, Tenant $tenant)
    {
        $theme = ResolvePharmacyTenant::effectiveTheme($tenant, $request);

        return view('pharmacy.storefront.contact', compact('tenant', 'theme'));
    }

    public function storeContact(Request $request, Tenant $tenant)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:120',
            'phone'           => 'required|string|max:30',
            'email'           => 'nullable|email|max:150',
            'subject'         => 'nullable|string|max:150',
            'medicine_needed' => 'nullable|string|max:200',
            'message'         => 'nullable|string|max:2000',
        ]);

        $msgParts = [];
        if (! empty($data['medicine_needed'])) {
            $msgParts[] = 'Medicine Needed: ' . $data['medicine_needed'];
        }
        if (! empty($data['message'])) {
            $msgParts[] = $data['message'];
        }
        $finalMessage = implode(' | ', $msgParts) ?: 'Callback / Medicine Inquiry from Storefront';

        $ref = 'INQ-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 6));

        $inquiry = PharmacyInquiry::create([
            'tenant_id'    => $tenant->id,
            'type'         => ! empty($data['medicine_needed']) ? 'medicine_request' : 'contact',
            'reference_no' => $ref,
            'name'         => $data['name'],
            'phone'        => $data['phone'],
            'email'        => $data['email'] ?? null,
            'subject'      => $data['subject'] ?? ($data['medicine_needed'] ?? 'Storefront Inquiry'),
            'message'      => $finalMessage,
            'status'       => 'new',
        ]);

        AuditLog::record('inquiry.submitted', $tenant->id, $inquiry, ['reference' => $ref]);

        return back()->with('success', "Thank you! Your inquiry ({$ref}) has been sent to {$tenant->name}.");
    }
}
