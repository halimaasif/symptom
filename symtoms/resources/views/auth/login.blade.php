<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medico - Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        :root {
            /* ===== Naya Medical Theme Root ===== */
            --primary: #155EEF;
            --primary-dark: #0B2A6F;
            --navy: #071B52;
            --navy-dark: #04143D;
            --accent: #00A8E8;
            
            /* Mapping variables */
            --royal-blue: #071B52;
            --accent-gold: #00A8E8; /* Cyan/Accent mapped for consistency */
            --deep-black: #04143D;
            --white: #FFFFFF;
            
            --bg-color: var(--royal-blue);
            --surface-color: rgba(7, 27, 82, 0.75);
            --accent-cyan: var(--accent);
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
            display: flex;
            align-items: center;
        }

        .glass-card {
            background: var(--surface-color);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            box-shadow: 0 12px 40px 0 rgba(4, 20, 61, 0.6) !important;
        }

        .custom-input {
            background: rgba(255, 255, 255, 0.04) !important;
            border: 1px solid var(--glass-border) !important;
            color: var(--text-main) !important;
            border-radius: 12px !important;
            padding: 14px 20px;
            transition: all 0.3s ease;
        }

        .custom-input::placeholder {
            color: rgba(255, 255, 255, 0.35) !important;
        }

        .custom-input:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 20px rgba(0, 168, 232, 0.25) !important;
        }

        .action-btn {
            background: linear-gradient(135deg, var(--accent), var(--primary));
            color: var(--white) !important;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            padding: 14px;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            box-shadow: 0 0 20px rgba(0, 168, 232, 0.4);
            transform: translateY(-2px);
            filter: brightness(1.1);
        }
        
        /* Helper utility overrides */
        .text-info {
            color: var(--accent) !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="glass-card p-5">
                    <div class="text-center mb-4">
                        <h2 style="font-weight: 700; color: var(--white);"><i class="bi bi-heart-pulse-fill text-info me-2"></i>Medico Login</h2>
                        <p class="text-muted small">Enter your credentials to access the diagnostic engine</p>
                    </div>

                    <form action="/login" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="text-white-50 small mb-2">Username / Name</label>
                            <input type="text" name="name" class="form-control custom-input" placeholder="Enter username" required value="{{ old('name') }}">
                            @error('name')
                                <span class="text-danger small d-block mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="text-white-50 small mb-2">Password</label>
                            <input type="password" name="password" class="form-control custom-input" placeholder="Enter password" required>
                        </div>

                        <button type="submit" class="btn action-btn w-100 mb-3">Login</button>
                    </form>

                    <div class="text-center">
                        <p class="text-muted small m-0">Don't have an account? <a href="/register" class="text-info text-decoration-none fw-semibold">Register here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>