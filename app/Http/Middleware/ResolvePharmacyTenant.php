<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Models\TenantThemeConfig;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolvePharmacyTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $this->resolve($request);

        if (! $tenant) {
            abort(404, 'Pharmacy tenant not found.');
        }

        if ($tenant->status !== 'active') {
            return response()->view('pharmacy.storefront.maintenance', ['tenant' => $tenant], 503);
        }

        $theme = self::effectiveTheme($tenant, $request);

        app()->instance('current.tenant', $tenant);
        view()->share('tenant', $tenant);
        view()->share('theme', $theme);

        return $next($request);
    }

    public function resolve(Request $request): ?Tenant
    {
        $routeTenant = $request->route('tenant') ?? $request->route('slug');
        if ($routeTenant instanceof Tenant) {
            return $routeTenant->loadMissing('themeConfig');
        }
        if (is_string($routeTenant) && $routeTenant !== '') {
            return Tenant::with('themeConfig')
                ->where(fn ($q) => $q->where('slug', $routeTenant)->orWhere('drive_slug', $routeTenant))
                ->first();
        }

        if ($request->filled('pharmacy')) {
            return Tenant::with('themeConfig')->where('slug', trim((string) $request->query('pharmacy')))->first();
        }

        $host = $request->getHost();
        $subdomain = (new ResolveHospital())->subdomain($host);

        return Tenant::with('themeConfig')
            ->where('custom_domain', $host)
            ->when($subdomain !== '' && $subdomain !== $host, fn ($q) => $q->orWhere('slug', $subdomain))
            ->first();
    }

    /**
     * Returns merged theme config, allowing live-demo query overrides on demo tenants.
     */
    public static function effectiveTheme(Tenant $tenant, Request $request): array
    {
        $cfg = $tenant->themeConfig;
        $themeKey = $cfg?->theme_key ?? 'retail-chemist-pro';
        $preset = TenantThemeConfig::THEMES[$themeKey] ?? TenantThemeConfig::THEMES['retail-chemist-pro'];

        $theme = [
            'theme_key'       => $themeKey,
            'primary_color'   => $cfg?->primary_color ?: $preset['primary_color'],
            'secondary_color' => $cfg?->secondary_color ?: $preset['secondary_color'],
            'bg_color'        => $cfg?->bg_color ?: $preset['bg_color'],
            'surface_color'   => $cfg?->surface_color ?: $preset['surface_color'],
            'font_family'     => $cfg?->font_family ?: $preset['font_family'],
            'header_style'    => $cfg?->header_style ?: $preset['header_style'],
        ];

        // Allow live demo customization via query parameters
        if ($tenant->is_demo) {
            if ($request->filled('theme') && isset(TenantThemeConfig::THEMES[$request->query('theme')])) {
                $qKey = (string) $request->query('theme');
                $qPreset = TenantThemeConfig::THEMES[$qKey];
                $theme['theme_key'] = $qKey;
                $theme['primary_color'] = $qPreset['primary_color'];
                $theme['secondary_color'] = $qPreset['secondary_color'];
                $theme['bg_color'] = $qPreset['bg_color'];
                $theme['surface_color'] = $qPreset['surface_color'];
                $theme['font_family'] = $qPreset['font_family'];
                $theme['header_style'] = $qPreset['header_style'];
            }
            foreach (['primary_color' => 'primary', 'secondary_color' => 'secondary', 'bg_color' => 'bg', 'surface_color' => 'surface'] as $field => $param) {
                $val = (string) $request->query($param, '');
                if (preg_match('/^#[0-9a-fA-F]{6}$/', $val)) {
                    $theme[$field] = $val;
                }
            }
            if ($request->filled('font')) {
                $theme['font_family'] = strip_tags((string) $request->query('font'));
            }
            if ($request->filled('header_style') && in_array($request->query('header_style'), ['classic', 'centered', 'compact'], true)) {
                $theme['header_style'] = (string) $request->query('header_style');
            }
        }

        return $theme;
    }
}
