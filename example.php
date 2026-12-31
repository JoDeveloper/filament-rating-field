<?php

use Jodeveloper\FilamentRating\Forms\Components\Rating;

return [
    Rating::make('experience')
        ->label('How was your experience?')
        ->stars()
        ->required(),

    Rating::make('support')
        ->label('How would you rate our support team?')
        ->sentiment(),

    Rating::make('recommendation')
        ->label('How likely are you to recommend us?')
        ->options(range(0, 10))
        ->color('indigo-600'),

    Rating::make('reaction')
        ->options(['no' => 'Needs work', 'yes' => 'Helpful'])
        ->icons(['no' => 'heroicon-o-hand-thumb-down', 'yes' => 'heroicon-o-hand-thumb-up'])
        ->colors(['no' => 'rose-600', 'yes' => '#0D9488'])
        ->showLabel(false),
];
