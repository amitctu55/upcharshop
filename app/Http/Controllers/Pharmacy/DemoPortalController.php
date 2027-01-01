<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DemoAccount;
use App\Models\Medicine;
use App\Models\Purchase;
use App\Models\Tenant;
use Database\Seeders\PharmacySeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoPortalController extends Controller
{
    public function index()
    {
        $demoAccounts = DemoAccount::with(['tenant', 'user.roles'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $demoTenant = Tenant::with('themeConfig')
            ->where('slug', 'apollocare-rx')
            ->first();

        return view('pharmacy.demo.index', compact('demoAccounts', 'demoTenant'));
    }

    public function quickLogin(Request $request, DemoAccount $demoAccount): RedirectResponse
    {
        abort_unless($demoAccount->is_active && $demoAccount->user, 404);

        Auth::login($demoAccount->user);
        $request->session()->regenerate();

        AuditLog::record('demo.quick_login', $demoAccount->tenant_id, $demoAccount->user, [
            'role_key' => $demoAccount->role_key,
            'label'    => $demoAccount->label,
        ]);

        return redirect()->to($demoAccount->portal_url ?: '/pharmacy-admin');
    }

    public function resetDemo(): RedirectResponse
    {
        $demoTenant = Tenant::where('slug', 'apollocare-rx')->first();
        if ($demoTenant) {
            Purchase::where('tenant_id', $demoTenant->id)->delete();
            Medicine::where('tenant_id', $demoTenant->id)->delete();
        }

        app(PharmacySeeder::class)->run();

        AuditLog::record('demo.reset', $demoTenant?->id, $demoTenant);

        return back()->with('success', 'Demo pharmacy data has been reset to its clean initial state.');
    }
}
