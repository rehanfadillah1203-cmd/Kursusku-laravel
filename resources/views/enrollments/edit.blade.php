@extends('layouts.app')

@section('title', 'Edit Enrollment - KursusKu Pisang Pride')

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
                <h1 class="h4 mb-0">Edit Enrollment</h1>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('enrollments.update', $enrollment) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Participant</label>
                        <input type="text" class="form-control" disabled
                               value="{{ $enrollment->participant->name }} ({{ $enrollment->participant->email }})">
                    </div>

                    <div class="mb-3">
                        <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                        <select id="course_id" name="course_id"
                                class="form-select @error('course_id') is-invalid @enderror">
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}"
                                    @selected(old('course_id', $enrollment->course_id) == $course->id)>
                                    {{ $course->code }} - {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select id="status" name="status"
                                class="form-select @error('status') is-invalid @enderror">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}"
                                    @selected(old('status', $enrollment->status) == $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary w-50">Batal</a>
                        <button class="btn btn-success w-50" type="submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection