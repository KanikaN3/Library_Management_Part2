@extends('layouts.app')
@section('title', 'Books')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Books <span class="badge bg-secondary">{{ $books->total() }}</span></h2>
    <a href="{{ route('books.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> New book</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="GET" action="{{ route('books.index') }}" class="row g-2 mb-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by title or author">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">All categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid"><button class="btn btn-success">Filter</button></div>
            <div class="col-md-2 d-grid"><a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Reset</a></div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ISBN</th>
                        <th>Title / Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Copies</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td class="text-muted">{{ $book->isbn }}</td>
                        <td>
                            <div class="fw-semibold">{{ $book->title }}</div>
                            <small class="text-muted">{{ $book->author }}</small>
                        </td>
                        <td><span class="badge text-bg-light border">{{ $book->category }}</span></td>
                        <td>{{ $book->year }}</td>
                        <td>
                            @if ($book->copies > 0)
                                <span class="badge bg-success">{{ $book->copies }} {{ Str::plural('copy', $book->copies) }}</span>
                            @else
                                <span class="badge bg-danger">No copies</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-action="{{ route('books.destroy', $book) }}"
                                    data-title="{{ $book->title }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No books found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $books->links() }}
    </div>
</div>

<!-- Delete pop-up -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle text-danger"></i> Delete book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Delete <strong id="deleteTitle"></strong>? Its borrowings are deleted too. This cannot be undone.
            </div>
            <div class="modal-footer">
                <form method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    this.querySelector('form').action = button.dataset.action;
    this.querySelector('#deleteTitle').textContent = button.dataset.title;
});
</script>
@endsection