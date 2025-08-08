<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DNZ Library | Authentication</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="auth-container floating">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">
                <i class="fas fa-book-open"></i>
            </div>
            <h2>DNZ Islamic Library</h2>
            <p>Access your digital library account</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Tabs -->
        <div class="modern-tabs">
            <button class="tab-link active" data-tab="login">
                <i class="fas fa-sign-in-alt"></i><span>Login</span>
            </button>
            <button class="tab-link" data-tab="register">
                <i class="fas fa-user-plus"></i><span>Register</span>
            </button>
            </div>

        <div class="auth-body">
            <!-- Login Form -->
            <div id="login-form" class="auth-form" style="display: block;">
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <div class="input-icon-container">
                            <i class="fas fa-envelope icon-primary"></i>
                            <input type="email" name="email" class="form-control" placeholder="Email address" required autofocus>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-icon-container">
                            <i class="fas fa-lock icon-primary"></i>
                            <input type="password" id="login-password" name="password" class="form-control" placeholder="Password" required>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('login-password', this)"></i>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <div class="form-check">
                            <input type="checkbox" id="remember-me" class="form-check-input">
                            <label for="remember-me" class="form-check-label">Remember me</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i><span style="margin-left: 0.5rem;">Login</span>
                    </button>
                </form>
            </div>

            <!-- Register Form -->
            <div id="register-form" class="auth-form" style="display: none;">
                <form method="POST" action="/register">
                    @csrf
                    <div class="form-group">
                        <div class="input-icon-container">
                            <i class="fas fa-user icon-primary"></i>
                            <input type="text" name="name" class="form-control" placeholder="Full name" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-icon-container">
                            <i class="fas fa-envelope icon-primary"></i>
                            <input type="email" name="email" class="form-control" placeholder="Email address" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-icon-container">
                            <i class="fas fa-lock icon-primary"></i>
                            <input type="password" id="register-password" name="password" class="form-control" placeholder="Password" required>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('register-password', this)"></i>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar"></div>
                            <small class="strength-text">Password strength</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-icon-container">
                            <i class="fas fa-lock icon-primary"></i>
                            <input type="password" id="register-confirm-password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('register-confirm-password', this)"></i>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i><span style="margin-left: 0.5rem;">Create Account</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Switch between login and register tabs
     document.querySelectorAll('.tab-link').forEach(button => {
    button.addEventListener('click', () => {
      const tab = button.dataset.tab;

      // Update active button styling
      document.querySelectorAll('.tab-link').forEach(btn => {
        btn.classList.remove('active');
      });
      button.classList.add('active');

      // Show/hide forms
      if (tab === 'login') {
        document.getElementById('login-form').style.display = 'block';
        document.getElementById('register-form').style.display = 'none';
      } else {
        document.getElementById('login-form').style.display = 'none';
        document.getElementById('register-form').style.display = 'block';
      }
    });
  });

    // Password visibility toggle
    function togglePassword(id, icon) {
        const input = document.getElementById(id);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Password strength indicator
    document.getElementById('register-password')?.addEventListener('input', function (e) {
        const strengthBar = document.querySelector('.strength-bar');
        const strengthText = document.querySelector('.strength-text');
        const password = e.target.value;
        let strength = 0;

        if (password.length > 0) strength += 1;
        if (password.length >= 8) strength += 1;
        if (/[A-Z]/.test(password)) strength += 1;
        if (/[0-9]/.test(password)) strength += 1;
        if (/[^A-Za-z0-9]/.test(password)) strength += 1;

        const width = (strength / 5) * 100;
        strengthBar.style.width = width + '%';

        if (strength <= 1) {
            strengthBar.style.backgroundColor = '#ef4444';
            strengthText.textContent = 'Weak';
        } else if (strength <= 3) {
            strengthBar.style.backgroundColor = '#f59e0b';
            strengthText.textContent = 'Medium';
        } else {
            strengthBar.style.backgroundColor = '#10b981';
            strengthText.textContent = 'Strong';
        }
    });
</script>

</body>
</html>
