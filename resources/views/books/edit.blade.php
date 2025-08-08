@extends('layouts.layout')

@section('title', 'Edit Book')
@section('page-title', 'Edit Book Details')

@section('content')
    <form method="POST" action="{{ route('books.update', $book->id) }}" class="bg-white p-4 shadow-sm rounded" style="max-width: 600px;">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>ISBN</label>
            <input type="text" name="isbn" class="form-control" value="{{ $book->isbn }}" required>
        </div>

        <div class="mb-3">
            <label>Book Title</label>
            <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
        </div>

        <div class="mb-3">
            <label>Author</label>
            <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
        </div>

        <div class="mb-3">
            <label>Publisher</label>
            <input type="text" name="publisher" class="form-control" value="{{ $book->publisher }}" required>
        </div>

        <div class="mb-3">
            <label>Year</label>
            <input type="number" name="year" class="form-control" value="{{ $book->year }}" required>
        </div>

        <div class="mb-3">
            <label>Genre</label>
            <input type="text" name="genre" class="form-control" value="{{ $book->genre }}" required>
        </div>

        <div class="mb-3">
            <label>Shelf No</label>
            <input type="text" name="shelf_no" class="form-control" value="{{ $book->shelf_no }}" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="available" {{ $book->status == 'available' ? 'selected' : '' }}>Available</option>
                <option value="borrowed" {{ $book->status == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                <option value="archived" {{ $book->status == 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Book</button>
    </form>
@endsection
