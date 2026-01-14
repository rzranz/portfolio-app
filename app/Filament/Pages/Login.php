<?php

namespace App\Filament\Pages;

use Filament\Pages\Auth\Login as BaseLogin;
use Inertia\Inertia;
use Filament\Facades\Filament;

class Login extends BaseLogin
{
    // Remove the overridden $view property to use the base class's default view

    public function mount(): void
    {
        if (Filament::auth()->check()) {
            redirect()->intended(Filament::getUrl());
        }

        // Filament handles the view rendering; Inertia is triggered via the view property
        // No need to call Inertia::render here unless customizing further
    }

    // registerRoutes is inherited from BaseLogin and registers filament.admin.auth.login
    // Override only if you need custom routes
}