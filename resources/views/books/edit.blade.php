@extends('layouts.app')
@section('title', 'Edit book')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white"><h4 class="mb-0"><i class="bi bi-pencil"></i> Edit book</h4></div>
            <div class="card-body">
                <form method="POST" action="{{ route('books.update', $book) }}">
                    @csrf
                    @method('PUT')
                    @include('books._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection