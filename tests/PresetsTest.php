<?php

use Filament\Support\Facades\FilamentAsset;
use Jodeveloper\FilamentRating\Forms\Components\Rating;

it('registers a publishable stylesheet with Filament', function () {
    $styles = FilamentAsset::getStyles(['jodeveloper/filament-rating']);

    expect($styles)->toHaveCount(1)
        ->and($styles[0]->getId())->toBe('rating')
        ->and($styles[0]->getPath())->toBeFile();
});

it('generates the configured scale and resets the display when changing presets', function () {
    $rating = Rating::make('score')->stars(10);

    expect($rating->getOptions())->toHaveCount(10)
        ->and($rating->getOptions()[10])->toBe('10 out of 10')
        ->and($rating->isStarRating())->toBeTrue();

    $rating->sentiment();

    expect($rating->isStarRating())->toBeFalse()
        ->and($rating->getOptions())->toHaveCount(5)
        ->and($rating->getIcons())->toHaveCount(5);

    $rating->stars(3);

    expect($rating->getIcons())->toBe([])
        ->and($rating->getColors())->toBe([])
        ->and($rating->getDefaultColor())->toBe('amber');
});

it('rejects invalid star counts', function (int $max) {
    Rating::make('score')->stars($max);
})->with([0, 11])->throws(InvalidArgumentException::class);

it('loads the package translations through its service provider', function () {
    expect(__('filament-rating::rating.stars', ['value' => 2, 'max' => 7]))
        ->toBe('2 out of 7')
        ->and(__('filament-rating::rating.sentiment.5'))
        ->toBe('Excellent');
});
