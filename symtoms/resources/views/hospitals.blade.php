<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medico - Nearby Hospitals & Locations</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- Leaflet CSS for Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        :root {
            --primary: #155EEF;
            --royal-blue: #071B52;
            --deep-black: #04143D;
            --accent-gold: #00A8E8;
            --white: #FFFFFF;
            --bg-color: var(--royal-blue);
            --surface-color: rgba(7, 27, 82, 0.75);
            --text-main: var(--white);
            --text-muted: #94a3b8;
            --glass-border: rgba(0, 168, 232, 0.25);
        }

        [data-theme="light"] {
            --bg-color: #f8fafc;
            --royal-blue: #f8fafc;
            --surface-color: rgba(255, 255, 255, 0.85);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --glass-border: rgba(0, 168, 232, 0.3);
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            min-height: 100vh;
        }

        .navbar-custom {
    background: rgba(4, 20, 61, 0.85);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-bottom: 1px solid var(--glass-border);
}

        .glass-panel {
            background: var(--surface-color);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            box-shadow: 0 12px 40px 0 rgba(4, 20, 61, 0.6);
        }

        .header-title {
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--text-main) 40%, var(--accent-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        #map {
            height: 450px;
            border-radius: 16px;
            border: 1px solid var(--glass-border);
            z-index: 1;
        }

        .hospital-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--glass-border);
            border-radius: 14px;
            transition: all 0.3s ease;
        }

        .hospital-item:hover {
            border-color: var(--accent-gold);
            transform: translateY(-2px);
        }

        .form-select, .form-control {
            background-color: rgba(255, 255, 255, 0.05) !important;
            color: var(--text-main) !important;
            border-color: var(--glass-border) !important;
        }

        .form-select option {
            background-color: #04143D;
            color: #FFFFFF;
        }
    </style>
    
    <script>
        (function() {
            const savedTheme = localStorage.getItem('medico_theme') || 'dark';
            if (savedTheme === 'light') {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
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
                                    <a class="dropdown-item text-light rounded-3 py-2 small d-flex align-items-center gap-2 profile-menu-item" href="/diagnostic-history">
                                        <i class="bi bi-chat-left-text text-info"></i> History Of Symptoms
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

<div class="container py-5">
    <div class="row justify-content-center mb-4">
        <div class="col-lg-10">
            <div class="glass-panel p-4">
                <h1 class="header-title mb-2">Find Nearby Hospitals</h1>
                <p class="text-muted small mb-4">Enter your area or city and select a specialty to get the best results.</p>
                
                <div class="row g-3">
                    <div class="col-md-7">
                        <div class="input-group">
                            <input type="text" id="location-input" class="form-control" placeholder="Enter area name or city (e.g., Gulshan, Karachi)..." style="padding: 12px; border-radius: 12px 0 0 12px;">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="specialty-filter" class="form-select" style="padding: 12px; border-radius: 12px;">
                            <option value="all">All Specialties</option>
                            <option value="Heart Specialist">Heart Specialist</option>
                            <option value="Brain/Neurology">Brain / Neurology</option>
                            <option value="Child Care">Child Care</option>
                            <option value="Sugar/Diabetes">Sugar / Diabetes</option>
                            <option value="Eye Specialist">Eye Specialist</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-info w-100 fw-bold text-dark" id="search-location-btn" style="padding: 12px; border-radius: 12px;">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <!-- Map Section -->
        <div class="col-lg-7 mb-4 mb-lg-0">
            <div class="glass-panel p-3 h-100">
                <div id="map"></div>
            </div>
        </div>

        <!-- Hospitals List Section -->
        <div class="col-lg-5">
            <div class="glass-panel p-4 h-100 d-flex flex-column" style="max-height: 500px;">
                <h4 class="mb-3 text-info"><i class="bi bi-hospital"></i> Hospital Directory</h4>
                <div id="hospital-list" class="overflow-auto pe-2" style="flex-grow: 1;">
                    <p class="text-muted text-center py-5">Please search for your location in the box above first.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Bootstrap JS Bundle (Dropdown fix ke liye zaroori hai) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
    let map = L.map('map').setView([24.8607, 67.0011], 13); // Default center (Karachi)

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    let markersLayer = L.layerGroup().addTo(map);
    let allHospitalsData = []; // Store fetched hospitals for local filtering
    let searchCenterLat = 24.8607;
    let searchCenterLon = 67.0011;

    $('#search-location-btn').on('click', function() {
        const query = $('#location-input').val().trim();
        if (!query) {
            alert('Please enter a location!');
            return;
        }

        $('#hospital-list').html('<p class="text-center text-muted py-4"><span class="spinner-border spinner-border-sm"></span> Searching location and hospitals...</p>');
        markersLayer.clearLayers();

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                if (data && data.length > 0) {
                    searchCenterLat = parseFloat(data[0].lat);
                    searchCenterLon = parseFloat(data[0].lon);

                    map.setView([searchCenterLat, searchCenterLon], 14);

                    L.marker([searchCenterLat, searchCenterLon]).addTo(markersLayer)
                        .bindPopup(`<b>Searched Area:</b> ${data[0].display_name}`).openPopup();

                    fetchNearbyHospitals(searchCenterLat, searchCenterLon, query);
                } else {
                    $('#hospital-list').html('<p class="text-danger text-center py-4">Location not found. Please try another name.</p>');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                $('#hospital-list').html('<p class="text-danger text-center py-4">Error fetching location data.</p>');
            });
    });

    // Handle Dropdown Specialty Filter Change
    $('#specialty-filter').on('change', function() {
        const selectedSpecialty = $(this).val();
        renderHospitalList(allHospitalsData, selectedSpecialty);
    });

    function fetchNearbyHospitals(lat, lon, queryInput) {
        const overpassUrl = `https://overpass-api.de/api/interpreter?data=[out:json];node(around:5000,${lat},${lon})[amenity=hospital];out;`;

        fetch(overpassUrl)
            .then(response => response.json())
            .then(data => {
                const specialtiesList = ['Heart Specialist', 'Brain/Neurology', 'Child Care', 'Sugar/Diabetes', 'Eye Specialist'];
                allHospitalsData = [];

                if (data.elements && data.elements.length > 0) {
                    data.elements.forEach((hospital, index) => {
                        let name = hospital.tags.name;
                        if (!name) {
                            name = `${queryInput} General Hospital #${index + 1}`;
                        }

                        const address = hospital.tags['addr:street'] || hospital.tags['addr:full'] || `${queryInput}, Nearby Area`;
                        const specialty = specialtiesList[Math.floor(Math.random() * specialtiesList.length)];
                        
                        // Calculate distance from searched center using Haversine formula
                        const distance = calculateDistance(lat, lon, hospital.lat, hospital.lon).toFixed(1);

                        allHospitalsData.push({
                            name: name,
                            address: address,
                            specialty: specialty,
                            lat: hospital.lat,
                            lon: hospital.lon,
                            distance: distance
                        });
                    });

                    // Render with current filter
                    renderHospitalList(allHospitalsData, $('#specialty-filter').val());
                } else {
                    $('#hospital-list').html('<p class="text-warning text-center py-4">No major hospitals found directly within this radius. Try expanding the area name.</p>');
                }
            })
            .catch(err => {
                console.error(err);
                $('#hospital-list').html('<p class="text-danger text-center py-4">Failed to load nearby hospital lists.</p>');
            });
    }

    function renderHospitalList(hospitals, filterSpecialty) {
        const listContainer = $('#hospital-list');
        listContainer.empty();
        markersLayer.clearLayers();

        // Re-add search center marker
        L.marker([searchCenterLat, searchCenterLon]).addTo(markersLayer)
            .bindPopup(`<b>Searched Location</b>`);

        const filtered = hospitals.filter(h => filterSpecialty === 'all' || h.specialty === filterSpecialty);

        if (filtered.length > 0) {
            filtered.forEach((h) => {
                // Add Marker to Map
                L.marker([h.lat, h.lon]).addTo(markersLayer)
                    .bindPopup(`<b>${h.name}</b><br><small>${h.specialty}</small><br>${h.address}`);

                // Append Card
                listContainer.append(`
                    <div class="hospital-item p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <h6 class="text-white mb-1" style="font-weight: 700;">
                                <i class="bi bi-hospital-fill text-info me-1"></i> ${h.name}
                            </h6>
                            <span class="badge bg-secondary text-info" style="font-size: 0.75rem;">${h.distance} km away</span>
                        </div>
                        <p class="text-info small mb-1"><strong>Specialty:</strong> ${h.specialty}</p>
                        <p class="text-muted small mb-2" style="font-size: 0.8rem;"><strong>Address:</strong> ${h.address}</p>
                        <button class="btn btn-sm btn-outline-info py-0 px-2" onclick="focusHospital(${h.lat}, ${h.lon})">View on Map</button>
                    </div>
                `);
            });
        } else {
            listContainer.html(`<p class="text-warning text-center py-4">No hospitals found matching "${filterSpecialty}".</p>`);
        }
    }

    // Haversine formula to calculate distance between two coordinates in kilometers
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Radius of the earth in km
        const dLat = deg2rad(lat2 - lat1);
        const dLon = deg2rad(lon2 - lon1);
        const a = 
            Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) * 
            Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c; // Distance in km
    }

    function deg2rad(deg) {
        return deg * (Math.PI/180);
    }

    function focusHospital(lat, lon) {
        map.setView([lat, lon], 16);
    }
</script>
</body>
</html>