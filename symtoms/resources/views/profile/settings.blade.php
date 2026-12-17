<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medico - Profile Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* ===== Naya Medical Theme Root ===== */
            --primary: #155EEF;
            --primary-dark: #0B2A6F;
            --navy: #071B52;
            --navy-dark: #04143D;
            --accent: #00A8E8;
            
            /* Mapping with your existing variables */
            --royal-blue: #071B52;
            --accent-gold: #00A8E8; /* Cyan/Accent mapped for compatibility */
            --deep-black: #04143D;
            --white: #FFFFFF;
            
            --bg-color: var(--royal-blue);
            --surface-color: rgba(7, 27, 82, 0.75);
            --accent-purple: var(--accent);
            --accent-cyan: var(--accent);
            --accent-danger: #E5484D;
            --text-main: var(--white);
            --text-muted: #94a3b8;
            --glass-border: rgba(0, 168, 232, 0.25);
        }

        body {
            background-color: var(--bg-color);
            background-image: 
                radial-gradient(at 5% 15%, rgba(0, 168, 232, 0.15) 0px, transparent 45%),
                radial-gradient(at 95% 85%, rgba(4, 20, 61, 0.8) 0px, transparent 45%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            min-height: 100vh;
        }

        .profile-menu-item { transition: all 0.2s ease; }
        .profile-menu-item:hover {
            background: rgba(0, 168, 232, 0.1) !important;
            color: var(--accent) !important;
            transform: translateX(4px);
        }
        
        .navbar-profile-toggle:hover {
            box-shadow: 0 0 15px rgba(0, 168, 232, 0.4);
            transform: scale(1.05);
        }

        /* Form Controls Custom Overrides */
        .form-control:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 20px rgba(0, 168, 232, 0.25) !important;
        }

        /* Utility color overrides to match the new medical theme */
        .text-info {
            color: var(--accent) !important;
        }
        .btn-info {
            background: linear-gradient(135deg, var(--accent), var(--primary)) !important;
            border: none !important;
            color: var(--white) !important;
            font-weight: 600;
        }
        .btn-info:hover {
            filter: brightness(1.1);
        }
        .bg-info {
            background-color: var(--accent) !important;
        }

        .glass-panel {
            background: var(--surface-color);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            box-shadow: 0 12px 40px 0 rgba(4, 20, 61, 0.6);
        }
    </style>
</head>
<body>

    <!-- NAVBAR WITH LIGHT/DARK THEME TOGGLE & PROFILE DROPDOWN -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top py-3" style="background: rgba(4, 20, 61, 0.85); backdrop-filter: blur(15px); border-bottom: 1px solid var(--glass-border);">
        <div class="container">
            <a class="navbar-brand font-weight-bold d-flex align-items-center" href="/symptom-checker" style="font-weight: 700; color: var(--white);">
                <i class="bi bi-heart-pulse-fill text-info me-2"></i> Medico
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-3">
                    <!-- Theme Toggle Button -->
                    <li class="nav-item">
                        <button id="themeToggleBtn" class="btn btn-sm btn-outline-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; border-color: var(--glass-border);" title="Toggle Theme">
                            <i class="bi bi-sun-fill text-info" id="themeIcon"></i>
                        </button>
                    </li>

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link text-white bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center p-0 navbar-profile-toggle" 
                               href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 42px; height: 42px; border: 1px solid var(--accent-cyan); transition: all 0.3s ease;">
                                <i class="bi bi-person-fill text-info fs-5"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end mt-2 p-3" aria-labelledby="profileDropdown" style="background: rgba(7, 27, 82, 0.95); backdrop-filter: blur(20px); border: 1px solid var(--glass-border); border-radius: 20px; min-width: 260px; box-shadow: 0 15px 35px rgba(4, 20, 61, 0.8);">
                                <div class="text-center py-2 px-1 mb-2 border-bottom border-secondary border-opacity-25">
                                    <div class=" bg-opacity-10 text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px; border: 1px dashed var(--accent-cyan);">
                                        <i class="bi bi-person-badge-fill fs-4"></i>
                                    </div>
                                    <h6 class="text-white m-0 font-weight-bold">{{ Auth::user()->name }}</h6>
                                    <span class="text-muted d-block mt-1 text-truncate" style="font-size: 0.78rem;"><i class="bi bi-envelope me-1"></i>{{ Auth::user()->email }}</span>
                                </div>
                                <li class="my-1">
                                    <a class="dropdown-item text-light rounded-3 py-2 small d-flex align-items-center gap-2 profile-menu-item" href="{{ route('profile.settings') }}">
                                        <i class="bi bi-sliders text-info"></i> Profile Settings
                                    </a>
                                </li>
                                <li class="my-1">
                                    <a class="dropdown-item text-light rounded-3 py-2 small d-flex align-items-center gap-2 profile-menu-item" href="/symptom-checker">
                                        <i class="bi bi-chat-left-text text-info"></i> Symptom Checker
                                    </a>
                                </li>
                                <hr class="border-secondary border-opacity-25 my-2">
                                <li class="mt-1">
                                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm w-100 rounded-pill py-2 d-flex align-items-center justify-content-center gap-2" style="font-weight: 500;">
                                            <i class="bi bi-box-arrow-right"></i> Logout Account
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card text-white shadow-lg glass-panel">
                    <div class="card-header border-secondary border-opacity-25 py-3" style="background: transparent;">
                        <h5 class="m-0 text-info d-flex align-items-center gap-2">
                            <i class="bi bi-sliders"></i> Profile Settings
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="#" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label text-dark small fw-bold">Account Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white bg-opacity-5 border-secondary border-opacity-25 text-muted" style="border-color: var(--glass-border) !important;"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control bg-white bg-opacity-5 text-dark" style="border-color: var(--glass-border) !important;" value="{{ $user->name }}">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white bg-opacity-5 border-secondary border-opacity-25 text-muted" style="border-color: var(--glass-border) !important;"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control bg-white bg-opacity-5 text-muted" style="border-color: var(--glass-border) !important;" value="{{ $user->email }}" disabled>
                                </div>
                                <div class="form-text text-muted" style="font-size: 0.75rem;">Email change karne ke liye admin se rabta karein.</div>
                            </div>
                            <button type="submit" class="btn btn-info w-100 rounded-pill py-2 shadow">
                                <i class="bi bi-check-circle me-1"></i> Save Changes
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Page load hote hi theme apply karo taake white flash na aaye
    (function() {
        const savedTheme = localStorage.getItem('medico_theme') || 'dark';
        if (savedTheme === 'light') {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    })();
        // Optional Theme Toggle Script functionality
        const toggleBtn = document.getElementById('themeToggleBtn');
        const themeIcon = document.getElementById('themeIcon');
        
        toggleBtn?.addEventListener('click', () => {
            // Aap yahan light/dark switch logic ya class toggle add kar sakti hain
            themeIcon.classList.toggle('bi-sun-fill');
            themeIcon.classList.toggle('bi-moon-fill');
        });
    </script>
</body>
</html>