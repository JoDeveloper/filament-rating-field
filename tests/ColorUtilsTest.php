<?php

use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Jodeveloper\FilamentRating\Utils\ColorUtils;

it('normalizes three and six digit hexadecimal colors', function () {
    expect(ColorUtils::resolve('#abc'))->toBe('#AABBCC')
        ->and(ColorUtils::resolve('12abEF'))->toBe('#12ABEF')
        ->and(ColorUtils::resolve('#123456'))->toBe('#123456');
});

it('resolves Filament and Tailwind palette names', function () {
    FilamentColor::register(['primary' => Color::Violet, 'brand' => Color::Sky]);

    expect(ColorUtils::resolve('yellow'))->toBe(strtoupper(Color::convertToHex(Color::Yellow[500])))
        ->and(ColorUtils::resolve('green-600'))->toBe(strtoupper(Color::convertToHex(Color::Green[600])))
        ->and(ColorUtils::resolve('primary'))->toBe(ColorUtils::resolve('violet'))
        ->and(ColorUtils::resolve('brand-700'))->toBe(ColorUtils::resolve('sky-700'))
        ->and(ColorUtils::resolve('danger'))->toMatch('/^#[A-F0-9]{6}$/');
});

it('fails closed for unsupported color values', function () {
    expect(ColorUtils::resolve(null))->toBeNull()
        ->and(ColorUtils::resolve('not-a-color'))->toBeNull()
        ->and(ColorUtils::resolve('red-975'))->toBeNull()
        ->and(ColorUtils::resolve('#fff; display:none'))->toBeNull()
        ->and(ColorUtils::resolve('rgb(0, 0, 0)'))->toBeNull();
});

it('chooses the text color with greater contrast', function () {
    expect(ColorUtils::getOptimalTextColor('#777777'))->toBe('#000000')
        ->and(ColorUtils::getOptimalTextColor('blue-700'))->toBe('#FFFFFF')
        ->and(ColorUtils::getOptimalTextColor(null))->toBe('#000000');
});

it('keeps rejecting invalid colors in contrast helpers', function () {
    expect(fn () => ColorUtils::calculateContrastRatio('invalid', '#ffffff'))
        ->toThrow(InvalidArgumentException::class);
});

it('calculates contrast for named colors and hex colors consistently', function () {
    expect(ColorUtils::calculateContrastRatio('#fff', '#000'))->toBe(21.0)
        ->and(ColorUtils::calculateContrastRatio('amber', '#000'))
        ->toBe(ColorUtils::calculateContrastRatio(ColorUtils::resolve('amber'), '#000'))
        ->and(ColorUtils::getTextColorOptions('blue-700')['#FFFFFF']['compliant'])->toBeTrue();
});
