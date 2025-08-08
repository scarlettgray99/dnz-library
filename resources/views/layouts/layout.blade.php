<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DNZ Islamic Library Management System')</title>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @stack('styles')
</head>
<body class="light-mode">
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <h4><i class="fas fa-book-open me-2"></i>DNZ Islamic Library</h4>
            <a href="{{ route('dashboard') }}" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="{{ route('books.index') }}"><i class="fas fa-book"></i> Manage Books</a>
            <a href="{{ route('members') }}"><i class="fas fa-users"></i> Manage Members</a>
            <a href="{{ route('borrows.index') }}"><i class="fas fa-clipboard-list"></i> Borrow Logs</a>
            <a href="{{ route('books.search') }}"><i class="fas fa-search"></i> Search</a>
            <a href="{{ route('logout') }}"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header with Theme Toggle -->
            <div class="header">
                <h1 class="page-title">@yield('page-title')</h1>
                <button id="toggle-theme" class="theme-toggle">
                    <i class="fas fa-moon"></i>
                </button>
            </div>

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Theme Toggle Script -->
    <script>
        // Apply saved theme on page load
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.body.classList.add(`${savedTheme}-mode`);
        updateThemeIcon(savedTheme);

        // Toggle theme on button click
        document.getElementById('toggle-theme').addEventListener('click', function () {
            const currentTheme = document.body.classList.contains('light-mode') ? 'light' : 'dark';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';

            document.body.classList.remove(`${currentTheme}-mode`);
            document.body.classList.add(`${newTheme}-mode`);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });

        function updateThemeIcon(theme) {
            const icon = document.querySelector('#toggle-theme i');
            if (theme === 'light') {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
            } else {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }
        }
    </script>

    @stack('scripts')
</body>
</html>