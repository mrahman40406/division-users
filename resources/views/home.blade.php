@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="h3 mb-1">Home</h1>
            <p class="text-muted mb-0 small">Division list থেকে user দেখুন বা নতুন যোগ করুন</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('users.create') }}" class="btn btn-success btn-mobile-block">
                + Create New User
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-3 mb-md-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Add New Division</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('divisions.store') }}" method="POST" class="row g-2">
                @csrf
                <div class="col-12 col-sm-8">
                    <input type="text" name="name" id="division_name"
                        class="form-control form-control-lg @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" required placeholder="Division name (e.g. Barishal)">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 col-sm-4">
                    <button type="submit" class="btn btn-primary btn-lg w-100">Add Division</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="h5 mb-0">Division List</h2>
            <span class="badge text-bg-secondary">{{ $divisions->count() }} total</span>
        </div>

        {{-- Desktop / tablet table --}}
        <div class="card-body p-0 division-table-wrap">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 table-app">
                    <thead class="table-primary">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Division Name</th>
                            <th style="width: 80px;">Users</th>
                            <th style="min-width: 180px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($divisions as $index => $division)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ route('divisions.show', $division) }}" class="fw-semibold text-decoration-none">
                                        {{ $division->name }}
                                    </a>
                                </td>
                                <td>{{ $division->users_count }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('divisions.show', $division) }}" class="btn btn-sm btn-outline-primary">
                                            View Users
                                        </a>
                                        <form action="{{ route('divisions.destroy', $division) }}" method="POST"
                                            onsubmit="return confirm('Delete \"{{ $division->name }}\"? All users in this division will also be deleted.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    কোনো division নেই। উপরে নতুন division যোগ করুন।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile card list --}}
        <div class="division-cards">
            @forelse ($divisions as $index => $division)
                <div class="division-card-item">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <span class="badge text-bg-light text-dark mb-1">#{{ $index + 1 }}</span>
                            <h3 class="h6 mb-0">
                                <a href="{{ route('divisions.show', $division) }}" class="text-decoration-none">
                                    {{ $division->name }}
                                </a>
                            </h3>
                            <p class="text-muted small mb-0">{{ $division->users_count }} users</p>
                        </div>
                    </div>
                    <div class="card-actions">
                        <a href="{{ route('divisions.show', $division) }}" class="btn btn-outline-primary">
                            View Users
                        </a>
                        <form action="{{ route('divisions.destroy', $division) }}" method="POST"
                            onsubmit="return confirm('Delete \"{{ $division->name }}\"? All users in this division will also be deleted.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted py-4 mb-0 px-3">
                    কোনো division নেই। উপরে নতুন division যোগ করুন।
                </p>
            @endforelse
        </div>
    </div>
@endsection
