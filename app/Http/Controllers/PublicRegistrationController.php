<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PublicRegistrationController extends Controller
{
    public function create()
    {
        // Tampilkan semua course (open, closed, draft) di dropdown
        $courses = Course::orderBy('name')->get();

        return view('registration.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // Hanya course berstatus open yang boleh didaftar
            'course_id' => ['required', Rule::exists('courses', 'id')->where('status', 'open')],
            'name'      => ['required', 'string', 'min:3', 'max:100'],
            'email'     => ['required', 'email', 'max:120'],
            'phone'     => ['required', 'string', 'max:20'],
            'photo'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'course_id.required' => 'Course wajib dipilih.',
            'course_id.exists'   => 'Course tidak tersedia atau sudah ditutup.',
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'phone.required'     => 'No. HP wajib diisi.',
            'photo.image'        => 'File harus berupa gambar.',
            'photo.mimes'        => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto maksimal 2 MB.',
        ]);

        $participant = Participant::where('email', $data['email'])->first();

        // Tolak pendaftaran ganda ke course yang sama
        if ($participant && Enrollment::where('participant_id', $participant->id)
                ->where('course_id', $data['course_id'])->exists()) {
            return back()->withInput()
                ->withErrors(['course_id' => 'Email ini sudah terdaftar pada course tersebut.']);
        }

        DB::transaction(function () use ($request, $data, &$participant) {
            // Email baru -> peserta baru, email lama -> peserta lama dipakai
            $participant ??= new Participant(['email' => $data['email']]);
            $participant->name  = $data['name'];
            $participant->phone = $data['phone'];

            if ($request->hasFile('photo')) {
                if ($participant->photo) {
                    Storage::disk('public')->delete($participant->photo);
                }
                $participant->photo = $request->file('photo')->store('participants', 'public');
            }

            $participant->save();

            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id'      => $data['course_id'],
                'status'         => 'registered',
            ]);
        });

        return redirect()->route('registration.create')
            ->with('success', 'Pendaftaran berhasil. Terima kasih, ' . $participant->name . '!')
            ->with('photo_url', $participant->photo ? asset('storage/' . $participant->photo) : null);
    }
}