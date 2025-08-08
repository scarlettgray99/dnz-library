@extends('layouts.layout')

@section('title', 'Library Dashboard')
@section('page-title', 'Library Overview')

@section('content')
<div class="dashboard">
    <div class="stats-grid">
        <div class="stat-card floating-element">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <h5>Total Books</h5>
            <h2>{{ $totalBooks }}</h2>
        </div>
        
        <div class="stat-card floating-element" style="animation-delay: 0.2s">
            <div class="stat-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <h5>Available Books</h5>
            <h2>{{ $availableBooks }}</h2>
        </div>
        
        <div class="stat-card floating-element" style="animation-delay: 0.4s">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <h5>Total Members</h5>
            <h2>{{ $totalMembers }}</h2>
        </div>
        
        <div class="stat-card floating-element" style="animation-delay: 0.6s">
            <div class="stat-icon">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <h5>Checked Out</h5>
            <h2>{{ $checkedOut }}</h2>
        </div>
    </div>

    <h2 class="section-title">
        <i class="fas fa-bookmark"></i> Library Sections
    </h2>
    
    <div class="genres-grid">
        @forelse($genres as $genre)
            <div class="genre-card">
                <h6>{{ $genre->genre ?? 'Uncategorized' }}</h6>
                <span class="genre-badge">{{ $genre->count }} books</span>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h4>No genres found</h4>
                <p>Start by adding books to your library</p>
            </div>
        @endforelse
    </div>
</div>

<script>
    // Add hover effect to cards
    document.querySelectorAll('.stat-card, .genre-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);
        });
    });
</script>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush