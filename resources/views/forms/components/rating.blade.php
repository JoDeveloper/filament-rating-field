@php
    use Filament\Support\Enums\GridDirection;
    use Jodeveloper\FilamentRating\Utils\ColorUtils;

    $id = $getId();
    $path = $getStatePath();
    $options = $getOptions();
    $icons = $getIcons($options);
    $colors = $getColors($options);
    $defaultColor = $getDefaultColor() ?? 'primary';
    $stars = $isStarRating();
    $inline = $isInline();
    $showLabels = $getShowLabel();
    $disabled = $isDisabled();
    $required = $isRequired() && ! $disabled;
    $autofocus = $isAutofocused();
    $accessibility = $getAccessibilityAttributes();
    $inputAttributes = $getExtraInputAttributeBag()->merge($accessibility, escape: false)->class('jfr-input');
    $group = $getExtraAttributeBag()->merge([
        ...$accessibility,
        'role' => 'radiogroup',
        'aria-labelledby' => filled($getLabel()) ? e("{$id}-label") : null,
        'aria-required' => $required ? 'true' : null,
    ], escape: false)->class(['jfr-rating', 'jfr-inline' => $inline, 'jfr-stars' => $stars]);

    if (! $inline) {
        $group = $group->grid($getColumns(), $getGridDirection() ?? GridDirection::Row);
    }
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field" label-tag="div">
    <div {{ $group }}>
        @foreach ($options as $value => $label)
            @php
                $optionDisabled = $disabled || $isOptionDisabled($value, $label);
                $icon = $stars ? 'heroicon-s-star' : ($icons[$value] ?? null);
                $hasIcon = filled($icon) && ! (is_string($icon) && str_starts_with(ltrim($icon), '<'));
                $hideText = $hasIcon && (! $showLabels || ($stars && $inline));
                $color = ColorUtils::resolve($colors[$value] ?? $defaultColor) ?? '#4F46E5';
            @endphp

            <label
                @class(['jfr-option', 'jfr-captioned' => $hasIcon && ! $hideText])
                style="--jfr-accent: {{ $color }}; --jfr-on-accent: {{ ColorUtils::getOptimalTextColor($color) }}"
            >
                <input
                    type="radio"
                    name="{{ $id }}"
                    id="{{ $id }}-{{ $value }}"
                    value="{{ $value }}"
                    dusk="filament.forms.{{ $path }}"
                    {{ $applyStateBindingModifiers('wire:model') }}="{{ $path }}"
                    @checked($isSelected((string) $value))
                    @disabled($optionDisabled)
                    @required($required && ! $optionDisabled)
                    @if ($autofocus && ! $optionDisabled) autofocus @php($autofocus = false) @endif
                    {{ $inputAttributes }}
                />
                <span class="jfr-tile" @if ($hideText) title="{{ strip_tags((string) $label) }}" @endif>
                    @if ($hasIcon)
                        <span class="jfr-icon" aria-hidden="true">{{ \Filament\Support\generate_icon_html($icon) }}</span>
                    @endif
                    <span @class(['jfr-sr-only' => $hideText])>{{ $label }}</span>
                    @if ($hasDescription($value))
                        <span class="jfr-description">{{ $getDescription($value) }}</span>
                    @endif
                    @if ($hasIcon && ! $stars && ! $hideText)
                        <span class="jfr-check" aria-hidden="true">{{ \Filament\Support\generate_icon_html('heroicon-m-check') }}</span>
                    @endif
                </span>
            </label>
            @if ($stars && $inline && $showLabels)
                <span class="jfr-readout" aria-hidden="true">{{ $label }}</span>
            @endif
        @endforeach
    </div>
</x-dynamic-component>
