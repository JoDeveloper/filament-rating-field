# Changelog

All notable changes to `filament-rating` will be documented in this file.

## 2.0.1 - 2026-12-31

### Fixed

- Fixed a first-request failure when Laravel 12 loads its built-in session handlers on PHP 8.6. The application keeps its configured session driver and error handler.
- Avoided the deprecated `spl_object_hash()` call in Laravel 12’s container on PHP 8.6 while preserving existing contextual binding keys.
- Added continuous integration coverage for Laravel 12 on PHP 8.6 with both Filament 4 and 5.

## 2.0.0 - 2026-12-31

### Added

- Added `stars()` for one to ten stars and `sentiment()` for five translated reactions.
- Added English and Arabic labels, right-to-left layouts, dark mode, keyboard focus indicators, and touch-friendly controls.
- Added Livewire form tests and a CI matrix for Filament 4 and 5 with Laravel 12 and 13.

### Fixed

- Icons can display labels. Icon-only choices keep their accessible names.
- Named colors, palette shades, and hex values now resolve safely. Solid selections use a contrasting text color.
- A score of zero remains distinct from an empty field. The field respects disabled options, validation, and Filament grid settings.

### Upgrading

- Requires PHP 8.3+, Laravel 12 or 13, and Filament 4.17.7+ or 5.12.7+. Older applications can stay on 1.x.
- Run `php artisan filament:assets` after installation. Review any published Blade overrides and replace plain SVG strings with registered icon names.
- See the [upgrade guide](https://github.com/JoDeveloper/filament-rating-field#upgrading-from-1x) for details.

## v1.0.0 - 2025-11-10

### What's Changed

- Migrated package from `suleymanozev/filament-radio-button-field` to `jodeveloper/filament-rating`
- Renamed `RadioButton` component to `Rating`
- Added support for icons with the `icons()` method
- Added support for colors with the `color()` method
- Added `showLabel()` method to control label visibility
- Added `inline()` method to control alignment
- Updated namespace from `Suleymanozev\FilamentRadioButtonField` to `Jodeveloper\FilamentRating`
- Updated service provider from `FilamentRadioButtonFieldServiceProvider` to `FilamentRatingServiceProvider`
- Enhanced blade template to display rating with icons and colors
- Updated documentation with new usage examples

### Breaking Changes

- Component name changed from `RadioButton` to `Rating`
- Namespace changed from `Suleymanozev\FilamentRadioButtonField` to `Jodeveloper\FilamentRating`
- Service provider changed from `FilamentRadioButtonFieldServiceProvider` to `FilamentRatingServiceProvider`
- View name changed from `filament-radio-button-field::forms.components.radio-button` to `filament-rating::forms.components.rating`

## v4.1.0 - 2025-11-07

**Full Changelog**: https://github.com/suleymanozev/filament-radio-button-field/compare/v4.0.0...v4.1.0

## v4.0.0 - 2025-11-05

**Full Changelog**: https://github.com/suleymanozev/filament-radio-button-field/compare/v3.0.0...v4.0.0

## v2.0.0 - 2023-02-28

### What's Changed

- Bump dependabot/fetch-metadata from 1.3.3 to 1.3.4 by @dependabot in https://github.com/suleymanozev/filament-radio-button-field/pull/3
- Bump dependabot/fetch-metadata from 1.3.4 to 1.3.5 by @dependabot in https://github.com/suleymanozev/filament-radio-button-field/pull/4
- Bump dependabot/fetch-metadata from 1.3.5 to 1.3.6 by @dependabot in https://github.com/suleymanozev/filament-radio-button-field/pull/8
- support laravel 10 by @cobraprojects in https://github.com/suleymanozev/filament-radio-button-field/pull/9
- Bump aglipanci/laravel-pint-action from 0.1.0 to 2.1.0 by @dependabot in https://github.com/suleymanozev/filament-radio-button-field/pull/7
- Bump ramsey/composer-install from 1 to 2 by @dependabot in https://github.com/suleymanozev/filament-radio-button-field/pull/5

### New Contributors

- @dependabot made their first contribution in https://github.com/suleymanozev/filament-radio-button-field/pull/3
- @cobraprojects made their first contribution in https://github.com/suleymanozev/filament-radio-button-field/pull/9

**Full Changelog**: https://github.com/suleymanozev/filament-radio-button-field/compare/v1.0.0...v2.0.0
