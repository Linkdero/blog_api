<?php

namespace App\Providers;

use App\Database\Migrations\StandardMigrationRepository;
use App\Models\PersonalAccessToken\PersonalAccessToken;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('migration.repository', function ($app): StandardMigrationRepository {
            return new StandardMigrationRepository(
                $app['db'],
                $app['config']['database.migrations.table'],
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }
}
