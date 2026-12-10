<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function coursesCsv(Request $request)
    {
        $courses = $this->coursesQuery($request)->get();
        $rows = $courses->map(fn ($course) => [
            $course->code,
            $course->name,
            $course->description,
            $course->fee,
            $course->quota,
            $course->start_date?->format('Y-m-d'),
            $course->status,
            $course->enrollments_count,
        ])->all();

        AuditLog::record('export', null, 'Export CSV kursus (' . count($rows) . ' baris)');

        return $this->csv('courses-' . now()->format('Ymd-His') . '.csv',
            ['Kode', 'Nama Kursus', 'Deskripsi', 'Biaya', 'Kuota', 'Tanggal Mulai', 'Status', 'Jumlah Enrollment'], $rows);
    }

    public function coursesPdf(Request $request)
    {
        $courses = $this->coursesQuery($request)->get();

        AuditLog::record('export', null, 'Export PDF kursus (' . $courses->count() . ' baris)');

        return Pdf::loadView('reports.courses-pdf', ['courses' => $courses])
            ->setPaper('a4', 'landscape')
            ->download('courses-' . now()->format('Ymd-His') . '.pdf');
    }

    public function participantsCsv()
    {
        $participants = Participant::withCount('enrollments')->orderBy('name')->get();
        $rows = $participants->map(fn ($participant) => [
            $participant->name,
            $participant->email,
            $participant->phone,
            $participant->enrollments_count,
        ])->all();

        AuditLog::record('export', null, 'Export CSV peserta (' . count($rows) . ' baris)');

        return $this->csv('participants-' . now()->format('Ymd-His') . '.csv',
            ['Nama', 'Email', 'No. HP', 'Jumlah Enrollment'], $rows);
    }

    public function participantsPdf()
    {
        $participants = Participant::withCount('enrollments')->orderBy('name')->get();

        AuditLog::record('export', null, 'Export PDF peserta (' . $participants->count() . ' baris)');

        return Pdf::loadView('reports.participants-pdf', ['participants' => $participants])
            ->setPaper('a4', 'landscape')
            ->download('participants-' . now()->format('Ymd-His') . '.pdf');
    }

    public function enrollmentsCsv()
    {
        $rows = Enrollment::with(['participant', 'course'])->orderBy('id')->get()
            ->map(fn ($e) => [
                $e->id,
                $e->participant->name,
                $e->participant->email,
                $e->course->code,
                $e->course->name,
                $e->status,
                $e->created_at->format('Y-m-d H:i:s'),
            ])->all();

        AuditLog::record('export', null, 'Export CSV enrollment (' . count($rows) . ' baris)');

        return $this->csv('enrollments-' . now()->format('Ymd-His') . '.csv',
            ['ID', 'Participant', 'Email', 'Kode Course', 'Nama Course', 'Status', 'Tanggal'], $rows);
    }

    public function enrollmentsPdf()
    {
        $enrollments = Enrollment::with(['participant', 'course'])->orderBy('id')->get();

        AuditLog::record('export', null, 'Export PDF enrollment (' . $enrollments->count() . ' baris)');

        return Pdf::loadView('reports.enrollments-pdf', ['enrollments' => $enrollments])
            ->setPaper('a4', 'landscape')
            ->download('enrollments-' . now()->format('Ymd-His') . '.pdf');
    }

    public function auditCsv()
    {
        $rows = AuditLog::with('user')->latest()->get()
            ->map(fn ($l) => [
                $l->created_at->format('Y-m-d H:i:s'),
                $l->user?->name ?? 'Pengunjung/sistem',
                $l->action,
                $l->model ? $l->model . ' #' . $l->model_id : '',
                $l->description,
                $l->ip_address,
            ])->all();

        AuditLog::record('export', null, 'Export CSV audit log (' . count($rows) . ' baris)');

        return $this->csv('audit-log-' . now()->format('Ymd-His') . '.csv',
            ['Waktu', 'Pengguna', 'Aksi', 'Objek', 'Deskripsi', 'IP'], $rows);
    }

    private function csv(string $filename, array $header, array $rows)
    {
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
        fputcsv($handle, $header, ';');  // pemisah titik koma untuk Excel regional Indonesia
        foreach ($rows as $row) {
            fputcsv($handle, array_map(fn ($v) => $this->safe($v), $row), ';');
        }
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // Cegah CSV injection: sel yang diawali = + - @ diberi tanda kutip
    private function safe($value)
    {
        return is_string($value) && preg_match('/^[=+\-@]/', $value) ? "'" . $value : $value;
    }

    private function coursesQuery(Request $request)
    {
        $searchValue = $request->query('q');
        $search = is_string($searchValue) ? trim($searchValue) : '';
        $status = $request->query('status');
        $allowedStatuses = ['open', 'closed', 'draft'];

        return Course::query()
            ->withCount('enrollments')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(is_string($status) && in_array($status, $allowedStatuses, true),
                fn ($query) => $query->where('status', $status))
            ->orderBy('name');
    }
}