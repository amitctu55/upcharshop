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
        view()->share('hospitalBase', url('/'));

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

Route::post('/platform/book-design', function (\Illuminate\Http\Request $request, \App\Services\DriveProvisioningService $driveService) {
    $rawSlug = $request->input('drive_slug', $request->input('subdomain'));
    if (is_string($rawSlug)) {
        $request->merge(['drive_slug' => strtolower(trim($rawSlug))]);
    }

    $data = $request->validate([
        'template_name' => 'required|string|max:100',
        'hospital_name' => 'required|string|max:150',
        'contact_name'  => 'required|string|max:120',
        'phone'         => 'required|string|max:30',
        'email'         => 'nullable|email|max:150',
        'city'          => 'nullable|string|max:100',
        'drive_slug'    => ['nullable', 'string', 'regex:/^[a-z0-9-]{3,40}$/'],
        'notes'         => 'nullable|string|max:1000',
    ], [
        'drive_slug.regex' => 'Drive slug must be 3-40 lowercase letters, numbers, or hyphens only (no dots or spaces).',
    ]);

    $requestedSlug = ! empty($data['drive_slug']) ? $data['drive_slug'] : null;
    if ($requestedSlug !== null && $driveService->slugExists('hospital', $requestedSlug)) {
        throw \Illuminate\Validation\ValidationException::withMessages([
            'drive_slug' => ["The drive slug '{$requestedSlug}' is already in use. Please choose another folder slug."],
        ]);
    }

    $driveSlug = $driveService->resolveUniqueSlug($requestedSlug, $data['hospital_name'], 'hospital');
    $ref = 'UPCHAR-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 6));

    $hospital = Hospital::create([
        'name'       => $data['hospital_name'],
        'slug'       => $driveSlug,
        'vertical'   => 'hospital',
        'drive_slug' => $driveSlug,
        'phone'      => $data['phone'],
        'email'      => $data['email'] ?? null,
        'city'       => $data['city'] ?? null,
        'status'     => 'active',
    ]);

    $driveInfo = $driveService->provisionHospital($hospital, [
        'theme_key' => \Illuminate\Support\Str::slug($data['template_name']),
    ]);
    $hospital->update(['drive_path' => $driveInfo['drive_path']]);

    \App\Models\ActivityLog::track('b2b.template_booked', $hospital, array_merge($data, [
        'reference'  => $ref,
        'drive_slug' => $driveSlug,
        'drive_path' => $driveInfo['drive_path'],
    ]));

    return response()->json([
        'success'         => true,
        'reference'       => $ref,
        'hospital_id'     => $hospital->id,
        'drive_slug'      => $driveSlug,
        'drive_path'      => $driveInfo['drive_path'],
        'public_url'      => $driveInfo['public_url'],
        'admin_login_url' => $driveInfo['admin_login_url'],
        'message'         => 'Success! Your isolated hospital drive has been provisioned and our onboarding team will reach out shortly.',
    ]);
})->name('platform.book-design');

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
Route::post('/pharmacy-admin/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
    ]);

    if (! \Illuminate\Support\Facades\Auth::attempt([
        'email'     => strtolower(trim($credentials['email'])),
        'password'  => $credentials['password'],
        'is_active' => true,
    ], $request->boolean('remember'))) {
        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'Invalid credentials or inactive account.']);
    }

    $request->session()->regenerate();

    return redirect()->intended(url('/pharmacy-admin'));
})->middleware('web')->name('pharmacy-admin.login.submit');
Route::view('/suite', 'suite.landing')->name('site.suite');
Route::view('/about', 'legal.about')->name('legal.about');
Route::view('/terms-and-conditions', 'legal.terms')->name('legal.terms');
Route::view('/cancellation-policy', 'legal.cancellation')->name('legal.cancellation');
Route::view('/refund-policy', 'legal.refund')->name('legal.refund');
Route::post('/pharmacy/book-design', [PharmacyPlatformController::class, 'bookDesign'])->name('pharmacy.book-design');
Route::get('/demo', [PharmacyDemoPortalController::class, 'index'])->name('pharmacy.demo');
Route::post('/demo/login/{demoAccount}', [PharmacyDemoPortalController::class, 'quickLogin'])->name('pharmacy.demo.login');
Route::post('/demo/reset', [PharmacyDemoPortalController::class, 'resetDemo'])->name('pharmacy.demo.reset');

Route::prefix('p/{tenant}')->middleware('pharmacy')->group(function () {
    Route::get('/', [PharmacyStorefrontController::class, 'home'])->name('pharmacy.legacy.home');
    Route::get('/medicine/{medicine}', [PharmacyStorefrontController::class, 'medicine'])->name('pharmacy.legacy.medicine');
    Route::get('/about', [PharmacyStorefrontController::class, 'about'])->name('pharmacy.legacy.about');
    Route::get('/gallery', [PharmacyStorefrontController::class, 'gallery'])->name('pharmacy.legacy.gallery');
    Route::get('/contact', [PharmacyStorefrontController::class, 'contact'])->name('pharmacy.legacy.contact');
    Route::post('/contact', [PharmacyStorefrontController::class, 'storeContact'])->name('pharmacy.legacy.contact.store');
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

    Route::get('/pharmacy-admin/website-qr-flyer', function (Request $request) {
        $user = $request->user();
        abort_unless($user && ($user->isSuperAdmin() || $user->can('qr.export') || $user->can('cms.edit')), 403);

        $tenant = $user->tenant_id
            ? Tenant::with('themeConfig')->findOrFail($user->tenant_id)
            : Tenant::with('themeConfig')->firstOrFail();

        $qrSvg = $tenant->website_qr_svg ?: app(\App\Services\Pharmacy\QrCodeService::class)->generateForTenant($tenant);
        $qrUrl = url('/' . ($tenant->qr_slug ?: $tenant->slug) . '?src=qr');

        return view('pharmacy.admin.website-qr-flyer', compact('tenant', 'qrSvg', 'qrUrl'));
    })->name('pharmacy.website-qr-flyer');
});

/*
|--------------------------------------------------------------------------
| Isolated Drive Routing: /drives/{vertical}/{slug}/...
|--------------------------------------------------------------------------
*/
Route::prefix('drives/pharmacy/{tenant}')->where(['tenant' => '[a-z0-9\-]+'])->group(function () {
    Route::middleware('pharmacy')->group(function () {
        Route::get('/', [PharmacyStorefrontController::class, 'home'])->name('drives.pharmacy.home');
        Route::get('/medicine/{medicine}', [PharmacyStorefrontController::class, 'medicine'])->name('drives.pharmacy.medicine');
        Route::get('/about', [PharmacyStorefrontController::class, 'about'])->name('drives.pharmacy.about');
        Route::get('/gallery', [PharmacyStorefrontController::class, 'gallery'])->name('drives.pharmacy.gallery');
        Route::get('/contact', [PharmacyStorefrontController::class, 'contact'])->name('drives.pharmacy.contact');
        Route::post('/contact', [PharmacyStorefrontController::class, 'storeContact'])->name('drives.pharmacy.contact.store');
    });

    Route::get('/admin/login', function (Request $request, string $tenant) {
        $resolved = Tenant::where(fn ($q) => $q->where('slug', $tenant)->orWhere('drive_slug', $tenant))->firstOrFail();
        session(['active_drive_vertical' => 'pharmacy', 'active_drive_tenant_id' => $resolved->id]);

        return redirect()->to(url('/pharmacy-admin/login') . '?drive=' . urlencode($resolved->slug));
    })->name('drives.pharmacy.admin.login');

    Route::get('/admin', function (Request $request, string $tenant) {
        $resolved = Tenant::where(fn ($q) => $q->where('slug', $tenant)->orWhere('drive_slug', $tenant))->firstOrFail();
        $user = $request->user();

        if (! $user) {
            return redirect()->route('drives.pharmacy.admin.login', ['tenant' => $resolved->slug]);
        }

        abort_unless($user->isSuperAdmin() || (int) $user->tenant_id === (int) $resolved->id, 403, 'Cross-drive access denied.');

        return redirect()->to(url('/pharmacy-admin'));
    })->name('drives.pharmacy.admin');
});

Route::prefix('drives/hospital/{slug}')->where(['slug' => '[a-z0-9\-]+'])->group(function () {
    Route::middleware('hospital')->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('drives.hospital.home');
        Route::get('/departments', [DepartmentController::class, 'index']);
        Route::get('/departments/{deptSlug}', [DepartmentController::class, 'show']);
        Route::get('/doctors', [DoctorController::class, 'index']);
        Route::get('/doctors/{doctorSlug}', [DoctorController::class, 'show']);
        Route::get('/gallery', [GalleryController::class, 'index']);
        Route::get('/news', [PostController::class, 'index']);
        Route::get('/news/{postSlug}', [PostController::class, 'show']);
        Route::get('/contact', [ContactController::class, 'create']);
        Route::post('/contact', [ContactController::class, 'store']);
        Route::get('/page/{pageSlug}', [PageController::class, 'show']);
        Route::get('/appointment', [AppointmentController::class, 'create']);
        Route::get('/appointment/slots/{doctor}/{date}', [AppointmentController::class, 'slots']);
        Route::post('/appointment', [AppointmentController::class, 'store']);
        Route::get('/appointment/success/{reference}', [AppointmentController::class, 'success']);
    });

    Route::get('/admin/login', function (Request $request, string $slug) {
        $resolved = Hospital::where(fn ($q) => $q->where('slug', $slug)->orWhere('drive_slug', $slug))->firstOrFail();
        session(['active_drive_vertical' => 'hospital', 'active_drive_hospital_id' => $resolved->id]);

        return redirect()->to(url('/admin/login') . '?drive=' . urlencode($resolved->slug));
    })->name('drives.hospital.admin.login');

    Route::get('/admin', function (Request $request, string $slug) {
        $resolved = Hospital::where(fn ($q) => $q->where('slug', $slug)->orWhere('drive_slug', $slug))->firstOrFail();
        $user = $request->user();

        if (! $user) {
            return redirect()->route('drives.hospital.admin.login', ['slug' => $resolved->slug]);
        }

        abort_unless($user->isSuperAdmin() || (int) $user->hospital_id === (int) $resolved->id, 403, 'Cross-drive access denied.');

        return redirect()->to(url('/admin'));
    })->name('drives.hospital.admin');
});

/*
|--------------------------------------------------------------------------
| Path-Based Multi-Tenant Portals: /{slug} (Hospitals & Pharmacies)
|--------------------------------------------------------------------------
| Central routes above (/admin, /pharmacy, /pharmacy-admin, /demo, /login, /p)
| are matched first and excluded by the negative lookahead below.
*/
$reservedPattern = '(?!admin|pharmacy|pharmacy-admin|demo|platform|login|p|drives|suite|about|terms-and-conditions|cancellation-policy|refund-policy|up|livewire|filament|storage|departments|doctors|gallery|news|contact|page|appointment)[a-z0-9\-]+';

Route::get('/{tenant}', function (Request $request, string $tenant) {
    $hospital = Hospital::where('slug', $tenant)->first();
    if ($hospital) {
        if ($hospital->status !== 'active') {
            return response()->view('site.maintenance', ['hospital' => $hospital], 503);
        }
        app()->instance('current.hospital', $hospital);
        view()->share('hospital', $hospital);
        view()->share('hospitalBase', url('/' . $hospital->slug));

        return app(HomeController::class)->index();
    }

    $pharmacy = Tenant::with('themeConfig')->where('slug', $tenant)->first();
    if ($pharmacy) {
        if ($pharmacy->status !== 'active') {
            return response()->view('pharmacy.storefront.maintenance', ['tenant' => $pharmacy], 503);
        }
        app()->instance('current.tenant', $pharmacy);
        view()->share('tenant', $pharmacy);
        view()->share('theme', \App\Http\Middleware\ResolvePharmacyTenant::effectiveTheme($pharmacy, $request));

        return app(PharmacyStorefrontController::class)->home($request, $pharmacy);
    }

    abort(404);
})->where('tenant', $reservedPattern)->name('pharmacy.home');

Route::prefix('{slug}')->where(['slug' => $reservedPattern])->middleware('hospital')->group(function () {
    Route::get('/departments', [DepartmentController::class, 'index']);
    Route::get('/departments/{deptSlug}', [DepartmentController::class, 'show']);
    Route::get('/doctors', [DoctorController::class, 'index']);
    Route::get('/doctors/{doctorSlug}', [DoctorController::class, 'show']);
    Route::get('/news', [PostController::class, 'index']);
    Route::get('/news/{postSlug}', [PostController::class, 'show']);
    Route::get('/page/{pageSlug}', [PageController::class, 'show']);
    Route::get('/appointment', [AppointmentController::class, 'create']);
    Route::get('/appointment/slots/{doctor}/{date}', [AppointmentController::class, 'slots']);
    Route::post('/appointment', [AppointmentController::class, 'store']);
    Route::get('/appointment/success/{reference}', [AppointmentController::class, 'success']);
});

Route::prefix('{tenant}')->where(['tenant' => $reservedPattern])->group(function () {
    Route::get('/medicine/{medicine}', [PharmacyStorefrontController::class, 'medicine'])->middleware('pharmacy')->name('pharmacy.medicine');
    Route::get('/about', [PharmacyStorefrontController::class, 'about'])->middleware('pharmacy')->name('pharmacy.about');

    Route::get('/gallery', function (Request $request, string $tenant) {
        if ($hospital = Hospital::where('slug', $tenant)->first()) {
            app()->instance('current.hospital', $hospital);
            view()->share('hospital', $hospital);
            view()->share('hospitalBase', url('/' . $hospital->slug));
            return app(GalleryController::class)->index();
        }
        $pharmacy = Tenant::with('themeConfig')->where('slug', $tenant)->firstOrFail();
        app()->instance('current.tenant', $pharmacy);
        view()->share('tenant', $pharmacy);
        view()->share('theme', \App\Http\Middleware\ResolvePharmacyTenant::effectiveTheme($pharmacy, $request));
        return app(PharmacyStorefrontController::class)->gallery($request, $pharmacy);
    })->name('pharmacy.gallery');

    Route::get('/contact', function (Request $request, string $tenant) {
        if ($hospital = Hospital::where('slug', $tenant)->first()) {
            app()->instance('current.hospital', $hospital);
            view()->share('hospital', $hospital);
            view()->share('hospitalBase', url('/' . $hospital->slug));
            return app(ContactController::class)->create();
        }
        $pharmacy = Tenant::with('themeConfig')->where('slug', $tenant)->firstOrFail();
        app()->instance('current.tenant', $pharmacy);
        view()->share('tenant', $pharmacy);
        view()->share('theme', \App\Http\Middleware\ResolvePharmacyTenant::effectiveTheme($pharmacy, $request));
        return app(PharmacyStorefrontController::class)->contact($request, $pharmacy);
    })->name('pharmacy.contact');

    Route::post('/contact', function (Request $request, string $tenant) {
        if ($hospital = Hospital::where('slug', $tenant)->first()) {
            app()->instance('current.hospital', $hospital);
            view()->share('hospital', $hospital);
            view()->share('hospitalBase', url('/' . $hospital->slug));
            return app(ContactController::class)->store($request);
        }
        $pharmacy = Tenant::with('themeConfig')->where('slug', $tenant)->firstOrFail();
        app()->instance('current.tenant', $pharmacy);
        view()->share('tenant', $pharmacy);
        view()->share('theme', \App\Http\Middleware\ResolvePharmacyTenant::effectiveTheme($pharmacy, $request));
        return app(PharmacyStorefrontController::class)->storeContact($request, $pharmacy);
    })->name('pharmacy.contact.store');
});
