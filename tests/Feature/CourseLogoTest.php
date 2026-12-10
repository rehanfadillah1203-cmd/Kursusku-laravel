<?php

namespace Tests\Feature;

use App\Models\Course;
use Tests\TestCase;

class CourseLogoTest extends TestCase
{
    public function test_available_course_names_resolve_to_local_logo_images(): void
    {
        $courses = [
            ['WEB-101', 'Web Dasar', 'html5.svg'],
            ['PHP-101', 'PHP Fundamental', 'php.svg'],
            ['LRV-101', 'Laravel Dasar', 'laravel.svg'],
            ['SQL-101', 'MySQL Dasar', 'mysql.svg'],
            ['UI-101', 'Bootstrap UI', 'bootstrap.svg'],
            ['JS-101', 'JavaScript Dasar', 'javascript.svg'],
            ['AJAX-101', 'jQuery dan Ajax', 'jquery.svg'],
            ['API-101', 'REST API Dasar', 'api.svg'],
            ['DMY-01', 'Kursus Dummy 1', 'course.svg'],
        ];

        foreach ($courses as [$code, $name, $logoFile]) {
            $course = new Course(['code' => $code, 'name' => $name]);
            $html = view('courses._logo', compact('course'))->render();

            $this->assertStringContainsString('images/course-logos/' . $logoFile, $html, $name);
            $this->assertFileExists(public_path('images/course-logos/' . $logoFile));
        }
    }
}
