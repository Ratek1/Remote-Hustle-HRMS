<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Blog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BlogPostsChart extends ChartWidget
{
    protected ?string $heading = 'Blog Posts Created (Monthly)';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $currentYear = now()->year;

        // SQLite-compatible query using strftime('%m', ...) to get month
        $blogsByMonth = Blog::selectRaw("CAST(strftime('%m', created_at) AS INTEGER) as month, COUNT(*) as count")
            ->whereRaw("strftime('%Y', created_at) = ?", [$currentYear])
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        $labels = [];
        $data = [];

        for ($month = 1; $month <= 12; $month++) {
            $labels[] = Carbon::create()->month($month)->format('M');
            $data[] = $blogsByMonth[$month] ?? 0;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Blog Posts Created',
                    'data' => $data,
                    'backgroundColor' => '#36A2EB',
                    'borderColor' => '#1D4ED8',
                    'borderWidth' => 2,
                    'hoverBackgroundColor' => '#60A5FA',
                ],
            ],
        ];
    }
}