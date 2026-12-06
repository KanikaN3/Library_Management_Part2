@extends('layouts.app')
@section('title', 'Members')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Members <span class="badge bg-secondary">{{ $members->total() }}</span></h2>
    <a href="{{ route('members.create') }}" class="btn btn-success"><i class="bi bi-person-plus"></i> New member</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="GET" action="{{ route('members.index') }}" class="row g-2 mb-3">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name or member code">
                </div>
            </div>
            <div class="col-md-2 d-grid"><button class="btn btn-success">Search</button></div>
            <div class="col-md-2 d-grid"><a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Reset</a></div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr><th>Code</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th></tr>
                </thead>
                <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td class="text-muted">{{ $member->code }}</td>
                        <td class="fw-semibold">{{ $member->name }}</td>
                        <td>{{ $member->email ?? '-' }}</td>
                        <td>{{ $member->phone ?? '-' }}</td>
                        <td>{{ $member->joined_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No members found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $members->links() }}
    </div>
</div>
@endsection