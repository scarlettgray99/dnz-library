@extends('layouts.layout')

@section('content')
<div class="container">
    <h2 class="mb-4">📖 Advanced Search</h2>

    <form method="GET" action="{{ route('books.search') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Search by title, author, or ISBN..." value="{{ request('search') }}">
        </div>

        <div class="col-md-2">
            <select name="genre" class="form-select">
                <option value="all">All Genres</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>{{ $genre }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="all">All Books</option>
                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="sort" class="form-select">
                <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Title</option>
                <option value="author" {{ request('sort') == 'author' ? 'selected' : '' }}>Author</option>
                <option value="year" {{ request('sort') == 'year' ? 'selected' : '' }}>Year</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-outline-primary w-100">Search</button>
        </div>
    </form>

    <h5 class="mb-3">Search Results ({{ $books->count() }} books)</h5>

    @forelse($books as $book)
        <div class="border rounded p-3 mb-3 d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $book->title }}</strong><br>
                <small>by {{ $book->author }}</small><br>
                <small>ISBN: {{ $book->isbn }} 📅 {{ $book->year }}</small>
            </div>
            <div class="text-end">
                <span class="badge bg-secondary">{{ $book->genre }}</span><br>
                @if($book->status === 'available')
                    <span class="badge bg-success mt-1">Available</span>
                @else
                    <span class="badge bg-danger mt-1">Borrowed</span>
                @endif
            </div>
        </div>
    @empty
        <p>No books found.</p>
    @endforelse

<div class="d-flex justify-content-center mt-4">
    <div class="pagination-sm">
        {{ $books->appends(request()->query())->links() }}
    </div>
</div>

</div>
@endsection
