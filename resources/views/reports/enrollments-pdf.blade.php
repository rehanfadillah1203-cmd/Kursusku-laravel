<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Enrollment - KursusKu Pisang Pride</title>
    <style>
        @page { margin: 28px 32px 50px 32px; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #2B2106;
        }

        .header {
            border-bottom: 3px solid #FFD93D;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header h1 { font-size: 17px; margin: 0 0 3px; }
        .header .sub { margin: 0; color: #78612A; font-size: 10px; }

        .meta { width: 100%; margin-bottom: 10px; border-collapse: collapse; }
        .meta td { border: none; padding: 2px 0; font-size: 10px; color: #78612A; }
        .meta .right { text-align: right; }

        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.data th {
            background: #2B2106;
            color: #FFD93D;
            text-align: left;
            padding: 6px 5px;
            font-size: 10px;
        }
        table.data td {
            border-bottom: 1px solid #EADFB4;
            padding: 5px;
            vertical-align: top;
            word-wrap: break-word;
        }
        table.data tr:nth-child(even) td { background: #FFFBEA; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }

        .col-no { width: 4%; }
        .col-name { width: 20%; }
        .col-email { width: 24%; }
        .col-course { width: 28%; }
        .col-status { width: 12%; }
        .col-date { width: 12%; }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            background: #FFD93D;
            color: #2B2106;
            font-size: 9px;
        }

        .empty { text-align: center; color: #78612A; padding: 16px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Enrollment</h1>
        <p class="sub">KursusKu Pisang Pride</p>
    </div>

    <table class="meta">
        <tr>
            <td>Dicetak: {{ now()->format('d/m/Y H:i') }}</td>
            <td class="right">Total: {{ $enrollments->count() }} data</td>
        </tr>
        <tr>
            <td>Oleh: {{ auth()->user()->name ?? '-' }}</td>
            <td></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="col-no">#</th>
                <th class="col-name">Participant</th>
                <th class="col-email">Email</th>
                <th class="col-course">Course</th>
                <th class="col-status">Status</th>
                <th class="col-date">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($enrollments as $e)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $e->participant->name }}</td>
                    <td>{{ $e->participant->email }}</td>
                    <td>{{ $e->course->code }} - {{ $e->course->name }}</td>
                    <td><span class="badge">{{ $e->status }}</span></td>
                    <td>{{ $e->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">Belum ada data enrollment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->get_font("DejaVu Sans", "normal");
            $pdf->page_text(32, $pdf->get_height() - 32, "KursusKu Pisang Pride", $font, 8, [0.47, 0.38, 0.16]);
            $pdf->page_text($pdf->get_width() - 100, $pdf->get_height() - 32, "Halaman {PAGE_NUM} dari {PAGE_COUNT}", $font, 8, [0.47, 0.38, 0.16]);
        }
    </script>
</body>
</html>