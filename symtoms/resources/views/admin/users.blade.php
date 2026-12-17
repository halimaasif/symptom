<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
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
            padding: 40px 0;
        }

        .glass-container {
            background: var(--surface-color);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            box-shadow: 0 12px 40px 0 rgba(4, 20, 61, 0.6);
            padding: 30px;
        }

        .header-title {
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--text-main) 40%, var(--accent-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .table-custom {
            color: var(--text-main);
            vertical-align: middle;
        }

        .table-custom th {
            background: rgba(4, 20, 61, 0.9);
            color: var(--accent-gold);
            border-bottom: 2px solid var(--glass-border);
            font-weight: 600;
            padding: 15px;
        }

        .table-custom td {
            background: transparent;
            color: var(--text-muted);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px;
        }

        .table-custom tbody tr:hover {
            background: rgba(0, 168, 232, 0.05);
            transition: all 0.3s ease;
        }

        .badge-role-admin {
            background: linear-gradient(135deg, #155EEF 0%, #00A8E8 100%);
            color: var(--white);
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
        }

        .badge-role-user {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
        }

        .badge-role-pharmacy {
            background: linear-gradient(135deg, #071B52 0%, #155EEF 100%);
            border: 1px solid var(--glass-border);
            color: var(--white);
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
        }

        .btn-neon-danger {
            background: rgba(229, 72, 77, 0.1);
            color: var(--accent-danger);
            border: 1px solid rgba(229, 72, 77, 0.4);
            border-radius: 10px;
            padding: 6px 14px;
            transition: all 0.3s ease;
        }

        .btn-neon-danger:hover {
            background: var(--accent-danger);
            color: var(--white);
            box-shadow: 0 0 15px rgba(229, 72, 77, 0.5);
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-main);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 10px 20px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: var(--accent-gold);
            color: var(--white);
            border-color: var(--accent-gold);
            box-shadow: 0 0 15px rgba(0, 168, 232, 0.4);
        }

        .text-info { color: var(--accent-gold) !important; }
    </style>
</head>
<body>

    <div class="container">
        <div class="row mb-4 align-items-center">
            <div class="col-md-6">
                <h2 class="header-title"><i class="fa-solid fa-users-gear me-2 text-info"></i> Manage Registered Users</h2>
                <p class="text-muted mb-0">System ke tamam active users ki list aur unke roles.</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="{{ url('/admin/dashboard') }}" class="btn-back">
                    <i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show glass-container py-3 mb-4 text-white" role="alert" style="border-left: 4px solid var(--accent-gold);">
                <i class="fa-solid fa-circle-check me-2 text-info"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="glass-container">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td class="fw-semibold text-white">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? 'N/A' }}</td>
                            <td>
                                @if($user->role == 'admin')
                                    <span class="badge-role-admin"><i class="fa-solid fa-shield-halved me-1"></i> Admin</span>
                                @elseif($user->role == 'pharmacy')
                                    <span class="badge-role-pharmacy"><i class="fa-solid fa-pills me-1"></i> Pharmacy</span>
                                @else
                                    <span class="badge-role-user"><i class="fa-solid fa-user me-1"></i> User</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at ? $user->created_at->format('d M, Y') : 'N/A' }}</td>
                            <td class="text-center">
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.deleteUser', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-neon-danger btn-sm">
                                            <i class="fa-solid fa-trash-can"></i> Delete
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small fst-italic">Current Admin</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No user found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>