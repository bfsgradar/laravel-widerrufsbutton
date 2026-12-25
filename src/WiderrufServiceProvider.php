<?php

namespace Bfsgradar\Widerrufsbutton;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class WiderrufServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/widerruf.php', 'widerruf');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'widerruf');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'widerruf');
        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components', 'widerruf');

        if (! $this->app->routesAreCached()) {
            Route::middleware(config('widerruf.middleware'))->group(function () {
                Route::get(config('widerruf.path'), [WiderrufController::class, 'formular'])->name('widerruf');
                // Ohne CSRF-Prüfung: Sonst scheitert der Widerruf mit Fehler 419, wenn die Seite länger offen war als die Sitzung.
                // Das Formular braucht keine Anmeldung und löst nichts im Namen eines angemeldeten Kontos aus.
                Route::post(config('widerruf.path'), [WiderrufController::class, 'absenden'])->name('widerruf.absenden')->withoutMiddleware([
                    'App\Http\Middleware\VerifyCsrfToken',
                    'Illuminate\Foundation\Http\Middleware\VerifyCsrfToken',
                    'Illuminate\Foundation\Http\Middleware\ValidateCsrfToken',
                    'Illuminate\Foundation\Http\Middleware\PreventRequestForgery',
                ]);
            });
        }

        if ($this->app->runningInConsole()) {
            $this->commands([WiderrufeCommand::class]);
            $this->publishes([__DIR__.'/../config/widerruf.php' => config_path('widerruf.php')], 'widerruf-config');
            $this->publishes([__DIR__.'/../resources/views' => resource_path('views/vendor/widerruf')], 'widerruf-views');
            $this->publishes([__DIR__.'/../lang' => $this->app->langPath('vendor/widerruf')], 'widerruf-lang');
        }
    }
}
