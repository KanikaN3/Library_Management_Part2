<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">ISBN <span class="text-danger">*</span></label>
        <input type="text" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}"
               class="form-control @error('isbn') is-invalid @enderror">
        @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Category <span class="text-danger">*</span></label>
        <select name="category" class="form-select @error('category') is-invalid @enderror">
            <option value="">Choose...</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $book->category ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}"
               class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Author <span class="text-danger">*</span></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}"
                   class="form-control @error('author') is-invalid @enderror">
            @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-md-3">
        <label class="form-label">Year <span class="text-danger">*</span></label>
        <input type="number" name="year" value="{{ old('year', $book->year ?? '') }}"
               class="form-control @error('year') is-invalid @enderror">
        @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Copies <span class="text-danger">*</span></label>
        <input type="number" name="copies" min="0" value="{{ old('copies', $book->copies ?? '') }}"
               class="form-control @error('copies') is-invalid @enderror">
        @error('copies') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Shelf</label>
        <input type="text" name="shelf" value="{{ old('shelf', $book->shelf ?? '') }}"
               class="form-control @error('shelf') is-invalid @enderror">
        @error('shelf') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Save</button>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>