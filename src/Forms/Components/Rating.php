<?php

namespace Jodeveloper\FilamentRating\Forms\Components;

use BackedEnum;
use Closure;
use Filament\Forms\Components\Radio;
use Illuminate\Contracts\Support\Htmlable;
use InvalidArgumentException;

class Rating extends Radio
{
    protected string $view = 'filament-rating::forms.components.rating';

    /** @var array<array-key, string|BackedEnum|Htmlable|null>|Closure */
    protected array|Closure $icons = [];

    /** @var array<array-key, string|null>|Closure */
    protected array|Closure $colors = [];

    protected string|Closure|null $defaultColor = null;

    protected bool|Closure $showLabel = true;

    protected bool|Closure $isInline = true;

    protected bool $isStarRating = false;

    public function stars(int $max = 5): static
    {
        if ($max < 1 || $max > 10) {
            throw new InvalidArgumentException('A star rating must have between 1 and 10 options.');
        }

        $this->isStarRating = true;

        return $this->options(static function () use ($max): array {
            $labels = [];

            for ($value = 1; $value <= $max; $value++) {
                $labels[$value] = __('filament-rating::rating.stars', ['value' => $value, 'max' => $max]);
            }

            return $labels;
        })->icons([])->colors([])->defaultColor('amber');
    }

    public function isStarRating(): bool
    {
        return $this->isStarRating;
    }

    public function sentiment(): static
    {
        $this->isStarRating = false;

        return $this
            ->options(static fn (): array => __('filament-rating::rating.sentiment'))
            ->icons([
                1 => 'heroicon-o-face-frown',
                2 => 'heroicon-o-hand-thumb-down',
                3 => 'heroicon-o-minus-circle',
                4 => 'heroicon-o-hand-thumb-up',
                5 => 'heroicon-o-face-smile',
            ])
            ->colors([1 => 'rose', 2 => 'orange', 3 => 'amber', 4 => 'teal', 5 => 'emerald']);
    }

    /** @param array<array-key, string|BackedEnum|Htmlable|null>|Closure $icons */
    public function icons(array|Closure $icons): static
    {
        $this->icons = $icons;

        return $this;
    }

    /** @param array<array-key, string|null>|Closure $colors */
    public function colors(array|Closure $colors): static
    {
        $this->colors = $colors;

        return $this;
    }

    public function defaultColor(string|Closure|null $defaultColor): static
    {
        $this->defaultColor = $defaultColor;

        return $this;
    }

    public function color(string|Closure|null $color): static
    {
        return $this->defaultColor($color);
    }

    public function showLabel(bool|Closure $showLabel = true): static
    {
        $this->showLabel = $showLabel;

        return $this;
    }

    /**
     * @param  array<array-key, mixed>|null  $options
     * @return array<array-key, string|BackedEnum|Htmlable|null>
     */
    public function getIcons(?array $options = null): array
    {
        $icons = $this->evaluate($this->icons, ['options' => $options ?? $this->getOptions()]);

        return is_array($icons) ? $icons : [];
    }

    /**
     * @param  array<array-key, mixed>|null  $options
     * @return array<array-key, string|null>
     */
    public function getColors(?array $options = null): array
    {
        $colors = $this->evaluate($this->colors, ['options' => $options ?? $this->getOptions()]);

        return is_array($colors) ? $colors : [];
    }

    public function getDefaultColor(): ?string
    {
        return $this->evaluate($this->defaultColor);
    }

    public function getColorForOption(string $value): ?string
    {
        return $this->getColors()[$value] ?? $this->getDefaultColor();
    }

    public function getShowLabel(): bool
    {
        return (bool) $this->evaluate($this->showLabel);
    }

    public function inline(bool|Closure $inline = true): static
    {
        return parent::inline($inline);
    }

    public function getInline(): bool
    {
        return $this->isInline();
    }

    public function isSelected(string $value): bool
    {
        $state = $this->getState();

        if ($state instanceof BackedEnum) {
            $state = $state->value;
        }

        return is_scalar($state) && (string) $state === $value;
    }
}
