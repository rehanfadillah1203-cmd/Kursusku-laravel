<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Dashboard Analytics</h1>
    <form method="GET" action="{{ $filterAction }}" class="d-flex flex-wrap gap-2 align-items-center">
        <label class="small text-muted">Periode</label>
        <input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm w-auto">
        <span>s/d</span>
        <input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm w-auto">
        <button class="btn btn-sm btn-success">Terapkan</button>
        <a href="{{ $filterAction }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    </form>
</div>

@if ($errors->any())
    <div class="alert alert-warning">{{ $errors->first() }}</div>
@endif

<div class="row g-3 mb-4">
    @foreach ([
        ['Total Course', $stats['courses']],
        ['Course Open', $stats['open_courses']],
        ['Participant', $stats['participants']],
        ['Total Enrollment', $stats['enrollments']],
        ['Enrollment Periode', $stats['enrollments_period']],
        ['Pengguna Staff', $stats['users']],
    ] as [$label, $value])
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm form-card h-100">
                <div class="card-body text-center">
                    <div class="small text-muted">{{ $label }}</div>
                    <div class="display-6 fw-bold">{{ $value }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm form-card">
            <div class="card-header form-card-header"><h2 class="h6 mb-0">Enrollment per Course</h2></div>
            <div class="card-body"><div style="height:300px"><canvas id="chartCourse"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm form-card">
            <div class="card-header form-card-header"><h2 class="h6 mb-0">Status Course</h2></div>
            <div class="card-body"><div style="height:300px"><canvas id="chartStatus"></canvas></div></div>
        </div>
    </div>
    <div class="col-12">
        <div class="card shadow-sm form-card">
            <div class="card-header form-card-header"><h2 class="h6 mb-0">Tren Enrollment per Bulan</h2></div>
            <div class="card-body"><div style="height:300px"><canvas id="chartMonth"></canvas></div></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@php
    $chartData = [
        'courseLabels' => $courseLabels,
        'courseData' => $courseData,
        'statusLabels' => $statusLabels,
        'statusData' => $statusData,
        'monthLabels' => $monthLabels,
        'monthData' => $monthData,
    ];
@endphp
<script type="application/json" id="analytics-chart-data">@json($chartData)</script>
<script>
    const palette = ['#FFD93D', '#2B2106', '#F2B705', '#78612A', '#FFF3B0', '#B45309', '#EADFB4', '#4A3708'];
    const chartData = JSON.parse(document.getElementById('analytics-chart-data').textContent);

    new Chart(document.getElementById('chartCourse'), {
        type: 'bar',
        data: {
            labels: chartData.courseLabels,
            datasets: [{ label: 'Jumlah enrollment', data: chartData.courseData, backgroundColor: '#FFD93D', borderColor: '#2B2106', borderWidth: 1 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: chartData.statusLabels,
            datasets: [{ data: chartData.statusData, backgroundColor: palette }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('chartMonth'), {
        type: 'line',
        data: {
            labels: chartData.monthLabels,
            datasets: [{ label: 'Enrollment', data: chartData.monthData, borderColor: '#F2B705', backgroundColor: 'rgba(255,217,61,.3)', fill: true, tension: 0.3 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
</script>
