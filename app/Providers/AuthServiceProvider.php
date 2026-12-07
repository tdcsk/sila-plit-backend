<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Passport::tokensExpireIn(
            now()->addDays(config('services.token.lifetime'))
        );

        Passport::refreshTokensExpireIn(
            now()->addDays(config('services.token.refresh_lifetime'))
        );

        Passport::personalAccessTokensExpireIn(
            now()->addDays(config('services.token.lifetime'))
        );
    }
}
