<?php

use App\Http\Controllers\Pharmacy\DemoPortalController as PharmacyDemoPortalController;
use App\Http\Controllers\Pharmacy\PlatformController as PharmacyPlatformController;
use App\Http\Controllers\Pharmacy\StorefrontController as PharmacyStorefrontController;
use App\Http\Controllers\Site\AppointmentController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\DepartmentController;
use App\Http\Controllers\Site\DoctorController;
use App\Http\Controllers\Site\GalleryController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\PostController;
use App\Models\Hospital;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/login', function (Request $request) {
    return redirect()->to(filament()->getPanel('admin')->getLoginUrl());
})->name('login');

Route::get('/', function (Request $request) {
    $host = $request->getHost();
    $subdomain = (new \App\Http\Middleware\ResolveHospital)->subdomain($host);

    $hospital = Hospital::where('custom_domain', $host)
        ->when($subdomain !== '' && $subdomain !== $host, fn ($q) => $q->orWhere('slug', $subdomain))
        ->first();

    if ($hospital) {
        if ($hospital->status !== 'active') {
            return response()->view('site.maintenance', ['hospital' => $hospital], 503);
        }
        app()->instance('current.hospital', $hospital);
        view()->share('hospital', $hospital);

        return app(HomeController::class)->index();
    }

    $pharmacyTenant = Tenant::with('themeConfig')
        ->where('custom_domain', $host)
        ->when($subdomain !== '' && $subdomain !== $host, fn ($q) => $q->orWhere('slug', $subdomain))
        ->first();

    if ($pharmacyTenant) {
        if ($pharmacyTenant->status !== 'active') {
            return response()->view('pharmacy.storefront.maintenance', ['tenant' => $pharmacyTenant], 503);
        }
        app()->instance('current.tenant', $pharmacyTenant);
        view()->share('tenant', $pharmacyTenant);

        return app(PharmacyStorefrontController::class)->home($request, $pharmacyTenant);
    }

    $hospitals = Hospital::where('status', 'active')
        ->orderBy('name')
        ->get();

    $pharmacyTenants = Tenant::with('themeConfig')
        ->where('status', 'active')
        ->orderByDesc('is_demo')
        ->orderBy('name')
        ->get();

    return view('platform.landing', compact('hospitals', 'pharmacyTenants'));
})->name('site.home');

Route::post('/platform/book-design', function (\Illuminate\Http\Request $request) {
    $data = $request->validate([
        'template_name' => 'required|string',
        'hospital_name' => 'required|string',
        'contact_name'  => 'required|string',
        'phone'         => 'required|string',
        'email'         => 'nullable|email',
        'city'          => 'nullable|string',
        'subdomain'     => 'nullable|string',
        'notes'         => 'nullable|string',
    ]);

    \App\Models\ActivityLog::track('b2b.template_booked', null, $data);
    $ref = 'UPCHAR-' . strtoupper(substr(md5(uniqid()), 0, 6));

    return response()->json([
        'success'   => true,
        'reference' => $ref,
        'message'   => 'Success! Our onboarding team will reach out shortly to customize and launch your portal.',
    ]);
});

Route::middleware('hospital')->group(function () {
    Route::get('/departments', [DepartmentController::class, 'index']);
    Route::get('/departments/{slug}', [DepartmentController::class, 'show']);
    Route::get('/doctors', [DoctorController::class, 'index']);
    Route::get('/doctors/{slug}', [DoctorController::class, 'show']);
    Route::get('/gallery', [GalleryController::class, 'index']);
    Route::get('/news', [PostController::class, 'index']);
    Route::get('/news/{slug}', [PostController::class, 'show']);
    Route::get('/contact', [ContactController::class, 'create']);
    Route::post('/contact', [ContactController::class, 'store']);
    Route::get('/page/{slug}', [PageController::class, 'show']);

    Route::get('/appointment', [AppointmentController::class, 'create'])->name('site.book');
    Route::get('/appointment/slots/{doctor}/{date}', [AppointmentController::class, 'slots']);
    Route::post('/appointment', [AppointmentController::class, 'store'])->name('site.book.store');
    Route::get('/appointment/success/{reference}', [AppointmentController::class, 'success'])->name('site.book.success');
});

/*
|--------------------------------------------------------------------------
| Upchar.shop — Multi-Tenant Pharmacy SaaS & Client Demo Platform
|--------------------------------------------------------------------------
*/
Route::get('/pharmacy', [PharmacyPlatformController::class, 'index'])->name('pharmacy.platform');
Route::post('/pharmacy/book-design', [PharmacyPlatformController::class, 'bookDesign'])->name('pharmacy.book-design');
Route::get('/demo', [PharmacyDemoPortalController::class, 'index'])->name('pharmacy.demo');
Route::post('/demo/login/{demoAccount}', [PharmacyDemoPortalController::class, 'quickLogin'])->name('pharmacy.demo.login');
Route::post('/demo/reset', [PharmacyDemoPortalController::class, 'resetDemo'])->name('pharmacy.demo.reset');

Route::prefix('p/{tenant}')->middleware('pharmacy')->group(function () {
    Route::get('/', [PharmacyStorefrontController::class, 'home'])->name('pharmacy.home');
    Route::get('/medicine/{medicine}', [PharmacyStorefrontController::class, 'medicine'])->name('pharmacy.medicine');
    Route::get('/about', [PharmacyStorefrontController::class, 'about'])->name('pharmacy.about');
    Route::get('/gallery', [PharmacyStorefrontController::class, 'gallery'])->name('pharmacy.gallery');
    Route::get('/contact', [PharmacyStorefrontController::class, 'contact'])->name('pharmacy.contact');
    Route::post('/contact', [PharmacyStorefrontController::class, 'storeContact'])->name('pharmacy.contact.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/pharmacy-admin/qr-labels', function (Request $request) {
        $user = $request->user();
        abort_unless($user && ($user->isSuperAdmin() || $user->can('qr.export')), 403);

        $ids = array_filter(explode(',', (string) $request->query('ids', '')));
        $medicines = \App\Models\Medicine::with(['tenant', 'batches', 'latestQrCode'])
            ->when(!$user->isSuperAdmin() && $user->tenant_id, fn ($q) => $q->where('tenant_id', $user->tenant_id))
            ->when(!empty($ids), fn ($q) => $q->whereIn('id', $ids))
            ->orderBy('name')
            ->limit(60)
            ->get();

        $qrService = app(\App\Services\Pharmacy\QrCodeService::class);
        foreach ($medicines as $med) {
            if (!$med->latestQrCode) {
                $qrService->generateForMedicine($med);
                $med->load('latestQrCode');
            }
        }

        return view('pharmacy.admin.qr-labels', compact('medicines'));
    })->name('pharmacy.qr-labels');

    Route::get('/pharmacy-admin/qr-download/{medicine}', function (Request $request, \App\Models\Medicine $medicine) {
        $user = $request->user();
        abort_unless($user && ($user->isSuperAdmin() || ($user->can('qr.export') && $user->tenant_id === $medicine->tenant_id)), 403);

        $qr = $medicine->latestQrCode ?? app(\App\Services\Pharmacy\QrCodeService::class)->generateForMedicine($medicine);

        return response($qr->svg_markup, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="' . $medicine->slug . '-qr.svg"',
        ]);
    })->name('pharmacy.qr-download');
});
