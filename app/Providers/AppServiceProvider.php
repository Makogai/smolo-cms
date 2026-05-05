<?php

namespace App\Providers;

use App\Models\Dokument;
use App\Models\Isplata;
use App\Models\Korisnik;
use App\Models\OdlukaNaknade;
use App\Models\Predmet;
use App\Models\Rjesenje;
use App\Observers\BlamableObserver;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        $this->configureDefaults();
        $this->registerObservers();
    }

    protected function registerObservers(): void
    {
        foreach ([Korisnik::class, Predmet::class, Dokument::class, Rjesenje::class, Isplata::class, OdlukaNaknade::class] as $model) {
            $model::observe(BlamableObserver::class);
        }
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
