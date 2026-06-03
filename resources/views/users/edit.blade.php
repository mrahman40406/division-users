@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('divisions.show', $divisionUser->division_id) }}">{{ $divisionUser->division->name }}</a>
            </li>
            <li class="breadcrumb-item active">Edit User</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-7 col-xl-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h1 class="h4 mb-0">Edit User</h1>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.update', $divisionUser) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="division_id" class="form-label">Division</label>
                            <select name="division_id" id="division_id"
                                class="form-select form-select-lg @error('division_id') is-invalid @enderror" required>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}"
                                        @selected(old('division_id', $divisionUser->division_id) == $division->id)>
                                        {{ $division->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('division_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name"
                                class="form-control form-control-lg @error('name') is-invalid @enderror"
                                value="{{ old('name', $divisionUser->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="user_id" class="form-label">User ID</label>
                            <input type="text" name="user_id" id="user_id"
                                class="form-control form-control-lg @error('user_id') is-invalid @enderror"
                                value="{{ old('user_id', $divisionUser->user_id) }}" required>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="remarks" class="form-label">Remarks</label>
                            <textarea name="remarks" id="remarks" rows="3"
                                class="form-control @error('remarks') is-invalid @enderror"
                                placeholder="কিছু লিখুন (optional)">{{ old('remarks', $divisionUser->remarks) }}</textarea>
                            @error('remarks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-actions-mobile">
                            <button type="submit" class="btn btn-primary btn-lg">Update User</button>
                            <a href="{{ route('divisions.show', $divisionUser->division_id) }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
