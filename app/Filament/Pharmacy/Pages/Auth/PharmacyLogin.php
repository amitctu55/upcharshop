<?php

namespace App\Filament\Pharmacy\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class PharmacyLogin extends BaseLogin
{
    protected static string $view = 'filament.pharmacy.pages.auth.login';

    public function getHeading(): string | Htmlable
    {
        return 'Upchar.shop Pharmacy Portal';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Sign in to manage inventory, purchases, QR labels, and sales reports.';
    }
}
