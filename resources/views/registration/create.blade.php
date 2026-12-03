@extends('layouts.app')

@section('title', 'Pendaftaran Kursus - KursusKu Pisang Pride')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-3">
                @if (session('photo_url'))
                    <img src="{{ session('photo_url') }}" alt="Foto peserta"
                         style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:2px solid #fff;">
                @endif
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <div class="card shadow-sm form-card">
            <div class="card-header form-card-header"><h1 class="h4 mb-0">Pendaftaran Kursus</h1></div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                        <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                            <option value="">-- Pilih Course --</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected(old('course_id', request('course')) == $course->id)>
                                    {{ $course->code }} - {{ $course->name }} ({{ ucfirst($course->status) }})
                                </option>
                            @endforeach
                        </select>
                        @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">No. HP <span class="text-danger">*</span></label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="photo" class="form-label">Foto Participant</label>
                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp"
                               class="form-control @error('photo') is-invalid @enderror">
                        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">JPG, JPEG, PNG, atau WEBP, maksimal 2 MB. Boleh dikosongkan.</div>
                    </div>

                    <button class="btn btn-success w-100" type="submit">Daftar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection