<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function index()
    {
        $participants = Participant::withCount('enrollments')->orderBy('name')->paginate(10);

        return view('participants.index', compact('participants'));
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150',
                        Rule::unique('participants', 'email')->ignore($participant->id)],
            'phone' => ['required', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'email.unique' => 'Email ini sudah dipakai participant lain.',
            'photo.image'  => 'File harus berupa gambar.',
            'photo.mimes'  => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'    => 'Ukuran foto maksimal 2 MB.',
        ]);

        $participant->name  = $data['name'];
        $participant->email = $data['email'];
        $participant->phone = $data['phone'];

        if ($request->hasFile('photo')) {
            if ($participant->photo) {
                Storage::disk('public')->delete($participant->photo);
            }
            $participant->photo = $request->file('photo')->store('participants', 'public');
        }

        $participant->save();

        return redirect()->route('participants.index')
            ->with('success', 'Data participant berhasil diperbarui.');
    }

    public function destroy(Participant $participant)
    {
        if ($participant->photo) {
            Storage::disk('public')->delete($participant->photo);
        }
        $participant->delete();

        return back()->with('success', 'Peserta berhasil dihapus.');
    }
}