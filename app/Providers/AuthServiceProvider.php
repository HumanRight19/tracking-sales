<?php

namespace App\Providers;

use App\Models\Rkh;
use App\Models\User;

use App\Policies\RkhPolicy;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /*
    |--------------------------------------------------------------------------
    | POLICY MAPPINGS
    |--------------------------------------------------------------------------
    */

    protected $policies = [

        Rkh::class
        => RkhPolicy::class,
    ];

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    public function register(): void
    {
        //
    }

    /*
    |--------------------------------------------------------------------------
    | BOOT
    |--------------------------------------------------------------------------
    */

    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | REGISTER POLICIES
        |--------------------------------------------------------------------------
        */

        $this->registerPolicies();

        /*
        |--------------------------------------------------------------------------
        | SALES MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Gate::define(

            'manage-sales',

            fn(User $user)
            => $user->canManageSales()
        );

        /*
        |--------------------------------------------------------------------------
        | APPROVE RKH
        |--------------------------------------------------------------------------
        */

        Gate::define(

            'approve-rkh',

            fn(User $user)
            => $user->canApproveRkh()
        );

        /*
        |--------------------------------------------------------------------------
        | SUBMIT LKH
        |--------------------------------------------------------------------------
        */

        Gate::define(

            'submit-lkh',

            fn(User $user)
            => $user->canSubmitLkh()
        );

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ACCESS
        |--------------------------------------------------------------------------
        */

        Gate::define(

            'view-supervisor-dashboard',

            fn(User $user)
            => $user->isSupervisor()
        );

        /*
        |--------------------------------------------------------------------------
        | FRAUD MONITORING
        |--------------------------------------------------------------------------
        */

        Gate::define(

            'monitor-fraud',

            fn(User $user)
            => $user->isSupervisor()
        );
    }
}