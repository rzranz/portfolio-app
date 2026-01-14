<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Filament\Facades\Filament;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'filament' => [
                'hasPasswordReset' => Filament::hasPasswordReset(),
                'getRequestPasswordResetUrl' => Filament::getRequestPasswordResetUrl(),
            ],
        ]);
    }
}