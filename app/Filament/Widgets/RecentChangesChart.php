<?php

namespace App\Filament\Widgets;

use App\Models\Tour;
use Filament\Tables;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Livewire\Attributes\On;

class RecentChangesChart extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = true;

    #[On('stats-settings-updated')]
    public function refreshTable(): void
    {
        // This will trigger a re-render of the widget
    }

    public function getTableHeading(): string
    {
        $period = session('stats_period', '7');
        return __('filament.widgets.recent_tours') . ' (' . __('filament.widgets.settings.last_' . $period . '_days') . ')';
    }

    public function table(Table $table): Table
    {
        $period = session('stats_period', '7');
        $periodDays = (int) $period;

        return $table
            ->query(
                Tour::query()
                    ->with(['category.translations', 'destination.translations'])
                    ->where('created_at', '>=', now()->subDays($periodDays))
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('translations.name')
                    ->label(__('filament.tour.name'))
                    ->searchable()
                    ->sortable()
                    ->getStateUsing(function (Tour $record) {
                        $locale = app()->getLocale();
                        return $record->translations?->where('locale', $locale)->first()?->name
                            ?? $record->translations?->first()?->name
                            ?? 'Untitled Tour';
                    }),
                Tables\Columns\TextColumn::make('category.translations.name')
                    ->label(__('filament.tour.category'))
                    ->badge()
                    ->getStateUsing(function (Tour $record) {
                        $locale = app()->getLocale();
                        return $record->category?->translations?->where('locale', $locale)->first()?->name
                            ?? $record->category?->translations?->first()?->name
                            ?? 'Uncategorized';
                    }),
                Tables\Columns\TextColumn::make('base_price_usd')
                    ->label(__('filament.tour.base_price'))
                    ->formatStateUsing(fn($state) => is_numeric($state)
                        ? (function ($value) {
                            $locale = app()->getLocale();
                            if (class_exists(\NumberFormatter::class)) {
                                $formatter = new \NumberFormatter($locale, \NumberFormatter::DECIMAL);
                                $formatter->setAttribute(\NumberFormatter::FRACTION_DIGITS, 2);
                                $number = $formatter->format((float) $value);
                                return '$' . $number . ' USD';
                            }
                            return '$' . number_format($value, 2) . ' USD';
                        })($state)
                        : $state)
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label(__('filament.tour.status'))
                    ->sortable()
                    ->formatStateUsing(fn($state) => ucfirst($state))
                    ->color(fn($state) => match ($state) {
                        'active' => 'success',
                        'draft' => 'warning',
                        'inactive' => 'danger',
                        default => 'secondary',
                    }),
                Tables\Columns\TextColumn::make('duration_days')
                    ->label(__('filament.tour.duration'))
                    ->formatStateUsing(fn($state) => $state . ' ' . __('filament.tour.days'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('filament.tour.created_at'))
                    ->dateTime()
                    ->since(),
            ])
            ->actions([
                EditAction::make()
                    ->label(__('app.edit'))
                    ->icon('heroicon-m-pencil-square')
                    ->url(fn(Tour $record): string => route('filament.admin.resources.tours.edit', $record)),
            ]);
    }
}
