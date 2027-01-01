<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Medicine;
use App\Models\PharmacyInquiry;
use App\Models\Tenant;
use App\Models\TenantThemeConfig;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlatformController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('themeConfig')
            ->where('status', 'active')
            ->orderByDesc('is_demo')
            ->orderBy('name')
            ->get();

        $themes = TenantThemeConfig::THEMES;

        $metrics = [
            'active_pharmacies'  => max(120, Tenant::where('status', 'active')->count() * 60),
            'medicines_indexed'  => max(48500, Medicine::count() * 2400),
            'uptime'             => '99.98%',
            'turnaround'         => '48 Hours',
        ];

        return view('pharmacy.platform.landing', compact('tenants', 'themes', 'metrics'));
    }

    public function bookDesign(Request $request): JsonResponse
    {
        $data = $request->validate([
            'template_name' => 'required|string|max:100',
            'pharmacy_name' => 'required|string|max:150',
            'contact_name'  => 'required|string|max:120',
            'phone'         => 'required|string|max:30',
            'email'         => 'nullable|email|max:150',
            'city'          => 'nullable|string|max:100',
            'subdomain'     => 'nullable|string|max:80',
            'primary_color' => 'nullable|string|max:20',
            'bg_color'      => 'nullable|string|max:20',
            'notes'         => 'nullable|string|max:1000',
        ]);

        $ref = 'UPCHAR-RX-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 6));

        $lead = PharmacyInquiry::create([
            'tenant_id'    => null,
            'type'         => 'onboarding_lead',
            'reference_no' => $ref,
            'name'         => $data['contact_name'],
            'phone'        => $data['phone'],
            'email'        => $data['email'] ?? null,
            'city'         => $data['city'] ?? null,
            'subject'      => "Launch Request: {$data['pharmacy_name']} ({$data['template_name']})",
            'message'      => ($data['notes'] ?? null) ?: 'Requested 48-hour pharmacy storefront launch via Upchar.shop.',
            'meta'         => $data,
            'status'       => 'new',
        ]);

        AuditLog::record('pharmacy.onboarding_lead', null, $lead, $data);

        return response()->json([
            'success'   => true,
            'reference' => $ref,
            'message'   => 'Slot reserved! Our Upchar.shop onboarding team will contact you within 2 hours to configure your domain, theme, and stock import.',
        ]);
    }
}
