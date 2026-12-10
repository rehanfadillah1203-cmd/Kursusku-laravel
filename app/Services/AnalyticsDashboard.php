<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsDashboard
{
    public function forPeriod(?string $fromValue, ?string $toValue): array
    {
        $from = $fromValue
            ? Carbon::parse($fromValue)->startOfDay()
            : now()->subMonths(5)->startOfMonth();
        $to = $toValue
            ? Carbon::parse($toValue)->endOfDay()
            : now()->endOfDay();

        $stats = [
            'courses'            => Course::count(),
            'open_courses'       => Course::where('status', 'open')->count(),
            'participants'       => Participant::count(),
            'enrollments'        => Enrollment::count(),
            'enrollments_period' => Enrollment::whereBetween('created_at', [$from, $to])->count(),
            'users'              => User::count(),
        ];

        $perCourse = Course::withCount([
            'enrollments' => fn ($query) => $query->whereBetween('created_at', [$from, $to]),
        ])
            ->orderByDesc('enrollments_count')
            ->take(8)
            ->get(['id', 'code', 'name']);

        $byStatus = Course::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $raw = Enrollment::whereBetween('created_at', [$from, $to])
            ->get(['created_at'])
            ->groupBy(fn ($enrollment) => $enrollment->created_at->format('Y-m'))
            ->map->count();

        $monthLabels = [];
        $monthData = [];
        $cursor = $from->copy()->startOfMonth();
        while ($cursor <= $to) {
            $monthLabels[] = $cursor->format('M Y');
            $monthData[] = $raw[$cursor->format('Y-m')] ?? 0;
            $cursor->addMonth();
        }

        return [
            'stats'        => $stats,
            'from'         => $from->format('Y-m-d'),
            'to'           => $to->format('Y-m-d'),
            'courseLabels' => $perCourse->pluck('code'),
            'courseData'   => $perCourse->pluck('enrollments_count'),
            'statusLabels' => $byStatus->keys(),
            'statusData'   => $byStatus->values(),
            'monthLabels'  => $monthLabels,
            'monthData'    => $monthData,
        ];
    }
}
