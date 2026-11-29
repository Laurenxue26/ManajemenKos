
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner | INNORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: #f6f2f4;
            color: #30242c;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #241b22;
            color: #f5edf0;
            padding: 30px 18px;
            overflow-y: auto;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 3px;
            padding: 0 15px 40px;
        }

        .menu-title {
            color: #9f8995;
            font-size: 10px;
            letter-spacing: 2px;
            padding: 15px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #c8b8c1;
            padding: 14px 16px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 13px;
            transition: 0.2s;
        }

        .menu a.active,
        .menu a:hover {
            background: #704456;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .topbar p {
            color: #8c7c86;
            font-size: 12px;
            margin-top: 6px;
        }

        .profile {
            background: white;
            padding: 11px 17px;
            border-radius: 12px;
            font-size: 12px;
            border: 1px solid #eee5ea;
        }

        .welcome {
            background: linear-gradient(110deg, #35232d, #805064);
            color: white;
            padding: 28px 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 22px;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #ead9e0;
            font-size: 12px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            border: 1px solid #eee5ea;
        }

        .card .label {
            color: #95848e;
            font-size: 11px;
        }

        .card h2 {
            font-size: 29px;
            margin: 14px 0 5px;
        }

        .card small {
            color: #9e788a;
            font-size: 10px;
        }

        .content {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .section-title {
            font-size: 15px;
            margin-bottom: 20px;
        }

        .chart-container {
            height: 260px;
        }

        .activity {
            padding: 15px 0;
            border-bottom: 1px solid #f0e9ed;
            font-size: 12px;
        }

        .activity p {
            margin-bottom: 6px;
            font-weight: 600;
        }

        .activity small {
            color: #9a8993;
        }

        /* PROPERTY PERFORMANCE */

        .additional-section {
            margin-top: 25px;
        }

        .property-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .property-card {
            background: white;
            border: 1px solid #eee5ea;
            border-radius: 13px;
            padding: 22px;
        }

        .property-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .property-header h4 {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .property-header small {
            font-size: 10px;
            color: #9a8993;
        }

        .occupancy-number {
            color: #805064;
            font-size: 19px;
            font-weight: 800;
        }

        .progress-track {
            width: 100%;
            height: 8px;
            background: #eee7eb;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 17px;
        }

        .progress-fill {
            height: 100%;
            background: #805064;
            border-radius: 20px;
        }

        .property-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }

        .property-stat {
            background: #faf7f8;
            border-radius: 9px;
            padding: 11px 7px;
            text-align: center;
        }

        .property-stat strong {
            display: block;
            font-size: 17px;
            margin-bottom: 5px;
        }

        .property-stat span {
            display: block;
            font-size: 9px;
            color: #95848e;
        }

        .empty-property {
            background: white;
            border: 1px solid #eee5ea;
            border-radius: 13px;
            padding: 30px;
            text-align: center;
            color: #95848e;
            font-size: 12px;
        }

        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .property-list {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 70px;
                padding: 25px 8px;
            }

            .logo {
                font-size: 12px;
                padding: 10px 0 30px;
                text-align: center;
            }

            .menu-title {
                display: none;
            }

            .menu a {
                font-size: 0;
                text-align: center;
                padding: 15px 5px;
            }

            .main {
                margin-left: 70px;
                padding: 22px 15px;
            }

            .content,
            .property-list {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .card {
                padding: 15px;
            }

            .card h2 {
                font-size: 23px;
            }

            .topbar h2 {
                font-size: 18px;
            }

            .profile {
                font-size: 10px;
                padding: 9px;
            }

            .property-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
    @include('owner.partials.sidebar-styles')
</head>

<body>

@include('owner.partials.sidebar')


<main class="main">

    <header class="topbar">
        <div>
            <h2>Dashboard Overview</h2>
            <p>Welcome to your INNORA management dashboard.</p>
        </div>

        <div class="profile">
            ♙ &nbsp; {{ auth()->user()->name }}
        </div>
    </header>


    <!-- WELCOME -->

    <section class="welcome">
        <h2>Welcome Back, {{ auth()->user()->name }}!</h2>
        <p>Here's what's happening with your kost business today.</p>
    </section>


    <!-- STATISTICS -->

    <section class="stats">

        <div class="card">
            <div class="label">TOTAL PROPERTIES</div>
            <h2>{{ $totalProperties }}</h2>
            <small>Properties managed</small>
        </div>

        <div class="card">
            <div class="label">TOTAL ROOMS</div>
            <h2>{{ $totalRooms }}</h2>
            <small>All registered rooms</small>
        </div>

        <div class="card">
            <div class="label">OCCUPIED ROOMS</div>
            <h2>{{ $occupiedRooms }}</h2>
            <small>Currently occupied</small>
        </div>

        <div class="card">
            <div class="label">PENDING REPORTS</div>
            <h2>{{ $pendingReports }}</h2>
            <small>Reports waiting for action</small>
        </div>

        <div class="card">
            <div class="label">VACANT ROOMS</div>
            <h2>{{ $vacantRooms }}</h2>
            <small>Rooms available for tenants</small>
        </div>

        <div class="card">
            <div class="label">ACTIVE TENANTS</div>
            <h2>{{ $activeTenants }}</h2>
            <small>Currently registered occupants</small>
        </div>

        <div class="card">
            <div class="label">PENDING REGISTRATIONS</div>
            <h2>{{ $pendingRegistrations }}</h2>
            <small>Waiting for owner approval</small>
        </div>

        <div class="card">
            <div class="label">MAINTENANCE ROOMS</div>
            <h2>{{ $maintenanceRooms }}</h2>
            <small>Rooms under maintenance</small>
        </div>

    </section>


    <!-- OCCUPANCY AND RECENT ACTIVITIES -->

    <section class="content">

        <div class="card">
            <h3 class="section-title">Room Occupancy Overview</h3>

            <div class="chart-container">
                <canvas id="occupancyChart"></canvas>
            </div>

            <div style="display:flex; justify-content:space-around; margin-top:15px; font-size:11px; color:#8c7c86; flex-wrap:wrap; gap:10px;">
                <span>Vacant: <strong>{{ $vacantRooms }}</strong></span>
                <span>Occupied: <strong>{{ $occupiedRooms }}</strong></span>
                <span>Maintenance: <strong>{{ $maintenanceRooms }}</strong></span>
            </div>
        </div>


        <div class="card">
            <h3 class="section-title">Recent Activities</h3>

            <div class="activity">
                <p>Property Management</p>
                <small>{{ $totalProperties }} properties registered in INNORA.</small>
            </div>

            <div class="activity">
                <p>Room Management</p>
                <small>{{ $totalRooms }} rooms registered in the system.</small>
            </div>

            <div class="activity">
                <p>Room Occupancy</p>
                <small>{{ $occupiedRooms }} rooms are currently occupied.</small>
            </div>

            <div class="activity">
                <p>Available Rooms</p>
                <small>{{ $vacantRooms }} rooms are currently vacant.</small>
            </div>

            <div class="activity">
                <p>Active Tenants</p>
                <small>{{ $activeTenants }} tenants are currently staying.</small>
            </div>

            <div class="activity">
                <p>Registration Requests</p>
                <small>{{ $pendingRegistrations }} registrations are waiting for review.</small>
            </div>
        </div>

    </section>


    <!-- PROPERTY PERFORMANCE -->

    <section class="additional-section">

        <h3 class="section-title">Property Performance</h3>

        @if($propertyPerformance->isNotEmpty())

            <div class="property-list">

                @foreach($propertyPerformance as $property)

                    @php
                        $total = $property->total_rooms_count;
                        $occupied = $property->occupied_rooms_count;
                        $vacant = $property->vacant_rooms_count;
                        $maintenance = $property->maintenance_rooms_count;

                        $percentage = $total > 0
                            ? round(($occupied / $total) * 100)
                            : 0;
                    @endphp

                    <div class="property-card">

                        <div class="property-header">

                            <div>
                                <h4>{{ $property->name }}</h4>
                                <small>{{ $property->address }}</small>
                            </div>

                            <div class="occupancy-number">
                                {{ $percentage }}%
                            </div>

                        </div>

                        <div class="progress-track">
                            <div
                                class="progress-fill"
                                style="width: {{ $percentage }}%;">
                            </div>
                        </div>

                        <div class="property-stats">

                            <div class="property-stat">
                                <strong>{{ $total }}</strong>
                                <span>Total Rooms</span>
                            </div>

                            <div class="property-stat">
                                <strong>{{ $occupied }}</strong>
                                <span>Occupied</span>
                            </div>

                            <div class="property-stat">
                                <strong>{{ $vacant }}</strong>
                                <span>Vacant</span>
                            </div>

                            <div class="property-stat">
                                <strong>{{ $maintenance }}</strong>
                                <span>Maintenance</span>
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty-property">
                No properties registered yet.
            </div>

        @endif

    </section>

</main>


<script>

    const occupiedRooms = @json($occupiedRooms);
    const vacantRooms = @json($vacantRooms);
    const maintenanceRooms = @json($maintenanceRooms);

    new Chart(document.getElementById('occupancyChart'), {
        type: 'doughnut',

        data: {
            labels: ['Occupied', 'Vacant', 'Maintenance'],

            datasets: [{
                data: [
                    occupiedRooms,
                    vacantRooms,
                    maintenanceRooms
                ],

                backgroundColor: [
                    '#805064',
                    '#d9b6c4',
                    '#d9d1d5'
                ],

                borderWidth: 0
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
                }
            },

            cutout: '70%'
        }
    });

</script>

</body>
</html>
