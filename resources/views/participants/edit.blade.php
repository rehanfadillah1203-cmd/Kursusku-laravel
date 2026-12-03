@extends('layouts.app')

@section('title', 'Edit Participant - KursusKu Pisang Pride')

@section('content')
@if ($errors->any())
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>Terdapat kesalahan pada formulir:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm form-card">
            <div class="card-header form-card-header">
                <h1 class="h4 mb-0">Edit Participant</h1>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('participants.update', $participant) }}"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label d-block">Foto Saat Ini</label>
                        <img src="{{ $participant->photo_url }}" alt="Foto {{ $participant->name }}"
                             width="96" height="96" class="rounded-circle" style="object-fit:cover">
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $participant->name) }}"
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $participant->email) }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">No. HP <span class="text-danger">*</span></label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $participant->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="photo" class="form-label">Ganti Foto</label>
                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp"
                               class="form-control @error('photo') is-invalid @enderror">
                        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">JPG, JPEG, PNG, atau WEBP, maksimal 2 MB. Kosongkan jika tidak diganti.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary w-50">Batal</a>
                        <button class="btn btn-success w-50" type="submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection