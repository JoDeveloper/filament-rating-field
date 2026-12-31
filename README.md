# Filament Rating Field

[![Packagist version](https://img.shields.io/packagist/v/jodeveloper/filament-rating.svg)](https://packagist.org/packages/jodeveloper/filament-rating)
[![Tests](https://github.com/JoDeveloper/filament-rating-field/actions/workflows/run-tests.yml/badge.svg)](https://github.com/JoDeveloper/filament-rating-field/actions/workflows/run-tests.yml)

Collect a star rating, a reaction, or a recommendation score in a Filament form. The field extends Filament’s Radio component, so it supports keyboard navigation, validation, disabled choices, and Livewire updates.

![A feedback form with four of five stars, Good selected from five reactions, and a recommendation score of nine out of ten](https://raw.githubusercontent.com/JoDeveloper/filament-rating-field/main/art/cover.jpg)

## Installation

Version 2 requires PHP 8.3 or later in the 8.x series, Laravel 12 or 13, and Filament 4.17.7+ or 5.12.7+.

Using Laravel 12 on PHP 8.6? Install 2.0.1 or later. This combination is outside [Laravel 12’s official PHP support range](https://laravel.com/docs/12.x/releases#support-policy). On that combination only, the package preserves closure keys in Laravel’s container and routes two PHP 9 compatibility warnings from Laravel’s built-in session handlers through the application’s deprecation handler. Your configured session driver stays in place.

```bash
composer require jodeveloper/filament-rating:"^2.0"
php artisan filament:assets
```

The package registers its stylesheet through Filament. Run the asset command after updates as part of your deployment. A standard panel loads the stylesheet automatically. For a standalone form, include `@filamentStyles` in your layout.

## Star ratings

Add the field to your form schema. The five-star preset stores a value from 1 to 5. Use `stars(10)` for a ten-point scale. The maximum can be any integer from 1 through 10.

```php
use Jodeveloper\FilamentRating\Forms\Components\Rating;

Rating::make('experience')
    ->label('How was your experience?')
    ->stars()
    ->required();
```

Hover to preview a score. Click a star or use the arrow keys to select it. The text next to the stars shows the current selection. Use `showLabel(false)` to hide this text while keeping the individual radio labels available to screen readers.

## Sentiment

```php
Rating::make('support')
    ->label('How would you rate our support team?')
    ->sentiment()
    ->default(4);
```

The five choices run from Terrible (1) to Excellent (5). The preset supplies icons, colors, and translated labels. Call `icons()`, `colors()`, or `options()` after `sentiment()` to replace the corresponding map.

## Custom scales

Option keys are the submitted values. A score of zero is distinct from an unanswered field.

```php
Rating::make('recommendation')
    ->label('How likely are you to recommend us?')
    ->options(range(0, 10))
    ->color('indigo-600');
```

Use the same keys for labels, icons, colors, and descriptions. Pass registered Blade icon names or Filament icon enums. Plain SVG strings fall back to the option label.

```php
Rating::make('reaction')
    ->options(['no' => 'Needs work', 'yes' => 'Helpful'])
    ->icons([
        'no' => 'heroicon-o-hand-thumb-down',
        'yes' => 'heroicon-o-hand-thumb-up',
    ])
    ->colors(['no' => 'rose-600', 'yes' => '#0D9488'])
    ->showLabel(false)
    ->live();
```

- `color()` and `defaultColor()` set the fallback color. Use a registered Filament color such as `primary`, a palette name such as `amber`, a shade such as `teal-600`, or a three- or six-digit hex value.
- `icons()` and `colors()` also accept closures. Name a parameter `$options` to receive the current choices.
- `showLabel(false)` hides text only when the option has an icon. Text-only options remain visible.
- Inline choices wrap to fit their container. Use `->inline(false)->columns(['default' => 2, 'md' => 5])` to use Filament’s grid.
- Use `->disableOptionWhen(fn ($value) => (string) $value === '2')` to disable an option. Filament validates the enabled choices when the form is submitted.

## Translations and direction

The presets include English and Arabic. They follow Laravel’s locale and the page’s text direction. Use `dir="rtl"` on an Arabic layout. Dark styling follows Filament’s `dark` class.

To customize the preset labels, publish the language files and edit `lang/vendor/filament-rating/{locale}/rating.php` in your application.

```bash
php artisan vendor:publish --tag=filament-rating-translations
```

## Upgrading from 1.x

1. Check the platform requirements above. Keep older applications on the 1.x package line until you can upgrade their framework dependencies.
2. Run the installation commands with the new version constraint. The package no longer needs a Tailwind content path.
3. If you published the old view, back up your changes and merge them into the new [Blade template](https://github.com/JoDeveloper/filament-rating-field/blob/main/resources/views/forms/components/rating.blade.php). An old override in `resources/views/vendor/filament-rating` takes precedence over the package view.
4. Review icon choices. Labels now appear alongside icons by default. Use `showLabel(false)` for icon-only controls.

The component namespace and existing option keys stay the same. No database migration is required.

## Development

```bash
composer install
composer test
composer analyse
vendor/bin/pint --test src tests example.php
```

See the [form examples](https://github.com/JoDeveloper/filament-rating-field/blob/main/example.php), [changelog](https://github.com/JoDeveloper/filament-rating-field/blob/main/CHANGELOG.md), and [security policy](https://github.com/JoDeveloper/filament-rating-field/security/policy).

Maintained by [JoDeveloper](https://github.com/JoDeveloper). Based on [Süleyman Özev’s Radio Button Field](https://github.com/suleymanozev/filament-radio-button-field). Released under the [MIT license](https://github.com/JoDeveloper/filament-rating-field/blob/main/LICENSE.md).
