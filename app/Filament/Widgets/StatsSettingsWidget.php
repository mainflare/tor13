<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class StatsSettingsWidget extends Widget
{
    protected ?string $heading = null;
    protected static ?int $sort = 1;
    protected int|string|array $columnSpan = 'full';

    public string $currentPeriod;
    public string $currentChartType;

    public array $periods;
    public array $chartTypes;

    protected string $view = 'filament.widgets.stats-settings-widget';

    public function mount(): void
    {
        $this->currentPeriod = session('stats_period', '7');
        $this->currentChartType = session('stats_chart_type', 'line');

        $this->periods = [
            '7' => __('filament.widgets.settings.last_7_days'),
            '14' => __('filament.widgets.settings.last_14_days'),
            '30' => __('filament.widgets.settings.last_30_days'),
            '90' => __('filament.widgets.settings.last_90_days'),
        ];

        $this->chartTypes = [
            'line' => __('filament.widgets.settings.line_chart'),
            'bar' => __('filament.widgets.settings.bar_chart'),
            'area' => __('filament.widgets.settings.area_chart'),
            'doughnut' => __('filament.widgets.settings.doughnut_chart'),
        ];
    }

    public function updateStats(string $type, string $value): void
    {
        if ($type === 'period') {
            $this->currentPeriod = $value;
            session(['stats_period' => $value]);
        } elseif ($type === 'chart_type') {
            $this->currentChartType = $value;
            session(['stats_chart_type' => $value]);
        }

        // Tell other widgets to refresh
        $this->dispatch('refreshStatsWidget');
    }

    public function saveAndClose(): void
    {
        // Close the modal by dispatching a Filament event
        $this->dispatch('close-modal', id: 'stats-settings-modal');
    }
}
