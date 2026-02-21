<?php

namespace App\Filament\Widgets;

use App\Models\Tour;
use App\Models\Booking;
use App\Models\BlogPost;
use App\Models\Review;
use Filament\Widgets\ChartWidget;
use Livewire\Attributes\On;

class CustomStatsChart extends ChartWidget
{
    protected ?string $heading = null;
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';
    protected static bool $isLazy = true;

    #[On('stats-settings-updated')]
    public function refreshChart(): void
    {
        // This will trigger a re-render of the widget
    }

    public function getHeading(): string
    {
        $period = session('stats_period', '7');
        return __('filament.widgets.stats_overview') . ' - ' . __('filament.widgets.settings.last_' . $period . '_days');
    }

    protected function getData(): array
    {
        $period = session('stats_period', '7');
        $periodDays = (int) $period;

        // Generate data for the selected period
        $dates = collect(range($periodDays - 1, 0))->map(function ($daysAgo) {
            return now()->subDays($daysAgo)->format('M j');
        })->toArray();

        $tourData = collect(range($periodDays - 1, 0))->map(function ($daysAgo) {
            return Tour::whereDate('created_at', now()->subDays($daysAgo))->count();
        })->toArray();

        $bookingData = collect(range($periodDays - 1, 0))->map(function ($daysAgo) {
            return Booking::whereDate('created_at', now()->subDays($daysAgo))->count();
        })->toArray();

        $blogPostData = collect(range($periodDays - 1, 0))->map(function ($daysAgo) {
            return BlogPost::whereDate('created_at', now()->subDays($daysAgo))->count();
        })->toArray();

        $reviewData = collect(range($periodDays - 1, 0))->map(function ($daysAgo) {
            return Review::whereDate('created_at', now()->subDays($daysAgo))->count();
        })->toArray();

        return [
            'datasets' => [
                [
                    'label' => __('filament.widgets.total_tours'),
                    'data' => $tourData,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => session('stats_chart_type', 'line') === 'area',
                ],
                [
                    'label' => __('filament.widgets.total_bookings'),
                    'data' => $bookingData,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => session('stats_chart_type', 'line') === 'area',
                ],
                [
                    'label' => __('filament.widgets.total_blog_posts'),
                    'data' => $blogPostData,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'fill' => session('stats_chart_type', 'line') === 'area',
                ],
                [
                    'label' => __('filament.widgets.total_reviews'),
                    'data' => $reviewData,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => session('stats_chart_type', 'line') === 'area',
                ],
            ],
            'labels' => $dates,
        ];
    }

    protected function getType(): string
    {
        $chartType = session('stats_chart_type', 'line');

        return match ($chartType) {
            'bar' => 'bar',
            'area' => 'line',
            default => 'line',
        };
    }

    protected function getOptions(): array
    {
        $chartType = session('stats_chart_type', 'line');

        $options = [
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
        ];

        if ($chartType === 'area') {
            $options['elements'] = [
                'line' => [
                    'tension' => 0.4,
                ],
            ];
        }

        return $options;
    }
}
