@extends('layouts.layout')

@section('content')
<div class="container">
    <h2>📚 Borrow a Book</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('borrows.store') }}" class="row mb-4">
        @csrf
        <div class="col-md-5">
            <label>Select Member:</label>
            <select name="user_id" class="form-control" required>
                <option value="">-- Choose Member --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <label>Select Book:</label>
            <select name="book_id" class="form-control" required>
                <option value="">-- Choose Book --</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}">{{ $book->title }} (ISBN: {{ $book->isbn }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 mt-4">
            <button class="btn btn-primary w-100 mt-2">Checkout</button>
        </div>
    </form>

    <hr>

    <h4>📦 Current Checkouts</h4>
    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th>Member</th>
                <th>Book</th>
                <th>Borrowed</th>
                <th>Due</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($checkouts as $item)
                <tr>
                    <td>{{ $item->user_name }}</td>
                    <td>{{ $item->book_title }}</td>
                    <td>{{ $item->borrow_date }}</td>
                    <td>{{ $item->due_date }}</td>
                    <td>
                        @if(\Carbon\Carbon::parse($item->due_date)->isPast())
                            <span class="badge bg-danger">Overdue</span>
                        @else
                            <span class="badge bg-success">On Time</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('borrows.return', $item->id) }}">
                            @csrf
                            <button onclick="return confirm('Return this book?')" class="btn btn-sm btn-success">Return</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No active checkouts.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h4>📌 Overdue Books</h4>
    @if($overdues->count() > 0)
        <ul>
            @foreach($overdues as $item)
                <li>{{ $item->user_name }} - <strong>{{ $item->book_title }}</strong> (Due: {{ $item->due_date }})</li>
            @endforeach
        </ul>
    @else
        <p>No overdue books.</p>
    @endif
</div>
@endsection
