<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kursus</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #2B2106; }
        h1 { font-size: 16px; margin-bottom: 2px; }
        p { margin: 0 0 10px; color: #78612A; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #2B2106; color: #FFD93D; text-align: left; padding: 6px; }
        td { border-bottom: 1px solid #EADFB4; padding: 6px; }
        tr:nth-child(even) td { background: #FFFBEA; }
    </style>
</head>
<body>
    <h1>Laporan Kursus - KursusKu Pisang Pride</h1>
    <p>Dicetak: {{ now()->format('d/m/Y H:i') }} | Total: {{ $courses->count() }} data</p>

    <table>
        <thead>
            <tr>
                <th>Kode</th><th>Nama Kursus</th><th>Deskripsi</th><th>Biaya</th>
                <th>Kuota</th><th>Mulai</th><th>Status</th><th>Enrollment</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($courses as $course)
                <tr>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                    <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                    <td>{{ $course->quota }}</td>
                    <td>{{ $course->start_date?->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($course->status) }}</td>
                    <td>{{ $course->enrollments_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
