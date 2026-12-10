<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peserta</title>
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
    <h1>Laporan Peserta - KursusKu Pisang Pride</h1>
    <p>Dicetak: {{ now()->format('d/m/Y H:i') }} | Total: {{ $participants->count() }} data</p>

    <table>
        <thead>
            <tr><th>#</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Jumlah Enrollment</th></tr>
        </thead>
        <tbody>
            @foreach ($participants as $participant)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->email }}</td>
                    <td>{{ $participant->phone }}</td>
                    <td>{{ $participant->enrollments_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
