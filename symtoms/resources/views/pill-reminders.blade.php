<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pill Reminder - Medico</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #155EEF;
            --royal-blue: #071B52;
            --deep-black: #04143D;
            --accent-gold: #00A8E8;
            --accent-cyan: #00A8E8;
            --white: #FFFFFF;
            --bg-color: var(--royal-blue);
            --surface-color: rgba(7, 27, 82, 0.75);
            --text-main: var(--white);
            --text-muted: #94a3b8;
            --glass-border: rgba(0, 168, 232, 0.25);
            --input-bg: rgba(255, 255, 255, 0.05);
            --item-bg: rgba(255, 255, 255, 0.04);
            --navbar-bg: rgba(4, 20, 61, 0.85);
            --dropdown-bg: rgba(7, 27, 82, 0.95);
        }

        [data-theme="light"] {
            --royal-blue: #f8fafc;
            --deep-black: #f1f5f9;
            --white: #0f172a;
            --surface-color: rgba(255, 255, 255, 0.85);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --glass-border: rgba(15, 23, 42, 0.15);
            --input-bg: rgba(0, 0, 0, 0.03);
            --item-bg: rgba(0, 0, 0, 0.02);
            --navbar-bg: rgba(255, 255, 255, 0.9);
            --dropdown-bg: rgba(255, 255, 255, 0.95);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--deep-black) 0%, var(--royal-blue) 100%);
            color: var(--text-main);
            min-height: 100vh;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .navbar-custom {
    background: rgba(4, 20, 61, 0.85);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-bottom: 1px solid var(--glass-border);
}


        .hover-gold:hover {
            color: var(--accent-gold) !important;
        }

        .container-box {
            max-width: 750px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: var(--text-main);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header p {
            color: var(--text-muted);
        }

        .card-custom {
            background: var(--surface-color);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 30px;
            margin-bottom: 25px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            transition: background 0.3s ease, border 0.3s ease;
        }

        .card-custom h2 {
            margin-bottom: 20px;
            color: var(--text-main);
            font-size: 1.4rem;
            font-weight: 600;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: 500;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            font-size: 15px;
            background: var(--input-bg);
            color: var(--text-main);
            transition: background 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--accent-gold);
            background: var(--input-bg);
            color: var(--text-main);
            box-shadow: 0 0 10px rgba(0, 168, 232, 0.2);
        }

        [data-theme="light"] input[type="date"]::-webkit-calendar-picker-indicator,
        [data-theme="light"] input[type="time"]::-webkit-calendar-picker-indicator {
            filter: none;
        }

        [data-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator,
        [data-theme="dark"] input[type="time"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }

        .date-row {
            display: flex;
            gap: 15px;
        }

        .date-row > div {
            flex: 1;
        }

        .btn-custom {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #00A8E8, #155EEF);
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 168, 232, 0.4);
        }

        .empty {
            color: var(--text-muted);
            text-align: center;
            padding: 15px;
        }

        .reminder-item {
            background: var(--item-bg);
            border: 1px solid var(--glass-border);
            padding: 18px;
            border-radius: 14px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.3s ease, border 0.3s ease;
        }

        .reminder-item h3 {
            color: var(--text-main);
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .reminder-item p {
            color: var(--text-muted);
            font-size: 13px;
            margin: 0;
        }

        .delete-btn {
            width: auto;
            margin: 0;
            padding: 8px 14px;
            background: rgba(220, 53, 69, 0.2);
            color: #ea868f;
            border: 1px solid rgba(220, 53, 69, 0.4);
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s;
        }

        .delete-btn:hover {
            background: #dc3545;
            color: white;
        }

        /* Theme Toggle Button Styling */
        .theme-toggle-btn {
            background: var(--input-bg);
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .theme-toggle-btn:hover {
            border-color: var(--accent-gold);
            color: var(--accent-gold);
        }

        @media (max-width: 600px) {
            .date-row {
                flex-direction: column;
                gap: 0;
            }
            .reminder-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            .delete-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body data-theme="dark">

    <!-- Navbar Code update -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top py-3">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="symptom-checker" style="font-weight: 700; color: var(--text-main);">
            <i class="bi bi-heart-pulse-fill text-info me-2"></i> Medico
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Center Links -->
            <ul class="navbar-nav mx-auto gap-4">
                <li class="nav-item">
                    <a class="nav-link text-white opacity-75 hover-gold" href="{{ route('hospitals.map') }}">Hospitals Map</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white opacity-75 hover-gold" href="{{ route('healthy.tips') }}">Healthy Tips</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white opacity-75 hover-gold" href="{{ route('pill.reminders') }}">Pill Reminders</a>
                </li>
            </ul>

            <!-- Right side: Theme & Profile -->
            <ul class="navbar-nav align-items-center gap-3">
                <li class="nav-item">
                    <button id="themeToggleBtn" class="btn btn-sm btn-outline-info rounded-circle" style="width: 40px; height: 40px;">
                        <i class="bi bi-sun-fill" id="themeIcon"></i>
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

    <!-- Main Content Container -->
    <div class="container-box">
        <div class="header">
            <h1> Pill Reminder</h1>
            <p>Never miss your prescribed medication timing</p>
        </div>

        <div class="card-custom">
            <h2><i class="bi bi-plus-circle text-info me-2"></i> Add Medicine</h2>
            <form id="pillForm">
                <label>Medicine Name</label>
                <input type="text" id="medicine" placeholder="e.g. Panadol" required>

                <label>Dosage</label>
                <input type="text" id="dose" placeholder="e.g. 1 Tablet" required>

                <label>Reminder Time</label>
                <input type="time" id="time" required>

                <div class="date-row">
                    <div>
                        <label>Start Date</label>
                        <input type="date" id="startDate" required>
                    </div>
                    <div>
                        <label>End Date</label>
                        <input type="date" id="endDate" required>
                    </div>
                </div>

                <button type="submit" class="btn-custom">
                    <i class="bi bi-bell-fill me-2"></i> Set Reminder
                </button>
            </form>
        </div>

        <div class="card-custom">
            <h2><i class="bi bi-list-check text-info me-2"></i> Today's Reminders</h2>
            <div id="reminderList">
                <p class="empty">No reminder added yet.</p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      // Theme Toggle Logic
    const toggleBtn = document.getElementById('themeToggleBtn');
    const themeIcon = document.getElementById('themeIcon');
    const htmlElement = document.documentElement;

    const savedTheme = localStorage.getItem('medico_theme') || 'dark';
    if (savedTheme === 'light') {
        htmlElement.setAttribute('data-theme', 'light');
        themeIcon.className = 'bi bi-moon-fill';
    }

    toggleBtn.addEventListener('click', () => {
        if (htmlElement.getAttribute('data-theme') === 'light') {
            htmlElement.removeAttribute('data-theme');
            localStorage.setItem('medico_theme', 'dark');
            themeIcon.className = 'bi bi-sun-fill';
        } else {
            htmlElement.setAttribute('data-theme', 'light');
            localStorage.setItem('medico_theme', 'light');
            themeIcon.className = 'bi bi-moon-fill';
        }
    });

        function updateThemeIcon(theme) {
            if (theme === 'light') {
                themeIcon.className = 'bi bi-sun-fill';
            } else {
                themeIcon.className = 'bi bi-moon-fill';
            }
        }

        // Pill Reminder Logic
        const form = document.getElementById("pillForm");
        const reminderList = document.getElementById("reminderList");

        let reminders = JSON.parse(localStorage.getItem("pillReminders")) || [];

        function showReminders() {
            reminderList.innerHTML = "";
            if (reminders.length === 0) {
                reminderList.innerHTML = '<p class="empty">No reminder added yet.</p>';
                return;
            }

            reminders.forEach((reminder, index) => {
                const div = document.createElement("div");
                div.className = "reminder-item";
                div.innerHTML = `
                    <div>
                        <h3><i class="bi bi-capsule text-info me-2"></i>${reminder.medicine}</h3>
                        <p><i class="bi bi-prescription2 me-1"></i> Dosage: ${reminder.dose}</p>
                        <p><i class="bi bi-clock me-1"></i> Time: ${reminder.time}</p>
                        <p><i class="bi bi-calendar-range me-1"></i> ${reminder.startDate} → ${reminder.endDate}</p>
                    </div>
                    <button class="delete-btn" onclick="deleteReminder(${index})"><i class="bi bi-trash me-1"></i> Delete</button>
                `;
                reminderList.appendChild(div);
            });
        }

        form.addEventListener("submit", function(event) {
            event.preventDefault();
            const medicine = document.getElementById("medicine").value;
            const dose = document.getElementById("dose").value;
            const time = document.getElementById("time").value;
            const startDate = document.getElementById("startDate").value;
            const endDate = document.getElementById("endDate").value;

            if (endDate < startDate) {
                alert("End Date cannot be before Start Date!");
                return;
            }

            const reminder = { medicine, dose, time, startDate, endDate };
            reminders.push(reminder);
            localStorage.setItem("pillReminders", JSON.stringify(reminders));

            form.reset();
            showReminders();
            alert("Reminder added successfully!");
            requestNotificationPermission();
        });

        function deleteReminder(index) {
            reminders.splice(index, 1);
            localStorage.setItem("pillReminders", JSON.stringify(reminders));
            showReminders();
        }

        function requestNotificationPermission() {
            if ("Notification" in window && Notification.permission === "default") {
                Notification.requestPermission();
            }
        }

        function checkReminders() {
            const now = new Date();
            const currentDate = now.toISOString().split("T")[0];
            const currentTime = now.toTimeString().slice(0, 5);

            reminders.forEach(reminder => {
                if (currentDate >= reminder.startDate && currentDate <= reminder.endDate && currentTime === reminder.time) {
                    ringMedicineReminder(reminder);
                }
            });
        }

        function ringMedicineReminder(reminder) {
            if ("Notification" in window && Notification.permission === "granted") {
                new Notification("Medicine Reminder", {
                    body: `${reminder.medicine} - ${reminder.dose}\nIt's time to take your medicine!`
                });
            }
            alert(`Medicine Reminder!\n\n${reminder.medicine}\nDose: ${reminder.dose}\n\nIt's time to take your medicine!`);
        }

        setInterval(checkReminders, 1000);
        showReminders();
    </script>
</body>
</html>