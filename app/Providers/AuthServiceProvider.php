<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Capital;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot()
    {
        $this->registerPolicies();

        Gate::define('capital.create', function (User $user) {
            return true;
        });

        Gate::define('capital.update', function (User $user, Capital $capital) {
            return $user->is_admin ||
                   $user->id === $capital->user_id;
        });

        Gate::define('capital.delete', function (User $user, Capital $capital) {
            return $user->is_admin ||
                   $user->id === $capital->user_id;
        });

        Gate::define('capital.restore', function (User $user) {
            return $user->is_admin;
        });

        Gate::define('capital.forceDelete', function (User $user) {
            return $user->is_admin;
        });
    }
}
