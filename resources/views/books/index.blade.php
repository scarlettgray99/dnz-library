@extends('layouts.layout')

@section('title', 'Manage Books')
@section('page-title', 'Books List')

@section('content')
<div class="container-fluid">
    <!-- Action Bar -->
    <div class="action-bar">
        <div class="action-bar-content">
            <div class="action-bar-left">
                <a href="{{ route('books.create') }}" class="btn btn-add-book">
                    <i class="fas fa-plus"></i>
                    <span>Add New Book</span>
                </a>
            </div>
            
            <div class="action-bar-right">
                <form method="GET" action="{{ route('books.index') }}" class="book-filters">
                    <div class="filter-group">
                        <div class="search-box">
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="search-input" placeholder="Search books...">
                            <button type="submit" class="btn btn-search" aria-label="Search">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        
                        <select name="genre" class="genre-select">
                            <option value="">All Genres</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                                    {{ $genre }}
                                </option>
                            @endforeach
                        </select>
                        
                        <button type="submit" class="btn btn-apply-filter">
                            <i class="fas fa-filter"></i>
                            <span>Apply</span>
                        </button>
                        
                        <a href="{{ route('books.index') }}" class="btn btn-reset" title="Reset filters">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Status Message -->
    @if(session('success'))
        <div class="alert-toast">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close">&times;</button>
        </div>
    @endif

    <!-- Books Table -->
    <div class="books-table-container">
        <div class="table-header">
            <h3 class="table-title">Library Collection</h3>
            <div class="table-actions">
                <span class="table-count">{{ $books->total() }} books</span>
                <button class="btn btn-table-action" id="refresh-table">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="books-table">
                <thead>
                    <tr>
                        <th class="sortable" data-sort="title">
                            <span>Title</span>
                            <i class="fas fa-sort"></i>
                        </th>
                        <th class="sortable" data-sort="author">
                            <span>Author</span>
                            <i class="fas fa-sort"></i>
                        </th>
                        <th>Publisher</th>
                        <th class="sortable" data-sort="year">
                            <span>Year</span>
                            <i class="fas fa-sort"></i>
                        </th>
                        <th>Genre</th>
                        <th>Shelf</th>
                        <th class="sortable" data-sort="status">
                            <span>Status</span>
                            <i class="fas fa-sort"></i>
                        </th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td>
                                <div class="book-title">
                                    <span>{{ $book->title }}</span>
                                    @if($book->status == 'borrowed')
                                        <span class="borrowed-badge">Borrowed</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->publisher }}</td>
                            <td>{{ $book->year }}</td>
                            <td>
                                <span class="genre-tag">{{ $book->genre }}</span>
                            </td>
                            <td>
                                <span class="shelf-badge">{{ $book->shelf_no }}</span>
                            </td>
                            <td>
                                <span class="status-badge status-{{ $book->status }}">
                                    <i class="fas fa-{{ $book->status == 'available' ? 'check-circle' : ($book->status == 'borrowed' ? 'exchange-alt' : 'times-circle') }}"></i>
                                    <span>{{ ucfirst($book->status) }}</span>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('books.edit', $book->id) }}" class="btn-action btn-edit" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty-state">
                                    <i class="fas fa-book-open"></i>
                                    <h4>No books found</h4>
                                    <p>Try adjusting your search or add a new book</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

              <!-- Pagination -->
        @if($books->hasPages())
        <div class="table-footer d-flex justify-between align-items-center mt-3 flex-wrap gap-3">
            <div class="text-muted">
                Showing {{ $books->firstItem() }} to {{ $books->lastItem() }} of {{ $books->total() }} entries
            </div>
            <div class="pagination-container">
                {{ $books->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/managebooks.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush

@section('scripts')
<script>
    // Sortable table functionality
    document.querySelectorAll('.sortable').forEach(header => {
        header.addEventListener('click', () => {
            const sortField = header.dataset.sort;
            const currentUrl = new URL(window.location.href);
            let sortDirection = 'asc';
            
            // Check if already sorted by this field
            if (currentUrl.searchParams.get('sort') === sortField) {
                sortDirection = currentUrl.searchParams.get('direction') === 'asc' ? 'desc' : 'asc';
            }
            
            currentUrl.searchParams.set('sort', sortField);
            currentUrl.searchParams.set('direction', sortDirection);
            window.location.href = currentUrl.toString();
        });
    });

    // Refresh table button
    document.getElementById('refresh-table').addEventListener('click', () => {
        window.location.reload();
    });

    // Close alert toast
    document.querySelector('.btn-close')?.addEventListener('click', function() {
        this.closest('.alert-toast').style.display = 'none';
    });

    // Add animation to pagination links
    document.querySelectorAll('.pagination-container a').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelector('.books-table-container').style.opacity = '0.7';
            setTimeout(() => {
                window.location.href = link.href;
            }, 300);
        });
    });
</script>
@endsection