<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    private const STATUSES = ['registered', 'completed', 'cancelled'];

    public function index(): View
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    public function create(): View
    {
        $participants = Participant::orderBy('name')->get();
        $courses = Course::where('status', 'open')->orderBy('name')->get();

        return view('enrollments.create', compact('participants', 'courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(
                    fn ($query) => $query->where('participant_id', $request->participant_id)
                ),
            ],
        ], [
            'course_id.unique' => 'Participant ini sudah terdaftar pada course tersebut.',
        ]);

        Enrollment::create([
            'participant_id' => $validated['participant_id'],
            'course_id' => $validated['course_id'],
            'status' => 'registered',
        ]);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil disimpan.');
    }

    public function edit(Enrollment $enrollment): View
    {
        $enrollment->load(['participant', 'course']);
        $courses = Course::orderBy('name')->get();
        $statuses = self::STATUSES;

        return view('enrollments.edit', compact('enrollment', 'courses', 'statuses'));
    }

    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $data = $request->validate([
            'course_id' => ['required', Rule::exists('courses', 'id')],
            'status' => ['required', Rule::in(self::STATUSES)],
        ], [
            'course_id.required' => 'Course wajib dipilih.',
            'course_id.exists' => 'Course tidak ditemukan.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);

        $duplicate = Enrollment::where('participant_id', $enrollment->participant_id)
            ->where('course_id', $data['course_id'])
            ->where('id', '!=', $enrollment->id)
            ->exists();

        if ($duplicate) {
            return back()->withInput()
                ->withErrors(['course_id' => 'Participant ini sudah terdaftar pada course tersebut.']);
        }

        $enrollment->update($data);

        return redirect()->route('enrollments.index')
            ->with('success', 'Data enrollment berhasil diperbarui.');
    }

    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil dihapus.');
    }
}