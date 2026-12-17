```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Active Users - Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* =========================================
           MEDICAL WEBSITE THEME
           Royal Blue + Navy + White
        ========================================= */

        :root {
            --primary: #155EEF;
            --primary-dark: #0B2A6F;
            --primary-light: #EAF1FF;

            --navy: #071B52;
            --navy-dark: #04143D;
            --navy-light: #102E75;

            --accent: #00A8E8;
            --accent-light: #E6F7FF;

            --white: #FFFFFF;
            --bg-light: #F7FAFF;
            --bg-blue: #EEF5FF;
            --section-blue: #E4F3FC;

            --text-dark: #172033;
            --text: #344054;
            --text-light: #667085;
            --text-white: #FFFFFF;

            --border: #D9E2F2;
            --border-light: #E9EEF7;

            --card-bg: #FFFFFF;
            --card-shadow: 0 10px 30px rgba(7, 27, 82, 0.08);

            --btn-primary: #155EEF;
            --btn-hover: #0B46C1;

            --success: #22A06B;
            --danger: #E5484D;
            --warning: #F5A623;

            --gradient-primary: linear-gradient(
                135deg,
                #071B52 0%,
                #155EEF 100%
            );

            --gradient-blue: linear-gradient(
                135deg,
                #155EEF 0%,
                #00A8E8 100%
            );

            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 22px;
            --radius-xl: 30px;
        }


        /* =========================================
           BODY
        ========================================= */

        body {
            background: var(--bg-light);
            color: var(--text-dark);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            padding: 40px 0;
        }


        /* =========================================
           PAGE HEADER
        ========================================= */

        h2 {
            color: var(--navy);
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        h2 .fa-signal {
            color: var(--success) !important;
        }

        .page-description {
            color: var(--text-light);
        }


        /* =========================================
           GLASS / CARD CONTAINER
        ========================================= */

        .glass-container {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }


        /* =========================================
           TABLE
        ========================================= */

        .table-custom {
            color: var(--text);
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table-custom thead th {
            background: var(--navy);
            color: var(--white);
            padding: 16px 15px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .table-custom thead th:first-child {
            border-radius: 10px 0 0 10px;
        }

        .table-custom thead th:last-child {
            border-radius: 0 10px 10px 0;
        }

        .table-custom tbody td {
            background: var(--white);
            color: var(--text);
            padding: 17px 15px;
            border-bottom: 1px solid var(--border-light);
        }

        .table-custom tbody tr {
            transition: all 0.2s ease;
        }

        .table-custom tbody tr:hover td {
            background: var(--primary-light);
        }

        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }


        /* =========================================
           USER NAME
        ========================================= */

        .user-name {
            color: var(--navy);
            font-weight: 600;
        }


        /* =========================================
           EMAIL
        ========================================= */

        .user-email {
            color: var(--text);
        }


        /* =========================================
           ROLE BADGE
        ========================================= */

        .role-badge {
            background: var(--primary-light);
            color: var(--primary-dark);
            border: 1px solid rgba(21, 94, 239, 0.15);
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
        }


        /* =========================================
           IP ADDRESS
        ========================================= */

        .ip-address {
            background: var(--bg-blue);
            color: var(--primary-dark);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 5px 9px;
            font-size: 13px;
        }


        /* =========================================
           ACTIVE STATUS
        ========================================= */

        .active-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--success);
            font-weight: 600;
        }

        .active-dot {
            width: 8px;
            height: 8px;
            background: var(--success);
            border-radius: 50%;
            box-shadow: 0 0 0 4px rgba(34, 160, 107, 0.12);
        }


        /* =========================================
           BACK BUTTON
        ========================================= */

        .btn-back {
            display: inline-flex;
            align-items: center;
            background: var(--white);
            color: var(--primary-dark);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 9px 20px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(7, 27, 82, 0.05);
        }

        .btn-back:hover {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(21, 94, 239, 0.25);
        }


        /* =========================================
           EMPTY STATE
        ========================================= */

        .empty-state {
            padding: 50px 20px !important;
            color: var(--text-light) !important;
        }

        .empty-icon {
            font-size: 40px;
            color: var(--primary-light);
            margin-bottom: 12px;
        }


        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 768px) {

            body {
                padding: 20px 0;
            }

            .glass-container {
                padding: 15px;
                border-radius: var(--radius-md);
            }

            h2 {
                font-size: 22px;
            }

            .btn-back {
                margin-top: 15px;
            }

            .table-custom thead th,
            .table-custom tbody td {
                padding: 12px 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="row mb-4 align-items-center">

        <div class="col-md-7">

            <h2>
                <i class="fa-solid fa-signal text-success me-2"></i>
                Currently Active Users
            </h2>

            <p class="page-description mb-0">
                Wo users jo is waqt system mein logged in hain.
            </p>

        </div>

        <div class="col-md-5 text-md-end">

            <a href="{{ url('/admin/dashboard') }}" class="btn-back">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Dashboard
            </a>

        </div>

    </div>


    <!-- USERS TABLE -->
    <div class="glass-container">

        <div class="table-responsive">

            <table class="table table-custom">

                <thead>

                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>IP Address</th>
                        <th>Last Activity Time</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($activeUsers as $session)

                    <tr>

                        <td class="user-name">
                            {{ $session->name }}
                        </td>

                        <td class="user-email">
                            {{ $session->email }}
                        </td>

                        <td>
                            <span class="role-badge">
                                {{ ucfirst($session->role) }}
                            </span>
                        </td>

                        <td>
                            <code class="ip-address">
                                {{ $session->ip_address ?? 'N/A' }}
                            </code>
                        </td>

                        <td>
                            <span class="active-status">
                                <span class="active-dot"></span>

                                {{ \Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() }}
                            </span>
                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center empty-state">

                            <div class="empty-icon">
                                <i class="fa-solid fa-user-clock"></i>
                            </div>

                            Currently, no users are active.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
```
