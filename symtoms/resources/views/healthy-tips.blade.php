<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>30 Days of Better Health | Medico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --medical-blue: #1677ff;
            --medical-blue-dark: #075dcc;
            --medical-blue-light: #eaf4ff;
            --dark: #10233f;
            --gray: #64748b;
            --light-gray: #f5f9fd;
            --border: #e2ebf4;
            --white: #ffffff;
            --shadow: 0 15px 45px rgba(16, 35, 63, 0.09);

            /* Navbar theme variables (from settings.blade.php) */
            --primary: #155EEF;
            --primary-dark: #0B2A6F;
            --navy: #071B52;
            --navy-dark: #04143D;
            --accent: #00A8E8;
            --royal-blue: #071B52;
            --accent-gold: #00A8E8;
            --deep-black: #04143D;
            --accent-purple: var(--accent);
            --accent-cyan: var(--accent);
            --accent-danger: #E5484D;
            --text-main: var(--white);
            --text-muted: #94a3b8;
            --glass-border: rgba(0, 168, 232, 0.25);
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: var(--dark);
        }
        body.modal-open {
            overflow: hidden;
        }

        /* Navbar-specific styles (from settings.blade.php) */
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

        .health-hero {
            position: relative;
            overflow: hidden;
            text-align: center;
            padding: 90px 20px 85px;
            background:
                linear-gradient(
                    135deg,
                    #f8fcff 0%,
                    #eaf5ff 100%
                );
        }
        .health-hero::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(22, 119, 255, 0.07);
            top: -180px;
            left: -100px;
        }
        .health-hero::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(22, 119, 255, 0.06);
            right: -100px;
            bottom: -180px;
        }
        .hero-inner {
            position: relative;
            z-index: 2;
            max-width: 850px;
            margin: auto;
        }
        .hero-label {
            display: inline-block;
            padding: 9px 20px;
            border-radius: 50px;
            background: #ffffff;
            color: var(--medical-blue);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 22px;
            box-shadow: 0 8px 25px rgba(22,119,255,0.10);
        }
        .health-hero h1 {
            font-size: clamp(38px, 6vw, 68px);
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 20px;
        }
        .health-hero h1 span {
            color: var(--medical-blue);
        }
        .health-hero p {
            max-width: 680px;
            margin: auto;
            color: var(--gray);
            font-size: 18px;
            line-height: 1.7;
        }
        .health-container {
            width: min(1180px, calc(100% - 40px));
            margin: auto;
        }
        .journey-card {
            position: relative;
            z-index: 10;
            margin-top: -38px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 25px 30px;
            box-shadow: var(--shadow);
        }
        .journey-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px;
        }
        .journey-title {
            font-size: 16px;
            font-weight: 700;
        }
        .current-day {
            color: var(--medical-blue);
            font-weight: 700;
            font-size: 14px;
        }
        .progress-track {
            height: 10px;
            width: 100%;
            border-radius: 20px;
            overflow: hidden;
            background: #e9f0f7;
        }
        .progress-fill {
            height: 100%;
            width: 3.33%;
            border-radius: 20px;
            background: linear-gradient(
                90deg,
                var(--medical-blue),
                #58a5ff
            );
            transition: width 0.5s ease;
        }
        .tips-section {
            padding: 80px 0;
        }
        .section-title {
            text-align: center;
            margin-bottom: 45px;
        }
        .section-title h2 {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 10px;
        }
        .section-title p {
            color: var(--gray);
            font-size: 16px;
        }
        .days-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
        }
        .day-card {
            position: relative;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 20px;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(16,35,63,0.04);
            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease,
                border-color 0.3s ease;
            animation: cardReveal 0.6s ease both;
        }
        .day-card:hover {
            transform: translateY(-8px);
            border-color: rgba(22,119,255,0.4);
            box-shadow: 0 18px 40px rgba(22,119,255,0.13);
        }
        .day-card.active {
            border-color: var(--medical-blue);
            box-shadow: 0 18px 40px rgba(22,119,255,0.20);
        }
        .day-image {
            width: 100%;
            height: 160px;
            overflow: hidden;
            background: var(--medical-blue-light);
        }
        .day-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }
        .day-card:hover .day-image img {
            transform: scale(1.08);
        }
        .day-content {
            padding: 20px;
        }
        .day-number {
            display: block;
            color: var(--medical-blue);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        .day-content h3 {
            font-size: 17px;
            line-height: 1.4;
            margin-bottom: 15px;
        }
        .view-tip {
            color: var(--medical-blue);
            font-size: 12px;
            font-weight: 700;
        }
        .navbar-custom {
    background: rgba(4, 20, 61, 0.85);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-bottom: 1px solid var(--glass-border);
}
        .tip-modal {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(8, 28, 55, 0.70);
            backdrop-filter: blur(7px);
            opacity: 0;
            visibility: hidden;
            transition: 0.3s ease;
        }
        .tip-modal.show {
            opacity: 1;
            visibility: visible;
        }
        .modal-content {
            width: min(850px, 100%);
            max-height: 92vh;
            overflow-y: auto;
            background: #ffffff;
            border-radius: 28px;
            position: relative;
            box-shadow: 0 30px 80px rgba(0,0,0,0.25);
            transform: translateY(40px) scale(0.96);
            transition: 0.4s ease;
        }
        .tip-modal.show .modal-content {
            transform: translateY(0) scale(1);
        }
        .modal-close {
            position: absolute;
            z-index: 5;
            top: 18px;
            right: 18px;
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 50%;
            background: rgba(255,255,255,0.95);
            color: var(--dark);
            font-size: 25px;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
            transition: 0.25s;
        }
        .modal-close:hover {
            background: var(--medical-blue);
            color: #ffffff;
            transform: rotate(90deg);
        }

        .modal-image {
            width: 100%;
            height: 330px;
            overflow: hidden;
            background: var(--medical-blue-light);
        }

        .modal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            animation: imageReveal 0.5s ease;
        }

        .modal-body {
            padding: 35px;
        }

        .modal-day {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 50px;
            background: var(--medical-blue-light);
            color: var(--medical-blue);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .modal-body h2 {
            font-size: 34px;
            line-height: 1.2;
            margin-bottom: 18px;
        }

        .modal-description {
            color: var(--gray);
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .healthy-reminder {
            padding: 20px;
            background: #f1f8ff;
            border-left: 4px solid var(--medical-blue);
            border-radius: 12px;
            margin-bottom: 28px;
            color: var(--gray);
            line-height: 1.6;
        }

        .healthy-reminder strong {
            display: block;
            color: var(--medical-blue);
            margin-bottom: 6px;
        }

        .modal-navigation {
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .modal-btn {
            border: none;
            padding: 13px 22px;
            border-radius: 10px;
            background: var(--medical-blue);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.25s;
        }
        .modal-btn:hover {
            background: var(--medical-blue-dark);
            transform: translateY(-2px);
        }
        .modal-btn.secondary {
            background: #edf3f8;
            color: var(--dark);
        }
        .modal-btn.secondary:hover {
            background: #dce7f0;
        }
        @keyframes cardReveal {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes imageReveal {
            from {
                opacity: 0;
                transform: scale(1.05);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        @media(max-width: 1050px) {
            .days-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        @media(max-width: 800px) {
            .days-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .health-hero {
                padding: 70px 20px;
            }
        }
 [data-theme="light"] {
            --bg-color: #f8fafc;
            --royal-blue: #f8fafc;
            --surface-color: rgba(255, 255, 255, 0.85);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --glass-border: rgba(0, 168, 232, 0.3);
        }

        @media(max-width: 600px) {
            .health-container {
                width: min(100% - 24px, 1180px);
            }
            .days-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .day-image {
                height: 125px;
            }
            .day-content {
                padding: 15px;
            }
            .day-content h3 {
                font-size: 15px;
            }
            .journey-card {
                padding: 20px;
            }
            .section-title h2 {
                font-size: 30px;
            }
            .modal-image {
                height: 220px;
            }
            .modal-body {
                padding: 25px 20px;
            }
            .modal-body h2 {
                font-size: 27px;
            }
        }
        @media(max-width: 380px) {
            .days-grid {
                grid-template-columns: 1fr;
            }
            .day-image {
                height: 180px;
            }
        }
    </style>
</head>
<body>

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

<section class="health-hero">
    <div class="hero-inner">
        <div class="hero-label">MEDICO HEALTH PROGRAM</div>
        <h1>   30 Days of <span>Better Health</span></h1>
        <p>
            Small healthy habits today can create a healthier tomorrow.
            Discover one simple health tip every day and build a healthier lifestyle.
        </p>
    </div>
</section>
<div class="health-container">
    <!-- PROGRESS -->
    <div class="journey-card">
        <div class="journey-header">
            <div class="journey-title">   Your 30-Day Health Journey </div>
            <div
                class="current-day"
                id="currentDay" > Day 1 of 30</div>
            </div>
        <div class="progress-track">
            <div
                class="progress-fill"
                id="progressFill"
            ></div>
        </div>
    </div>
    <!-- TIPS -->
    <section class="tips-section">
 <div class="section-title">
            <h2>   Choose Your Day</h2>
            <p> Select a day to discover your healthy habit.</p>
        </div>
        <div class="days-grid" id="daysGrid"></div>
    </section>
</div>

<div  class="tip-modal" id="tipModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeTip()" aria-label="Close" > × </button>
        <div class="modal-image">
            <img id="modalImage" src="" alt="Health tip" >
        </div>
        <div class="modal-body">

            <div class="modal-day" id="modalDay"  > DAY 1</div>
            <h2 id="modalTitle">
                Drink More Water
            </h2>
            <p class="modal-description" id="modalDescription"></p>
            <div class="healthy-reminder">
                <strong>   Healthy Reminder </strong>
                <span id="modalReminder"></span>
            </div>
            <div class="modal-navigation">
                <button class="modal-btn secondary" onclick="previousTip()" id="previousButton" > ← Previous </button>
                <button class="modal-btn" onclick="nextTip()" id="nextButton">   Next Day → </button>
            </div>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    
const healthTips = [
    {
        title: "Drink More Water",
        image: "https://images.unsplash.com/photo-1548839140-29a749e1cf4d?auto=format&fit=crop&w=900&q=80",
        description: "Water is essential for almost every function in your body. Make hydration a daily habit by drinking water regularly throughout the day.",
        reminder: "Keep a reusable water bottle with you and take regular sips during the day."
    },
    {
        title: "Eat a Healthy Breakfast",
        image: "https://images.unsplash.com/photo-1495214783159-3503fd1b572d?auto=format&fit=crop&w=900&q=80",
        description: "Start your morning with a balanced breakfast containing nutritious foods such as whole grains, fruits, eggs, yogurt or other protein-rich options.",
        reminder: "Choose nutritious foods instead of highly processed breakfast options."
    },
    {
        title: "Get Enough Sleep",
        image: "https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?auto=format&fit=crop&w=900&q=80",
        description: "Good sleep helps your body recover and supports concentration, mood and overall wellbeing. Try to maintain a consistent sleeping schedule.",
        reminder: "Create a relaxing bedtime routine and maintain a regular sleep schedule."
    },
    {
        title: "Walk Every Day",
        image: "https://images.unsplash.com/photo-1552674605-db6ffd4facb5?auto=format&fit=crop&w=900&q=80",
        description: "Walking is a simple way to keep your body moving. Regular walking can support cardiovascular health, mobility and fitness.",
        reminder: "Take a short walk today and gradually make daily movement part of your routine."
    },
    {
        title: "Eat More Fruits",
        image: "https://images.unsplash.com/photo-1610832958506-aa56368176cf?auto=format&fit=crop&w=900&q=80",
        description: "Fruits provide vitamins, minerals, fiber and other nutrients that support a balanced diet.",
        reminder: "Keep fresh fruit available for a convenient healthy snack."
    },
    {
        title: "Eat More Vegetables",
        image: "https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=900&q=80",
        description: "Vegetables provide important vitamins, minerals and fiber. Include a variety of colorful vegetables in your meals.",
        reminder: "Try adding one extra serving of vegetables to your meal today."
    },
    {
        title: "Reduce Excess Sugar",
        image: "https://images.unsplash.com/photo-1581798459219-318e76aecc7b?auto=format&fit=crop&w=900&q=80",
        description: "Too much added sugar can contribute to an unhealthy diet. Pay attention to sugary drinks, sweets and processed foods.",
        reminder: "Choose water or unsweetened drinks instead of sugary beverages."
    },
    {
        title: "Practice Good Hygiene",
        image: "https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=900&q=80",
        description: "Good hygiene habits can help reduce the spread of germs. Wash your hands regularly, especially before eating.",
        reminder: "Wash your hands thoroughly with soap and water."
    },
    {
        title: "Take Screen Breaks",
        image: "https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=900&q=80",
        description: "Spending long periods looking at screens can cause eye strain and encourage prolonged sitting. Take regular breaks.",
        reminder: "Step away from your screen regularly and look at something in the distance."
    },
    {
        title: "Maintain Good Posture",
        image: "https://images.unsplash.com/photo-1542744095-fcf48d80b0fd?auto=format&fit=crop&w=900&q=80",
        description: "Good posture can help reduce unnecessary strain while sitting or standing. Keep your back supported.",
        reminder: "Check your posture whenever you sit down to work."
    },
    {
        title: "Choose Healthy Snacks",
        image: "https://images.unsplash.com/photo-1606787366850-de6330128bfc?auto=format&fit=crop&w=900&q=80",
        description: "Nutritious snacks can help you maintain energy between meals. Consider fruit, vegetables, yogurt or nuts.",
        reminder: "Prepare a healthy snack before hunger makes the decision for you."
    },
    {
        title: "Manage Stress",
        image: "https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=900&q=80",
        description: "Healthy coping strategies such as physical activity, relaxation, social connection and adequate rest can help manage stress.",
        reminder: "Take a few quiet minutes today to relax and reset."
    },
    {
        title: "Spend Time Outdoors",
        image: "https://images.unsplash.com/photo-1500534623283-312aade485b7?auto=format&fit=crop&w=900&q=80",
        description: "Spending time outdoors can encourage movement and provide a refreshing change of environment.",
        reminder: "Take a short outdoor walk or spend some relaxing time outside."
    },
    {
        title: "Limit Processed Foods",
        image: "https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=900&q=80",
        description: "Highly processed foods can sometimes contain large amounts of sodium, added sugar or unhealthy fats. Choose whole foods more often.",
        reminder: "Choose a fresh or minimally processed option for your next meal."
    },
    {
        title: "Practice Mindful Eating",
        image: "https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=900&q=80",
        description: "Pay attention to your food while eating. Eating slowly can help you notice hunger and fullness cues.",
        reminder: "Put your phone away during one meal today and focus on your food."
    },
    {
        title: "Keep a Regular Sleep Schedule",
        image: "https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?auto=format&fit=crop&w=900&q=80",
        description: "Going to bed and waking up at similar times each day can support a consistent sleep routine.",
        reminder: "Try going to bed at a consistent time tonight."
    },
    {
        title: "Stretch Regularly",
        image: "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=80",
        description: "Gentle stretching can help maintain flexibility and provide a useful movement break.",
        reminder: "Spend a few minutes gently stretching your major muscle groups."
    },
    {
        title: "Take Care of Your Teeth",
        image: "https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=900&q=80",
        description: "Daily oral hygiene is an important part of overall health. Brush regularly and maintain good dental care habits.",
        reminder: "Brush thoroughly and remember your regular dental checkups."
    },
    {
        title: "Reduce Excess Salt",
        image: "https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=900&q=80",
        description: "Eating too much sodium can contribute to an unhealthy diet. Compare food labels and choose lower-sodium options.",
        reminder: "Taste your food before automatically adding extra salt."
    },
    {
        title: "Include Protein in Meals",
        image: "https://images.unsplash.com/photo-1601050690117-94f5f6fa8bd7?auto=format&fit=crop&w=900&q=80",
        description: "Protein is an important nutrient for the body. Include suitable protein sources in balanced meals.",
        reminder: "Add a nutritious protein source to your next meal."
    },
    {
        title: "Practice Deep Breathing",
        image: "https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=900&q=80",
        description: "Slow, controlled breathing can be a simple relaxation technique when you feel tense or overwhelmed.",
        reminder: "Take several slow, comfortable breaths and give yourself a moment to reset."
    },
    {
        title: "Keep Your Surroundings Clean",
        image: "https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=900&q=80",
        description: "A clean environment can support good hygiene and make your daily space more comfortable.",
        reminder: "Spend a few minutes cleaning and organizing your surroundings."
    },
    {
        title: "Avoid Skipping Meals",
        image: "https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=900&q=80",
        description: "Regular balanced meals can help you maintain a consistent eating routine.",
        reminder: "Plan your meals ahead when possible so healthy food is easier to access."
    },
    {
        title: "Stay Physically Active",
        image: "https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=900&q=80",
        description: "Regular physical activity supports cardiovascular fitness, strength, mobility and overall wellbeing.",
        reminder: "Find an activity you enjoy and make movement part of your day."
    },
    {
        title: "Take Care of Your Mental Wellbeing",
        image: "https://images.unsplash.com/photo-1499209974431-9dddcece7f88?auto=format&fit=crop&w=900&q=80",
        description: "Mental wellbeing matters. Stay connected with people you trust, make time for activities you enjoy and seek professional support when needed.",
        reminder: "Give yourself time today to do something that helps you feel refreshed."
    },
    {
        title: "Limit Sugary Drinks",
        image: "https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=900&q=80",
        description: "Sugary beverages can add significant amounts of added sugar to your diet. Water and unsweetened drinks are generally healthier choices.",
        reminder: "Replace one sugary drink today with water or an unsweetened option."
    },
    {
        title: "Get Safe Sunlight",
        image: "https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=900&q=80",
        description: "Spending time outdoors can be beneficial, but excessive sun exposure can damage your skin. Use appropriate sun protection.",
        reminder: "Protect your skin from excessive sun exposure."
    },
    {
        title: "Maintain a Healthy Routine",
        image: "https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=900&q=80",
        description: "Simple routines make healthy habits easier to maintain. Create regular patterns for sleep, meals, movement and relaxation.",
        reminder: "Choose one healthy habit and make it part of your daily routine."
    },
    {
        title: "Listen to Your Body",
        image: "https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=900&q=80",
        description: "Pay attention to changes in your body and how you feel. Persistent or concerning symptoms should be discussed with a qualified healthcare professional.",
        reminder: "Don't ignore unusual or persistent symptoms."
    },
    {
        title: "Schedule Regular Checkups",
        image: "https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=900&q=80",
        description: "Regular healthcare visits can help you discuss preventive care, screenings and health concerns with a qualified healthcare professional.",
        reminder: "Keep track of recommended appointments and preventive health checks."
    }
];
const daysGrid = document.getElementById("daysGrid");
healthTips.forEach((tip, index) => {
    const card = document.createElement("div");
    card.className = "day-card";
    card.style.animationDelay =
        `${index * 0.04}s`;
    card.innerHTML = `
        <div class="day-image">
            <img
                src="${tip.image}"
                alt="${tip.title}"
                loading="lazy">
        </div>
        <div class="day-content">
            <span class="day-number">
                Day ${index + 1}
            </span>
            <h3>
                ${tip.title}
            </h3>   
              <span class="view-tip"> View Health Tip → </span>
        </div>
    `;

    card.addEventListener(
        "click",
        () => openTip(index)
    );
    daysGrid.appendChild(card);
});

const modal =
    document.getElementById("tipModal");
let currentDay = 0;
function openTip(index) {
    currentDay = index;
    const tip =
        healthTips[index];
    document.getElementById(
        "modalDay"
    ).textContent =
        `DAY ${index + 1}`;
    document.getElementById(
        "modalTitle"
    ).textContent =
        tip.title;
    document.getElementById(
        "modalDescription"
    ).textContent =
        tip.description;
    document.getElementById(
        "modalReminder"
    ).textContent =
        tip.reminder;
    const modalImage =
        document.getElementById(
            "modalImage"
        );
    modalImage.src =
        tip.image;
    modalImage.alt =
        tip.title;
    document.getElementById(
        "currentDay"
    ).textContent =
        `Day ${index + 1} of 30`;
    document.getElementById(
        "progressFill"
    ).style.width =
        `${((index + 1) / 30) * 100}%`;
    document
        .querySelectorAll(".day-card")
        .forEach((card, cardIndex) => {

            card.classList.toggle(
                "active",
                cardIndex === index
            );
        });

    document.getElementById(
        "previousButton"
    ).style.opacity =
        index === 0 ? "0.45" : "1";
    document.getElementById(
        "nextButton"
    ).style.opacity =
        index === healthTips.length - 1
            ? "0.45"
            : "1";
    modal.classList.add("show");

    document.body.classList.add(
        "modal-open"
    );
}
function closeTip() {
    modal.classList.remove("show");
    document.body.classList.remove(
        "modal-open"
    );
}
function nextTip() {
    if (
        currentDay <
        healthTips.length - 1
    ) {
        openTip(currentDay + 1);
    }
}
function previousTip() {
    if (currentDay > 0) {
        openTip(currentDay - 1);
    }
}
modal.addEventListener(
    "click",
    function(event) {
        if (
            event.target === modal
        ) {
            closeTip();
        }
    }
);
document.addEventListener(
    "keydown",
    function(event) {
        if (
            !modal.classList.contains("show")
        ) {
            return;
        }
        if (event.key === "Escape") {
            closeTip();
        }
        if (event.key === "ArrowRight") {
            nextTip();
        }
        if (event.key === "ArrowLeft") {
            previousTip();
        }
    }
);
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
</script>
</body>
</html>