<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsDashboard;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, AnalyticsDashboard $dashboard)
    {
        $siteName = 'KursusKu Pisang Pride';

        $featured = [
            [
                'code' => 'WEB-01',
                'name' => 'Web Dasar',
                'description' => 'Belajar struktur HTML dan CSS dasar.',
            ],
            [
                'code' => 'PHP-01',
                'name' => 'PHP Dasar',
                'description' => 'Belajar variabel, function, form, dan logika PHP.',
            ],
            [
                'code' => 'LAR-01',
                'name' => 'Laravel Fundamental',
                'description' => 'Belajar route, controller, Blade, dan MVC.',
            ],
            [
                'code' => 'UI-01',
                'name' => 'UI Web Dasar',
                'description' => 'Belajar prinsip tampilan web yang rapi.',
            ],
        ];

        $user = $request->user();
        $isStaff = $user && ($user->isAdmin() || $user->isOperator());
        $data = compact('siteName', 'featured', 'isStaff');

        if ($isStaff) {
            $request->validate([
                'from' => ['nullable', 'date'],
                'to'   => ['nullable', 'date', 'after_or_equal:from'],
            ]);

            $data += $dashboard->forPeriod(
                $request->input('from'),
                $request->input('to')
            );
        }

        return view('home', $data);
    }
}