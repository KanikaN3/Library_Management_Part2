@extends('layouts.app')
@section('title', $book->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white"><h4 class="mb-0">{{ $book->title }}</h4></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">ISBN</dt>      <dd class="col-sm-9">{{ $book->isbn }}</dd>
                    <dt class="col-sm-3">Author</dt>    <dd class="col-sm-9">{{ $book->author }}</dd>
                    <dt class="col-sm-3">Category</dt>  <dd class="col-sm-9">{{ $book->category }}</dd>
                    <dt class="col-sm-3">Year</dt>      <dd class="col-sm-9">{{ $book->year }}</dd>
                    <dt class="col-sm-3">Copies</dt>    <dd class="col-sm-9">{{ $book->copies }}</dd>
                    <dt class="col-sm-3">Shelf</dt>     <dd class="col-sm-9">{{ $book->shelf ?? '-' }}</dd>
                    <dt class="col-sm-3">Borrowings</dt><dd class="col-sm-9">{{ $book->borrowings()->count() }}</dd>
                </dl>
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
                <a href="{{ route('books.index') }}" class="btn btn-link">Back to list</a>
            </div>
        </div>
    </div>
</div>
@endsection