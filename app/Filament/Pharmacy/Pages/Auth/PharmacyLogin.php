<?php

namespace App\Filament\Pharmacy\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class PharmacyLogin extends BaseLogin
{
    public function getHeading(): string | Htmlable
    {
        return 'Upchar.shop Pharmacy Portal';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'Demo Logins — Super: super@platform.com | Owner: owner@apollocare-rx.com | Purchase: purchase@apollocare-rx.com | Dispenser: dispenser@apollocare-rx.com (Password: password)';
    }
}
