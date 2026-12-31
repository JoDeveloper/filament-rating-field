<?php

namespace Jodeveloper\FilamentRating;

use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Jodeveloper\FilamentRating\Support\Laravel12SessionHandlers;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentRatingServiceProvider extends PackageServiceProvider
{
    public function packageRegistered(): void
    {
        if (str_starts_with(PHP_VERSION, '8.6.') && str_starts_with($this->app->version(), '12.')) {
            $this->callAfterResolving('session', Laravel12SessionHandlers::load(...));
        }
    }

    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-rating')
            ->hasViews()
            ->hasTranslations();
    }

    public function packageBooted(): void
    {
        FilamentAsset::register([
            Css::make('rating', __DIR__.'/../resources/css/rating.css'),
        ], package: 'jodeveloper/filament-rating');
    }
}
