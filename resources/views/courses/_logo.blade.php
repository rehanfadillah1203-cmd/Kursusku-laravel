@php
    $courseDescription = strtolower($course->code . ' ' . $course->name);
    $logos = [
        ['pattern' => '/laravel/', 'file' => 'laravel.svg'],
        ['pattern' => '/bootstrap/', 'file' => 'bootstrap.svg'],
        ['pattern' => '/php/', 'file' => 'php.svg'],
        ['pattern' => '/javascript|(^|[^a-z])js([^a-z]|$)/', 'file' => 'javascript.svg'],
        ['pattern' => '/jquery|ajax/', 'file' => 'jquery.svg'],
        ['pattern' => '/mysql|(^|[^a-z])sql([^a-z]|$)/', 'file' => 'mysql.svg'],
        ['pattern' => '/rest\s*api|(^|[^a-z])api([^a-z]|$)/', 'file' => 'api.svg'],
        ['pattern' => '/web|html|css/', 'file' => 'html5.svg'],
    ];
    $logoFile = 'course.svg';

    foreach ($logos as $logo) {
        if (preg_match($logo['pattern'], $courseDescription)) {
            $logoFile = $logo['file'];
            break;
        }
    }

    $colorVariant = abs(crc32($course->code)) % 6;
@endphp
<div class="course-logo course-logo--{{ $colorVariant }}">
    <img class="course-logo__image"
         src="{{ asset('images/course-logos/' . $logoFile) }}"
         alt="Logo kursus {{ $course->name }}" width="40" height="40" loading="lazy">
</div>
