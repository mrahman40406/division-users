@extends('layouts.app')

@section('title', $division->name)

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active text-truncate" style="max-width: 50vw;">{{ $division->name }}</li>
        </ol>
    </nav>

    <div class="page-header">
        <div class="min-w-0">
            <h1 class="h3 mb-1 text-break">{{ $division->name }}</h1>
            <p class="text-muted mb-0 small">Division এর সব user</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('users.create', ['division' => $division->id]) }}" class="btn btn-success btn-mobile-block">
                + Add User
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        {{-- Desktop table --}}
        <div class="card-body p-0 user-table-wrap">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 table-app">
                    <thead class="table-primary">
                        <tr>
                            <th style="width: 55px;">No</th>
                            <th>Name</th>
                            <th>User ID</th>
                            <th>Remarks</th>
                            <th style="min-width: 150px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="text-break">{{ $user->name }}</td>
                                <td><code class="text-break">{{ $user->user_id }}</code></td>
                                <td class="text-break small">{{ $user->remarks ?: '—' }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                                            onsubmit="return confirm('Delete user \"{{ $user->name }}\"?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    এই division এ এখনো কোনো user নেই।
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile card list --}}
        <div class="user-cards">
            @forelse ($users as $index => $user)
                <div class="division-card-item">
                    <span class="badge text-bg-light text-dark mb-1">#{{ $index + 1 }}</span>
                    <p class="mb-1 fw-semibold text-break">{{ $user->name }}</p>
                    <p class="mb-1 small text-muted">User ID: <code>{{ $user->user_id }}</code></p>
                    @if ($user->remarks)
                        <p class="mb-0 small"><span class="text-muted">Remarks:</span> {{ $user->remarks }}</p>
                    @endif
                    <div class="card-actions mt-2">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-primary">Edit</a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                            onsubmit="return confirm('Delete user \"{{ $user->name }}\"?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted py-4 mb-0 px-3">
                    এই division এ এখনো কোনো user নেই।
                </p>
            @endforelse
        </div>
    </div>

    <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-3 w-100 w-sm-auto">&larr; Back to Home</a>
@endsection
