<?php

namespace App\Services;

use App\Models\Hospital;
use App\Models\Tenant;
use App\Models\TenantThemeConfig;
use App\Services\Pharmacy\QrCodeService;
use Illuminate\Support\Str;

class DriveProvisioningService
{
    public const SLUG_REGEX = '/^[a-z0-9-]{3,40}$/';

    /**
     * Normalize or generate a valid drive slug (^[a-z0-9-]{3,40}$).
     */
    public function resolveUniqueSlug(?string $requestedSlug, string $fallbackName, string $vertical): string
    {
        $base = $requestedSlug !== null && trim($requestedSlug) !== ''
            ? strtolower(trim($requestedSlug))
            : Str::slug($fallbackName, '-');

        $base = preg_replace('/[^a-z0-9-]/', '-', $base) ?? '';
        $base = trim(preg_replace('/-+/', '-', $base) ?? '', '-');

        if (strlen($base) < 3) {
            $base = str_pad($base ?: 'store', 3, '0');
        }
        $base = substr($base, 0, 40);

        $candidate = $base;
        $counter = 2;

        while ($this->slugExists($vertical, $candidate)) {
            $suffix = '-' . $counter;
            $candidate = substr($base, 0, 40 - strlen($suffix)) . $suffix;
            $counter++;
        }

        return $candidate;
    }

    public function slugExists(string $vertical, string $slug): bool
    {
        if ($vertical === 'hospital') {
            return Hospital::where(function ($q) use ($slug, $vertical) {
                $q->where('slug', $slug)
                    ->orWhere(fn ($sub) => $sub->where('vertical', $vertical)->where('drive_slug', $slug));
            })->exists();
        }

        return Tenant::where(function ($q) use ($slug, $vertical) {
            $q->where('slug', $slug)
                ->orWhere(fn ($sub) => $sub->where('vertical', $vertical)->where('drive_slug', $slug));
        })->exists();
    }

    /**
     * Provision isolated drive folders and config.json for a pharmacy tenant.
     *
     * @return array{drive_path: string, absolute_path: string, public_url: string, admin_login_url: string}
     */
    public function provisionPharmacy(Tenant $tenant, ?TenantThemeConfig $theme = null): array
    {
        $slug = $tenant->drive_slug ?: $tenant->slug;
        $relativePath = "storage/drives/pharmacy/{$slug}";
        $baseDir = storage_path("drives/pharmacy/{$slug}");

        $this->createDriveTree($baseDir);

        $config = [
            'vertical'        => 'pharmacy',
            'tenant_id'       => $tenant->id,
            'name'            => $tenant->name,
            'slug'            => $tenant->slug,
            'drive_slug'      => $slug,
            'theme_key'       => $theme?->theme_key ?? 'retail-chemist-pro',
            'primary_color'   => $theme?->primary_color ?? '#0d9488',
            'secondary_color' => $theme?->secondary_color ?? '#0f172a',
            'bg_color'        => $theme?->bg_color ?? '#f8fafc',
            'surface_color'   => $theme?->surface_color ?? '#ffffff',
            'license_no'      => $tenant->drug_license_no,
            'whatsapp'        => $tenant->whatsapp ?: $tenant->phone,
            'sms'             => $tenant->sms_number ?: $tenant->phone,
            'provisioned_at'  => now()->toIso8601String(),
        ];

        $this->writeSecureJson("{$baseDir}/config.json", $config);

        try {
            $qrSvg = app(QrCodeService::class)->generateForTenant($tenant);
            file_put_contents("{$baseDir}/qr/website-qr.svg", $qrSvg);
            @chmod("{$baseDir}/qr/website-qr.svg", 0640);
        } catch (\Throwable) {
            // Non-fatal if QR generation fails in minimal test environments
        }

        return [
            'drive_path'      => $relativePath,
            'absolute_path'   => $baseDir,
            'public_url'      => url("/drives/pharmacy/{$slug}"),
            'admin_login_url' => url("/drives/pharmacy/{$slug}/admin/login"),
        ];
    }

    /**
     * Provision isolated drive folders and config.json for a hospital tenant.
     *
     * @return array{drive_path: string, absolute_path: string, public_url: string, admin_login_url: string}
     */
    public function provisionHospital(Hospital $hospital, array $extra = []): array
    {
        $slug = $hospital->drive_slug ?: $hospital->slug;
        $relativePath = "storage/drives/hospital/{$slug}";
        $baseDir = storage_path("drives/hospital/{$slug}");

        $this->createDriveTree($baseDir);

        $config = [
            'vertical'       => 'hospital',
            'hospital_id'    => $hospital->id,
            'name'           => $hospital->name,
            'slug'           => $hospital->slug,
            'drive_slug'     => $slug,
            'theme_key'      => $extra['theme_key'] ?? 'multispecialty-pro',
            'primary_color'  => $extra['primary_color'] ?? '#0d9488',
            'bg_color'       => $extra['bg_color'] ?? '#f8fafc',
            'phone'          => $hospital->phone,
            'email'          => $hospital->email,
            'city'           => $hospital->city,
            'provisioned_at' => now()->toIso8601String(),
        ];

        $this->writeSecureJson("{$baseDir}/config.json", $config);

        return [
            'drive_path'      => $relativePath,
            'absolute_path'   => $baseDir,
            'public_url'      => url("/drives/hospital/{$slug}"),
            'admin_login_url' => url("/drives/hospital/{$slug}/admin/login"),
        ];
    }

    private function createDriveTree(string $baseDir): void
    {
        $folders = [
            $baseDir,
            "{$baseDir}/uploads",
            "{$baseDir}/qr",
            "{$baseDir}/imports",
            "{$baseDir}/exports",
        ];

        foreach ($folders as $dir) {
            if (! is_dir($dir)) {
                mkdir($dir, 0750, true);
            }
            @chmod($dir, 0750);
        }

        // Harden uploads/ against direct PHP execution on Apache/LiteSpeed
        $htaccess = <<<HTACCESS
Options -ExecCGI -Indexes
<IfModule mod_php.c>
    php_flag engine off
</IfModule>
<FilesMatch "\\.(php|phtml|phar|php[0-9]+|pl|py|jsp|asp|sh|cgi)$">
    <IfModule mod_authz_core.c>
        Require all denied
    </IfModule>
    <IfModule !mod_authz_core.c>
        Order allow,deny
        Deny from all
    </IfModule>
</FilesMatch>
HTACCESS;

        $htaccessPath = "{$baseDir}/uploads/.htaccess";
        if (! file_exists($htaccessPath)) {
            file_put_contents($htaccessPath, $htaccess);
            @chmod($htaccessPath, 0640);
        }
    }

    private function writeSecureJson(string $path, array $payload): void
    {
        file_put_contents($path, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        @chmod($path, 0640);
    }
}
