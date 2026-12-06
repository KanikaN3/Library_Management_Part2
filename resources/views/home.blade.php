@extends('layouts.app')

@section('content')
<div class="p-5 bg-white rounded shadow-sm">
    <h1 class="fw-semibold">Welcome to RUPP Library</h1>
    <p class="lead text-muted">Manage books, members and borrowings.</p>
    <a href="{{ route('books.index') }}" class="btn btn-success">Browse books</a>
    <a href="{{ route('members.index') }}" class="btn btn-outline-success">View members</a>
</div>
@endsection