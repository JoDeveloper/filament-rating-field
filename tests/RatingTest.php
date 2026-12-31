<?php

use Filament\Forms\Components\Radio;
use Jodeveloper\FilamentRating\Forms\Components\Rating;
use Jodeveloper\FilamentRating\Tests\Fixtures\RatingForm;
use Livewire\Livewire;

it('is a Filament radio field and keeps its legacy option methods', function () {
    $component = Rating::make('rating')
        ->options(['1' => 'Poor', '2' => 'Good'])
        ->icons(['1' => 'heroicon-s-star'])
        ->colors(['1' => 'rose'])
        ->defaultColor('amber')
        ->showLabel(false)
        ->inline(false);

    expect($component)
        ->toBeInstanceOf(Radio::class)
        ->and($component->getName())->toBe('rating')
        ->and($component->getOptions())->toBe(['1' => 'Poor', '2' => 'Good'])
        ->and($component->getIcons())->toBe(['1' => 'heroicon-s-star'])
        ->and($component->getColors())->toBe(['1' => 'rose'])
        ->and($component->getColorForOption('1'))->toBe('rose')
        ->and($component->getColorForOption('2'))->toBe('amber')
        ->and($component->getDefaultColor())->toBe('amber')
        ->and($component->getShowLabel())->toBeFalse()
        ->and($component->getInline())->toBeFalse();
});

it('evaluates option, icon, and color closures with the option map', function () {
    $component = Rating::make('rating')
        ->options(fn (): array => ['0' => 'Skip', '1' => 'Poor'])
        ->icons(fn (array $options): array => array_fill_keys(array_keys($options), 'heroicon-s-star'))
        ->colors(fn (array $options): array => array_fill_keys(array_keys($options), 'amber'));

    expect($component->getOptions())->toBe(['0' => 'Skip', '1' => 'Poor'])
        ->and($component->getIcons())->toHaveKeys(['0', '1'])
        ->and($component->getColors())->toHaveKeys(['0', '1']);
});

it('renders native rating radios with group and accessible star labels', function () {
    Livewire::test(RatingForm::class)
        ->assertSee('role="radiogroup"', false)
        ->assertSee('class="jfr-input', false)
        ->assertSee('type="radio"', false)
        ->assertSee('name="', false)
        ->assertSee('aria-labelledby=', false)
        ->assertSee('1 out of 5')
        ->assertSee('5 out of 5')
        ->assertSee('<svg', false)
        ->assertSee('jfr-rating', false)
        ->assertSee('jfr-option', false);
});

it('keeps star labels available to assistive technology when visual labels are hidden', function () {
    Livewire::test(RatingForm::class, ['variant' => 'hidden-labels'])
        ->assertSee('jfr-sr-only', false)
        ->assertSee('1 out of 5')
        ->assertDontSee('class="jfr-readout', false);
});

it('renders the rating options in a responsive grid when inline mode is disabled', function () {
    Livewire::test(RatingForm::class, ['variant' => 'grid'])
        ->assertSee('jfr-rating', false)
        ->assertSee('jfr-option', false)
        ->assertDontSee('jfr-inline', false);
});

it('renders custom option closures and supports a zero option', function () {
    Livewire::test(RatingForm::class, ['variant' => 'custom-options'])
        ->assertSee('value="0"', false)
        ->assertSee('Not rated')
        ->assertSee('value="1"', false)
        ->assertSee('<svg', false)
        ->set('data.rating', '0')
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('submitted.rating', '0');
});

it('escapes option labels while rendering trusted icon markup', function () {
    $response = Livewire::test(RatingForm::class, ['variant' => 'unsafe-label']);

    $response
        ->assertDontSee('<script>', false)
        ->assertSee('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', false)
        ->assertSee('<svg', false);
});

it('falls back to the label when an icon is raw markup and rejects CSS in a color', function () {
    Livewire::test(RatingForm::class, ['variant' => 'invalid-options'])
        ->assertSee('Safe label')
        ->assertDontSee('jfr-sr-only', false)
        ->assertDontSee('onload=', false)
        ->assertDontSee('url(example)', false);
});

it('renders disabled options and excludes them from enabled choices', function () {
    $response = Livewire::test(RatingForm::class, ['variant' => 'disabled-option'])
        ->assertSee('value="2"', false);

    expect($response->html())->toMatch('/<input(?=[^>]*value="2")(?=[^>]*disabled)[^>]*>/');

    $response->set('data.rating', '2')
        ->call('save')
        ->assertHasErrors('data.rating');
});

it('requires a rating when the field is required', function () {
    Livewire::test(RatingForm::class, ['variant' => 'required'])
        ->call('save')
        ->assertHasErrors('data.rating');
});

it('updates and submits the selected rating state', function () {
    Livewire::test(RatingForm::class)
        ->set('data.rating', '4')
        ->assertSet('data.rating', '4')
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('submitted.rating', '4');
});

it('renders translated Arabic sentiment labels', function () {
    app()->setLocale('ar');

    try {
        Livewire::test(RatingForm::class, ['variant' => 'sentiment'])
            ->assertSee('سيئ جدًا')
            ->assertSee('ممتاز')
            ->assertSee('role="radiogroup"', false);
    } finally {
        app()->setLocale('en');
    }
});
