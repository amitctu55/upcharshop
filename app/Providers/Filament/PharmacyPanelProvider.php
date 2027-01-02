<?php

namespace App\Providers\Filament;

use App\Filament\Pharmacy\Pages\Auth\PharmacyLogin;
use App\Filament\Pharmacy\Pages\PharmacyDashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PharmacyPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('pharmacy')
            ->path('pharmacy-admin')
            ->login(PharmacyLogin::class)
            ->colors([
                'primary' => Color::Teal,
            ])
            ->brandName('Upchar.shop Pharmacy Portal')
            ->discoverResources(in: app_path('Filament/Pharmacy/Resources'), for: 'App\\Filament\\Pharmacy\\Resources')
            ->discoverPages(in: app_path('Filament/Pharmacy/Pages'), for: 'App\\Filament\\Pharmacy\\Pages')
            ->pages([
                PharmacyDashboard::class,
            ])
            ->renderHook(
                \Filament\View\PanelsRenderHook::HEAD_END,
                fn (): string => '<style>.fi-main,.fi-main-ctn,.fi-page{min-width:0!important;}</style>'
                    . (request()->getBaseUrl() !== ''
                        ? '<script>(function(){var b=' . json_encode(rtrim(request()->getBaseUrl(), '/')) . ';new MutationObserver(function(m,o){var s=document.querySelector("script[data-update-uri=\\"/livewire/update\\"]");if(s){s.setAttribute("data-update-uri",b+"/livewire/update");o.disconnect();}}).observe(document.documentElement,{childList:true,subtree:true});})();</script>'
                        : '')
            )
            ->renderHook(
                \Filament\View\PanelsRenderHook::TOPBAR_START,
                fn (): string => \Illuminate\Support\Facades\Blade::render("@include('filament.pharmacy.demo-badge')")
            )
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
