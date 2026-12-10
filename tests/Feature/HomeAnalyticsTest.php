<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AnalyticsDashboard;
use Mockery;
use Tests\TestCase;

class HomeAnalyticsTest extends TestCase
{
    public function test_analytics_dashboard_is_hidden_from_visitors(): void
    {
        $dashboard = Mockery::mock(AnalyticsDashboard::class);
        $dashboard->shouldNotReceive('forPeriod');
        $this->app->instance(AnalyticsDashboard::class, $dashboard);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Dashboard Analytics');
    }

    public function test_staff_can_see_analytics_dashboard_on_homepage(): void
    {
        $dashboard = Mockery::mock(AnalyticsDashboard::class);
        $dashboard->shouldReceive('forPeriod')
            ->once()
            ->with(null, null)
            ->andReturn([
                'stats' => [
                    'courses' => 3,
                    'open_courses' => 2,
                    'participants' => 4,
                    'enrollments' => 5,
                    'enrollments_period' => 1,
                    'users' => 1,
                ],
                'from' => '2026-06-01',
                'to' => '2026-12-10',
                'courseLabels' => ['WEB-01'],
                'courseData' => [1],
                'statusLabels' => ['open'],
                'statusData' => [2],
                'monthLabels' => ['Dec 2026'],
                'monthData' => [1],
            ]);
        $this->app->instance(AnalyticsDashboard::class, $dashboard);

        $this->actingAs(new User(['role' => 'admin']))
            ->get('/')
            ->assertOk()
            ->assertSee('Dashboard Analytics')
            ->assertSee('Total Course');
    }
}
