<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Enrollment</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #2B2106; }
        h1 { font-size: 16px; margin-bottom: 2px; }
        p { margin: 0 0 10px; color: #78612A; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #2B2106; color: #FFD93D; text-align: left; padding: 6px; }
        td { border-bottom: 1px solid #EADFB4; padding: 6px; }
        tr:nth-child(even) td { background: #FFFBEA; }
    </style>
</head>
<body>
    <h1>Laporan Enrollment - KursusKu Pisang Pride</h1>
    <p>Dicetak: {{ now()->format('d/m/Y H:i') }} | Total: {{ $enrollments->count() }} data</p>

    <table>
        <thead>
            <tr><th>#</th><th>Participant</th><th>Email</th><th>Course</th><th>Status</th><th>Tanggal</th></tr>
        </thead>
        <tbody>
            @foreach ($enrollments as $e)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $e->participant->name }}</td>
                    <td>{{ $e->participant->email }}</td>
                    <td>{{ $e->course->code }} - {{ $e->course->name }}</td>
                    <td>{{ $e->status }}</td>
                    <td>{{ $e->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>