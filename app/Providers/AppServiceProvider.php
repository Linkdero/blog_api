<?php

namespace App\Providers;

use App\Database\Migrations\StandardMigrationRepository;
use App\Models\PersonalAccessToken\PersonalAccessToken;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force the deferred migration provider to register before replacing its repository.
        $this->app->make('migration.repository');
        $this->app->forgetInstance('migration.repository');
        $this->app->forgetInstance('migrator');
        $this->app->forgetInstance(Migrator::class);

        $this->app->singleton('migration.repository', function ($app): StandardMigrationRepository {
            return new StandardMigrationRepository(
                $app['db'],
                $app['config']['database.migrations.table'],
            );
        });

        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }
}
