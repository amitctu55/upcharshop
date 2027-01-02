<?php

namespace App\Http\Middleware;

use App\Models\Hospital;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveHospital
{
    public function handle(Request $request, Closure $next): Response
    {
        $pathSlug = $request->route('slug');
        if (is_string($pathSlug) && $pathSlug !== '') {
            $hospital = Hospital::where(fn ($q) => $q->where('slug', $pathSlug)->orWhere('drive_slug', $pathSlug))->first();
        } else {
            $host = $request->getHost();
            $subdomain = $this->subdomain($host);

            $hospital = Hospital::where('custom_domain', $host)
                ->when($subdomain !== '', fn ($query) => $query->orWhere('slug', $subdomain))
                ->first();
        }

        if (! $hospital) {
            abort(404, 'Hospital tenant not found.');
        }

        if ($hospital->status !== 'active') {
            return response()->view('site.maintenance', ['hospital' => $hospital], 503);
        }

        $isDriveRoute = str_starts_with(ltrim($request->path(), '/'), 'drives/hospital/');
        $hospitalBase = (is_string($pathSlug) && $pathSlug !== '')
            ? url(($isDriveRoute ? '/drives/hospital/' : '/') . $hospital->slug)
            : url('/');
        if (is_string($pathSlug) && $pathSlug !== '') {
            $request->route()?->forgetParameter('slug');
        }
        app()->instance('current.hospital', $hospital);
        view()->share('hospital', $hospital);
        view()->share('hospitalBase', $hospitalBase);

        return $next($request);
    }

    public function subdomain(string $host): string
    {
        // Support ?tenant=slug parameter for environments with DNS limitations
        if (request()->filled('tenant')) {
            $t = trim(request()->query('tenant'));
            if ($t !== '') {
                return $t;
            }
        }

        $parts = explode('.', $host);
        if (end($parts) === 'localhost') {
            $sub = count($parts) >= 2 ? $parts[0] : '';
            return $sub === 'www' ? '' : $sub;
        }
        $sub = count($parts) > 2 ? $parts[0] : $host;
        return $sub === 'www' ? '' : $sub;
    }
}
