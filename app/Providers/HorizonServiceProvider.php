<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Laravel\Horizon\HorizonApplicationServiceProvider;

class HorizonServiceProvider extends HorizonApplicationServiceProvider
{
    public function boot(): void
    {
        parent::boot();
    }

    protected function gate(): void
    {
        Gate::define('viewHorizon', fn (?User $user = null): bool => $this->canViewHorizon($user, request()));
    }

    private function canViewHorizon(?User $user, Request $request): bool
    {
        if ($user?->canAccessAdmin() === true) {
            return true;
        }

        return $this->hasHorizonToken($request);
    }

    private function hasHorizonToken(Request $request): bool
    {
        $token = config('horizon.token');
        $bearerToken = $request->bearerToken();

        if (blank($token) || blank($bearerToken)) {
            return false;
        }

        return hash_equals((string) $token, $bearerToken);
    }
}
