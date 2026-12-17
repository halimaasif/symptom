<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Medico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root {
            --primary: #155EEF; --primary-dark: #0B2A6F; --primary-light: #EAF1FF;
            --navy: #071B52; --navy-dark: #04143D; --navy-light: #102E75;
            --accent: #00A8E8; --accent-light: #E6F7FF; --white: #FFFFFF;
            --bg-light: #F7FAFF; --text-dark: #172033; --danger: #E5484D;
            --gradient-blue: linear-gradient(135deg, #155EEF 0%, #00A8E8 100%);
        }
        body { background: var(--bg-light); color: var(--text-dark); font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; }
        
        /* Entrance Animation */
        .fade-in { animation: fadeIn 0.8s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .sidebar { min-height: 100vh; background: var(--navy-dark); padding: 30px 20px !important; box-shadow: 8px 0 30px rgba(4, 20, 61, 0.12); }
        .nav-link { color: rgba(255, 255, 255, 0.65); padding: 13px 15px; margin-bottom: 6px; border-radius: 8px; transition: all 0.3s ease; }
        .nav-link:hover, .nav-link.active { color: var(--white); background: var(--primary); padding-left: 25px; }
        
        .glass-card { background: var(--white); border-radius: 22px; box-shadow: 0 10px 30px rgba(7, 27, 82, 0.08); transition: transform 0.3s ease; }
        .glass-card:hover { transform: translateY(-5px); }
        
        .stat-icon { width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; background: var(--primary-light); color: var(--primary); border-radius: 14px; margin: 0 auto 12px; }
        .delete-btn { width: 36px; height: 36px; background: #FFF1F1; color: var(--danger); border: 1px solid #FFD5D5; border-radius: 8px; transition: 0.3s; }
        .delete-btn:hover { background: var(--danger); color: white; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4 class="text-white mb-4 fw-bold"><i class="bi bi-heart-pulse-fill text-info me-2"></i> Admin Panel</h4>
            <nav class="nav flex-column">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}"><i class="bi bi-people"></i> Manage Users</a>
                <hr class="text-white opacity-25 my-2">
                <a href="{{ route('admin.tips') }}" class="nav-link"><i class="bi bi-heart-pulse"></i> Healthy Tips</a>
                <a href="{{ route('admin.hospitals') }}" class="nav-link"><i class="bi bi-hospital"></i> Hospitals Map</a>
                <a href="{{ route('admin.reminders') }}" class="nav-link"><i class="bi bi-alarm"></i> Pill Reminders</a>
                <hr class="text-white opacity-25 my-2">
                <a href="{{ route('symptoms.index') }}" class="nav-link"><i class="bi bi-globe"></i> Visit Website</a>
                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-box-arrow-left me-1"></i> Logout</button>
                </form>
            </nav>
        </div>

        <div class="col-md-10 main-content p-5 fade-in">
            <div class="mb-4">
                <h2 class="fw-bold">Dashboard Overview</h2>
                <p class="text-muted">Welcome back, Halima. Here is your system summary.</p>
            </div>

            <div class="row mb-5">
                <div class="col-md-4">
                    <div class="glass-card p-4 text-center">
                        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                        <h6 class="text-muted">Total Users</h6>
                        <h2 id="counter" class="fw-bold text-primary">0</h2>
                    </div>
                </div>
            </div>

            <div class="glass-card p-4">
                <h4 class="mb-3">Registered Users</h4>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr><th>Name</th><th>Email</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\User::all() as $user)
                            <tr class="table-row">
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <form action="{{ route('admin.deleteUser', $user->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="delete-btn"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Counter Animation
    const target = {{ \App\Models\User::count() }};
    const counter = document.getElementById('counter');
    let count = 0;
    const speed = 50; 

    function updateCounter() {
        if (count < target) {
            count++;
            counter.innerText = count;
            setTimeout(updateCounter, speed);
        }
    }
    updateCounter();

    // Fade effect on table rows
    document.querySelectorAll('.table-row').forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transition = `all 0.5s ease ${index * 0.1}s`;
        setTimeout(() => { row.style.opacity = '1'; }, 100);
    });
</script>
</body>
</html>