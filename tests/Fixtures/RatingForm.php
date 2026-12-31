<?php

namespace Jodeveloper\FilamentRating\Tests\Fixtures;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Jodeveloper\FilamentRating\Forms\Components\Rating;
use Livewire\Component;

class RatingForm extends Component implements HasForms
{
    use InteractsWithForms;

    public string $variant = 'stars';

    public array $data = [];

    public ?array $submitted = null;

    public function mount(string $variant = 'stars'): void
    {
        $this->variant = $variant;
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components($this->getFormSchema())
            ->statePath('data');
    }

    /** @return array<int, \Filament\Schemas\Components\Component> */
    protected function getFormSchema(): array
    {
        $rating = match ($this->variant) {
            'hidden-labels' => Rating::make('rating')->label('Rating')->stars(5)->showLabel(false),
            'required' => Rating::make('rating')->label('Rating')->stars(5)->required(),
            'grid' => Rating::make('rating')->label('Rating')->stars(5)->inline(false),
            'disabled-option' => Rating::make('rating')
                ->label('Rating')
                ->options([1 => 'Poor', 2 => 'Fair', 3 => 'Good'])
                ->disableOptionWhen(fn (string $value): bool => $value === '2'),
            'custom-options' => Rating::make('rating')
                ->options(fn (): array => [0 => 'Not rated', 1 => 'Poor', 2 => 'Great'])
                ->icons(fn (array $options): array => array_fill_keys(array_keys($options), 'heroicon-s-star'))
                ->colors(fn (array $options): array => array_fill_keys(array_keys($options), 'amber')),
            'unsafe-label' => Rating::make('rating')
                ->options(['1' => '<script>alert("x")</script>'])
                ->icons(['1' => 'heroicon-s-star']),
            'invalid-options' => Rating::make('rating')
                ->options(['a' => 'Safe label'])
                ->icons(['a' => '<svg onload="alert(1)"></svg>'])
                ->colors(['a' => 'red; background: url(example)'])
                ->showLabel(false),
            'sentiment' => Rating::make('rating')->sentiment(),
            default => Rating::make('rating')->label('Rating')->stars(5),
        };

        return [$rating];
    }

    public function save(): void
    {
        $this->submitted = $this->form->getState();
    }

    public function render(): string
    {
        return <<<'BLADE'
            <div>
                {{ $this->form }}
                <button type="button" wire:click="save">Save</button>
            </div>
            BLADE;
    }
}
