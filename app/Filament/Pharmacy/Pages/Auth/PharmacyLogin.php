<?php

namespace App\Filament\Pharmacy\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class PharmacyLogin extends BaseLogin
{
    protected static string $view = 'filament.pharmacy.pages.auth.login';

    public function getHeading(): string | Htmlable
    {
        return 'Sign in to Pharmacy Portal';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Manage inventory, purchases, QR labels & sales reports.';
    }
}
