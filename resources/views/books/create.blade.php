@extends('layouts.layout')

@section('title', 'Add Book')
@section('page-title', 'Add New Book')

@section('content')
    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col">
                <label>ISBN</label>
                <input type="text" name="isbn" class="form-control" required>
            </div>
            <div class="col">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="c@extends('layouts.layout')

@section('title', 'Add Book')
@section('page-title', 'Add New Book')

@section('content')
<div class="card p-4">
    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" class="form-control" required>
            </div>
            <div class="col">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Author</label>
                <input type="text" name="author" class="form-control" required>
            </div>
            <div class="col">
                <label class="form-label">Publisher</label>
                <input type="text" name="publisher" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Year</label>
                <input type="number" name="year" class="form-control" required>
            </div>
            <div class="col">
                <label class="form-label">Genre</label>
                <input type="text" name="genre" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Shelf No</label>
                <input type="text" name="shelf_no" class="form-control" required>
            </div>
            <div class="col">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="available">Available</option>
                    <option value="borrowed">Borrowed</option>
                    <option value="reserved">Reserved</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Add Book
        </button>
    </form>
</div>
@endsection
ol">
                <label>Author</label>
                <input type="text" name="author" class="form-control" required>
            </div>
            <div class="col">
                <label>Publisher</label>
                <input type="text" name="publisher" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label>Year</label>
                <input type="number" name="year" class="form-control" required>
            </div>
            <div class="col">
                <label>Genre</label>
                <input type="text" name="genre" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label>Shelf No</label>
                <input type="text" name="shelf_no" class="form-control" required>
            </div>
            <div class="col">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="available">Available</option>
                    <option value="borrowed">Borrowed</option>
                    <option value="reserved">Reserved</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Add Book</button>
    </form>
@endsection
