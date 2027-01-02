<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Medicine;
use App\Models\PharmacyInquiry;
use App\Models\Tenant;
use App\Models\TenantThemeConfig;
use App\Services\DriveProvisioningService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

    public function bookDesign(Request $request, DriveProvisioningService $driveService): JsonResponse
    {
        $rawSlug = $request->input('drive_slug', $request->input('subdomain'));
        if (is_string($rawSlug)) {
            $request->merge(['drive_slug' => strtolower(trim($rawSlug))]);
        }

        $data = $request->validate([
            'theme_key'     => 'nullable|string|max:60',
            'template_name' => 'nullable|string|max:100',
            'pharmacy_name' => 'required|string|max:150',
            'owner_name'    => 'required_without:contact_name|nullable|string|max:120',
            'contact_name'  => 'required_without:owner_name|nullable|string|max:120',
            'phone'         => 'required|string|max:30',
            'email'         => 'nullable|email|max:150',
            'city'          => 'nullable|string|max:100',
            'drive_slug'    => ['nullable', 'string', 'regex:/^[a-z0-9-]{3,40}$/'],
            'primary_color' => 'nullable|string|max:20',
            'bg_color'      => 'nullable|string|max:20',
            'notes'         => 'nullable|string|max:1000',
        ], [
            'drive_slug.regex' => 'Drive slug must be 3-40 lowercase letters, numbers, or hyphens only (no dots or spaces).',
        ]);

        $ownerName = trim((string) ($data['owner_name'] ?? $data['contact_name'] ?? ''));
        $themeKey = (string) ($data['theme_key'] ?? '');
        if ($themeKey === '' || ! isset(TenantThemeConfig::THEMES[$themeKey])) {
            $themeKey = 'retail-chemist-pro';
        }
        $preset = TenantThemeConfig::THEMES[$themeKey];
        $templateLabel = $data['template_name'] ?? $preset['name'];

        $requestedSlug = ! empty($data['drive_slug']) ? $data['drive_slug'] : null;
        if ($requestedSlug !== null && $driveService->slugExists('pharmacy', $requestedSlug)) {
            throw ValidationException::withMessages([
                'drive_slug' => ["The drive slug '{$requestedSlug}' is already in use. Please choose another folder slug."],
            ]);
        }

        $driveSlug = $driveService->resolveUniqueSlug($requestedSlug, $data['pharmacy_name'], 'pharmacy');
        $ref = 'UPCHAR-RX-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 6));

        [$tenant, $driveInfo, $lead] = DB::transaction(function () use ($data, $ownerName, $themeKey, $preset, $templateLabel, $driveSlug, $ref, $driveService) {
            $tenant = Tenant::create([
                'name'          => $data['pharmacy_name'],
                'slug'          => $driveSlug,
                'vertical'      => 'pharmacy',
                'drive_slug'    => $driveSlug,
                'qr_slug'       => $driveSlug,
                'phone'         => $data['phone'],
                'whatsapp'      => $data['phone'],
                'sms_number'    => $data['phone'],
                'email'         => $data['email'] ?? null,
                'city'          => $data['city'] ?? null,
                'status'        => 'active',
                'is_demo'       => false,
            ]);

            $themeConfig = TenantThemeConfig::create([
                'tenant_id'       => $tenant->id,
                'theme_key'       => $themeKey,
                'primary_color'   => $data['primary_color'] ?? $preset['primary_color'],
                'secondary_color' => $preset['secondary_color'],
                'bg_color'        => $data['bg_color'] ?? $preset['bg_color'],
                'surface_color'   => $preset['surface_color'],
                'font_family'     => $preset['font_family'],
                'header_style'    => $preset['header_style'],
            ]);

            $driveInfo = $driveService->provisionPharmacy($tenant, $themeConfig);
            $tenant->update(['drive_path' => $driveInfo['drive_path']]);

            $lead = PharmacyInquiry::create([
                'tenant_id'    => $tenant->id,
                'type'         => 'onboarding_lead',
                'reference_no' => $ref,
                'name'         => $ownerName,
                'phone'        => $data['phone'],
                'email'        => $data['email'] ?? null,
                'city'         => $data['city'] ?? null,
                'subject'      => "Launch Request: {$data['pharmacy_name']} ({$templateLabel})",
                'message'      => ($data['notes'] ?? null) ?: 'Requested 24-hour pharmacy storefront launch via Upchar.shop.',
                'meta'         => array_merge($data, [
                    'drive_slug' => $driveSlug,
                    'drive_path' => $driveInfo['drive_path'],
                    'public_url' => $driveInfo['public_url'],
                ]),
                'status'       => 'new',
            ]);

            return [$tenant, $driveInfo, $lead];
        });

        AuditLog::record('pharmacy.onboarding_lead', $tenant->id, $lead, [
            'reference'  => $ref,
            'drive_slug' => $driveSlug,
            'drive_path' => $driveInfo['drive_path'],
        ]);

        return response()->json([
            'success'         => true,
            'reference'       => $ref,
            'tenant_id'       => $tenant->id,
            'drive_slug'      => $driveSlug,
            'drive_path'      => $driveInfo['drive_path'],
            'public_url'      => $driveInfo['public_url'],
            'admin_login_url' => $driveInfo['admin_login_url'],
            'message'         => 'Slot reserved & isolated tenant drive provisioned! Your pharmacy directory is ready.',
        ]);
    }
}
