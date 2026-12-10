<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AnalyticsDashboard;

class AnalyticsController extends Controller
{
    public function index(Request $request, AnalyticsDashboard $dashboard)
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        return view('analytics.index', $dashboard->forPeriod(
            $request->input('from'),
            $request->input('to')
        ));
    }
}