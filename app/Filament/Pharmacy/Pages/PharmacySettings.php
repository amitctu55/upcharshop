<?php

namespace App\Filament\Pharmacy\Pages;

use App\Models\AuditLog;
use App\Models\CmsPage;
use App\Models\QrScanLog;
use App\Models\Tenant;
use App\Models\TenantThemeConfig;
use App\Services\Pharmacy\QrCodeService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class PharmacySettings extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-paint-brush';
    protected static ?string $navigationGroup = 'Website CMS';
    protected static ?string $navigationLabel = 'Theme & Website CMS';
    protected static string $view = 'filament.pharmacy.pages.pharmacy-settings';

    public ?array $data = [];
    public string $websiteQrSvg = '';
    public string $websiteQrUrl = '';
    public int $qrScanCount = 0;

    public static function canAccess(): bool
    {
        $u = auth()->user();
        return $u?->isSuperAdmin() || $u?->can('settings.edit') || $u?->can('cms.edit') ?? false;
    }

    public function mount(): void
    {
        $tenant = $this->resolveTenant();
        if (! $tenant) {
            return;
        }
        $cfg = $tenant->themeConfig;
        $about = CmsPage::where('tenant_id', $tenant->id)->where('slug', 'about')->first();

        if (! $tenant->website_qr_svg) {
            app(QrCodeService::class)->generateForTenant($tenant);
            $tenant->refresh();
        }
        $this->websiteQrSvg = (string) $tenant->website_qr_svg;
        $this->websiteQrUrl = url('/' . ($tenant->qr_slug ?: $tenant->slug) . '?src=qr');
        $this->qrScanCount = QrScanLog::where('tenant_id', $tenant->id)->count();

        $this->form->fill([
            'tenant_id'            => $tenant->id,
            'name'                 => $tenant->name,
            'tagline'              => $tenant->tagline,
            'drug_license_no'      => $tenant->drug_license_no,
            'pharmacist_in_charge' => $tenant->pharmacist_in_charge,
            'pharmacist_reg_no'    => $tenant->pharmacist_reg_no,
            'gstin'                => $tenant->gstin,
            'store_photo'          => $tenant->store_photo,
            'qr_slug'              => $tenant->qr_slug ?: $tenant->slug,
            'phone'                => $tenant->phone,
            'whatsapp'             => $tenant->whatsapp,
            'sms_number'           => $tenant->sms_number ?: $tenant->phone,
            'email'                => $tenant->email,
            'city'                 => $tenant->city,
            'address'              => $tenant->address,
            'seo_title'            => $tenant->seo['title'] ?? '',
            'seo_description'      => $tenant->seo['description'] ?? '',
            'theme_key'            => $cfg?->theme_key ?? 'retail-chemist-pro',
            'primary_color'        => $cfg?->primary_color ?? '#0d9488',
            'secondary_color'      => $cfg?->secondary_color ?? '#0f172a',
            'bg_color'             => $cfg?->bg_color ?? '#f8fafc',
            'surface_color'        => $cfg?->surface_color ?? '#ffffff',
            'font_family'          => $cfg?->font_family ?? 'Plus Jakarta Sans',
            'header_style'         => $cfg?->header_style ?? 'classic',
            'about_title'          => $about?->title ?? 'Licensed, Cold-Chain Certified Pharmacy',
            'about_body'           => $about?->body ?? '',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Settings')->tabs([
                Forms\Components\Tabs\Tab::make('Branding & License')->schema([
                    Forms\Components\TextInput::make('name')->required(),
                    Forms\Components\TextInput::make('tagline'),
                    Forms\Components\TextInput::make('drug_license_no')->label('Drug License No.'),
                    Forms\Components\TextInput::make('pharmacist_in_charge'),
                    Forms\Components\TextInput::make('pharmacist_reg_no'),
                    Forms\Components\TextInput::make('gstin'),
                ])->columns(2),
                Forms\Components\Tabs\Tab::make('Theme, Colors & Surface')->schema([
                    Forms\Components\Select::make('theme_key')
                        ->label('Active Theme')
                        ->options(collect(TenantThemeConfig::THEMES)->mapWithKeys(fn ($v, $k) => [$k => $v['name']]))
                        ->required(),
                    Forms\Components\ColorPicker::make('primary_color')->required(),
                    Forms\Components\ColorPicker::make('secondary_color')->required(),
                    Forms\Components\ColorPicker::make('bg_color')->label('Background Color')->required(),
                    Forms\Components\ColorPicker::make('surface_color')->label('Surface / Card Color')->required(),
                    Forms\Components\Select::make('font_family')->options([
                        'Plus Jakarta Sans' => 'Plus Jakarta Sans',
                        'Bricolage Grotesque' => 'Bricolage Grotesque',
                        'Inter' => 'Inter',
                        'Merriweather' => 'Merriweather',
                    ]),
                    Forms\Components\Select::make('header_style')->options([
                        'classic' => 'Classic Split',
                        'centered' => 'Centered Brand',
                        'compact' => 'Compact Utility',
                    ]),
                ])->columns(3),
                Forms\Components\Tabs\Tab::make('Contact & SEO')->schema([
                    Forms\Components\TextInput::make('phone'),
                    Forms\Components\TextInput::make('whatsapp')->label('WhatsApp Number (with country code, e.g. 917607777883)'),
                    Forms\Components\TextInput::make('sms_number')->label('SMS / Direct Inquiry Number'),
                    Forms\Components\TextInput::make('email')->email(),
                    Forms\Components\TextInput::make('city'),
                    Forms\Components\TextInput::make('store_photo')->label('Storefront / Banner Photo URL'),
                    Forms\Components\TextInput::make('qr_slug')->label('QR Landing Slug'),
                    Forms\Components\Textarea::make('address')->rows(2)->columnSpanFull(),
                    Forms\Components\TextInput::make('seo_title')->label('SEO Title'),
                    Forms\Components\Textarea::make('seo_description')->label('SEO Description')->rows(2),
                ])->columns(2),
                Forms\Components\Tabs\Tab::make('About Us CMS')->schema([
                    Forms\Components\TextInput::make('about_title')->label('About Us Heading'),
                    Forms\Components\Textarea::make('about_body')->label('About Us Content')->rows(6),
                ]),
            ])->columnSpanFull(),
        ])->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $tenant = $this->resolveTenant();
        if (! $tenant) {
            return;
        }

        $tenant->update([
            'name'                 => $state['name'],
            'tagline'              => $state['tagline'],
            'drug_license_no'      => $state['drug_license_no'],
            'pharmacist_in_charge' => $state['pharmacist_in_charge'],
            'pharmacist_reg_no'    => $state['pharmacist_reg_no'],
            'gstin'                => $state['gstin'],
            'store_photo'          => $state['store_photo'] ?? null,
            'qr_slug'              => $state['qr_slug'] ?: $tenant->slug,
            'phone'                => $state['phone'],
            'whatsapp'             => $state['whatsapp'],
            'sms_number'           => $state['sms_number'] ?? $state['phone'],
            'email'                => $state['email'],
            'city'                 => $state['city'],
            'address'              => $state['address'],
            'seo'                  => [
                'title'       => $state['seo_title'] ?? null,
                'description' => $state['seo_description'] ?? null,
            ],
        ]);

        TenantThemeConfig::updateOrCreate(
            ['tenant_id' => $tenant->id],
            [
                'theme_key'       => $state['theme_key'],
                'primary_color'   => $state['primary_color'],
                'secondary_color' => $state['secondary_color'],
                'bg_color'        => $state['bg_color'],
                'surface_color'   => $state['surface_color'],
                'font_family'     => $state['font_family'],
                'header_style'    => $state['header_style'],
            ]
        );

        $this->websiteQrSvg = app(QrCodeService::class)->generateForTenant($tenant);
        $this->websiteQrUrl = url('/' . ($tenant->qr_slug ?: $tenant->slug) . '?src=qr');

        CmsPage::updateOrCreate(
            ['tenant_id' => $tenant->id, 'slug' => 'about'],
            [
                'title'        => $state['about_title'] ?? 'About Us',
                'body'         => $state['about_body'] ?? '',
                'is_published' => true,
            ]
        );

        AuditLog::record('tenant.settings_updated', $tenant->id, $tenant);

        Notification::make()->title('Website CMS, Theme & QR Code saved!')->success()->send();
    }

    public function regenerateQr(): void
    {
        $u = auth()->user();
        abort_unless($u?->isSuperAdmin() || $u?->can('qr.export') || $u?->can('cms.edit'), 403);

        $tenant = $this->resolveTenant();
        if (! $tenant) {
            return;
        }
        $this->websiteQrSvg = app(QrCodeService::class)->generateForTenant($tenant);
        $this->websiteQrUrl = url('/' . ($tenant->qr_slug ?: $tenant->slug) . '?src=qr');
        Notification::make()->title('Pharmacy Website QR Code regenerated!')->success()->send();
    }

    private function resolveTenant(): ?Tenant
    {
        $u = auth()->user();
        if ($u?->tenant_id) {
            return Tenant::with('themeConfig')->find($u->tenant_id);
        }
        return Tenant::with('themeConfig')->first();
    }
}
