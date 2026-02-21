<?php

namespace App\Filament\Widgets;

use App\Models\Tour;
use Filament\Widgets\ChartWidget;
use Livewire\Attributes\On;

class ToursByCategoryChart extends ChartWidget
{
    protected ?string $heading = null;
    protected static ?int $sort = 3;
    protected static bool $isLazy = true;

    #[On('stats-settings-updated')]
    public function refreshChart(): void
    {
        // This will trigger a re-render of the widget
    }

    public function getHeading(): string
    {
        $period = session('stats_period', '7');
        return __('filament.widgets.tours_by_category') . ' - ' . __('filament.widgets.settings.last_' . $period . '_days');
    }

    protected function getData(): array
    {
        $period = session('stats_period', '7');
        $chartType = session('stats_chart_type', 'line');
        $periodDays = (int) $period;

        // Get tours grouped by category created in the specified period
        $tours = Tour::with('category.translations')
            ->where('created_at', '>=', now()->subDays($periodDays))
            ->get()
            ->groupBy(function ($tour) {
                // Get the category name, preferably in the current locale
                return $tour->category?->translations?->where('locale', app()->getLocale())->first()?->name
                    ?? $tour->category?->translations?->first()?->name
                    ?? 'Uncategorized';
            })
            ->map(fn($group) => $group->count());

        $labels = $tours->keys()->toArray();
        $data = $tours->values()->toArray();

        $colors = [
            '#FF6384',
            '#36A2EB',
            '#FFCE56',
            '#4BC0C0',
            '#9966FF',
            '#FF9F40',
            '#C9CBCF',
            '#FF9124',
            '#2ECC71',
            '#E74C3C'
        ];

        // For line/area charts, we need multiple datasets for each category
        if (in_array($chartType, ['line', 'area'])) {
            // For line/area, create one dataset with series per category
            $datasets = [
                [
                    'label' => __('filament.widgets.tours_by_category'),
                    'data' => $data,
                    'borderColor' => $colors[0],
                    'backgroundColor' => $this->hexToRgba($colors[0], 0.1),
                    'fill' => $chartType === 'area',
                    'tension' => $chartType === 'area' ? 0.4 : 0,
                ],
            ];

            return [
                'datasets' => $datasets,
                'labels' => $labels,
            ];
        }

        // For bar and doughnut charts
        return [
            'datasets' => [
                [
                    'label' => __('filament.widgets.tours_by_category'),
                    'data' => $data,
                    'backgroundColor' => array_map(
                        fn($color, $index) => $chartType === 'doughnut' ? $color : $this->hexToRgba($color, 0.7),
                        array_slice($colors, 0, count($data)),
                        array_keys($data)
                    ),
                    'borderColor' => array_slice($colors, 0, count($data)),
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        $chartType = session('stats_chart_type', 'line');

        return match ($chartType) {
            'bar' => 'bar',
            'area' => 'line',
            'line' => 'line',
            default => 'doughnut',
        };
    }

    protected function getOptions(): array
    {
        $chartType = session('stats_chart_type', 'line');

        $options = [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => $chartType === 'doughnut' ? 'right' : 'top',
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
        ];

        // Add scales for non-doughnut charts
        if (in_array($chartType, ['bar', 'line', 'area'])) {
            $options['scales'] = [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'display' => true,
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => $chartType === 'bar',
                    ],
                ],
            ];
        }

        // Special options for area chart
        if ($chartType === 'area') {
            $options['elements'] = [
                'line' => [
                    'tension' => 0.4,
                ],
                'point' => [
                    'radius' => 4,
                    'hoverRadius' => 6,
                ],
            ];
        }

        // Special options for doughnut chart
        if ($chartType === 'doughnut') {
            $options['cutout'] = '60%';
            $options['plugins']['tooltip'] = [
                'callbacks' => [
                    'label' => 'function(context) { return context.label + ": " + context.parsed + " tours"; }'
                ]
            ];
        }

        return $options;
    }

    private function hexToRgba(string $hex, float $alpha = 1.0): string
    {
        $hex = ltrim($hex, '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        return "rgba($r, $g, $b, $alpha)";
    }
}
