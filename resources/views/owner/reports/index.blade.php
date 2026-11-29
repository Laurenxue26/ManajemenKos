
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Reports | INNORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: #f6f2f4;
            color: #30252c;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            background: #241b22;
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .brand span { color: #c18b9c; }

        .brand-subtitle {
            font-size: 10px;
            color: #aa9ba4;
            letter-spacing: 2px;
            margin-bottom: 40px;
        }

        .menu-label {
            font-size: 10px;
            color: #9f8d97;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 20px 0 12px 10px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #c8bbc2;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            font-size: 12px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #49303e;
            color: #fff;
        }

        .menu a.active {
            border-left: 3px solid #c18b9c;
        }

        .sidebar-bottom { margin-top: auto; }

        .sidebar-bottom button {
            background: none;
            border: none;
            color: #c8bbc2;
            font-size: 12px;
            cursor: pointer;
            padding: 12px;
        }

        .main {
            margin-left: 245px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .breadcrumb {
            color: #998891;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 800;
            color: #30232c;
        }

        .page-subtitle {
            color: #95858e;
            font-size: 12px;
            margin-top: 7px;
        }

        .profile {
            background: #fff;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(40,20,30,.04);
        }

        .profile small {
            display: block;
            font-size: 10px;
            color: #a18e98;
            font-weight: 400;
            margin-top: 3px;
        }

        .alert-success, .alert-error {
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #e7f5ed;
            color: #267447;
        }

        .alert-error {
            background: #fbe8e9;
            color: #a33d48;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #fff;
            padding: 22px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(40,20,30,.035);
        }

        .stat-card p {
            font-size: 11px;
            color: #9b8b94;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 27px;
            font-weight: 800;
            color: #392832;
        }

        .stat-icon {
            float: right;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            background: #f3e8ed;
            color: #985d73;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .content-card {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(40,20,30,.035);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .content-header h3 {
            font-size: 16px;
            font-weight: 800;
        }

        .content-header p {
            color: #a09299;
            font-size: 11px;
            margin-top: 5px;
        }

        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filters input,
        .filters select {
            border: 1px solid #eee6ea;
            background: #fcfafb;
            padding: 11px 13px;
            border-radius: 9px;
            font-size: 11px;
            color: #55444e;
            outline: none;
        }

        .filters input {
            flex: 1;
            min-width: 180px;
        }

        .filters select { min-width: 145px; }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #f0e9ed;
            border-radius: 10px;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            font-size: 10px;
            color: #a09299;
            font-weight: 700;
            padding: 15px 13px;
            background: #fcfafb;
            border-bottom: 1px solid #f0e9ed;
            white-space: nowrap;
        }

        td {
            padding: 17px 13px;
            border-bottom: 1px solid #f5eff2;
            font-size: 11px;
            color: #65545e;
            white-space: nowrap;
        }

        tbody tr:hover { background: #fcfafb; }

        .report-title {
            font-weight: 700;
            color: #382832;
            margin-bottom: 5px;
        }

        .report-id {
            font-size: 9px;
            color: #ad9da5;
        }

        .badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pending {
            background: #fff2d9;
            color: #a87622;
        }

        .status-acknowledged {
            background: #e9e5f7;
            color: #7155a4;
        }

        .status-in_progress, .status-inspection {
            background: #e3efff;
            color: #4673aa;
        }

        .status-waiting_approval {
            background: #f4e7f5;
            color: #92539a;
        }

        .status-revision {
            background: #fff0e2;
            color: #b66b31;
        }

        .status-completed {
            background: #e3f4e9;
            color: #43845b;
        }

        .status-rejected, .status-unsubstantiated {
            background: #fbe8e9;
            color: #b34e59;
        }

        .urgency-normal {
            color: #66846c;
            font-weight: 700;
        }

        .urgency-medium {
            color: #b18539;
            font-weight: 700;
        }

        .urgency-high {
            color: #d07839;
            font-weight: 700;
        }

        .urgency-urgent {
            color: #bd3e4a;
            font-weight: 800;
        }

        .btn-detail {
            display: inline-block;
            color: #985d73;
            text-decoration: none;
            font-weight: 700;
            font-size: 10px;
            padding: 8px 11px;
            background: #f8eff2;
            border-radius: 7px;
        }

        .btn-detail:hover {
            background: #f0dfe6;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
            color: #a09299;
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .empty-state h4 {
            color: #55444e;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .empty-state p { font-size: 11px; }

        @media(max-width: 1100px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 65px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 13px;
                text-align: center;
            }

            .brand-subtitle,
            .menu-label,
            .menu a span,
            .sidebar-bottom span {
                display: none;
            }

            .menu a {
                text-align: center;
                padding: 13px 5px;
                font-size: 11px;
            }

            .main {
                margin-left: 65px;
                padding: 22px 15px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card { padding: 15px; }
            .stat-card h2 { font-size: 22px; }
            .topbar { align-items: flex-start; }
            .profile { display: none; }
            .content-card { padding: 17px; }
        }
    </style>
    @include('owner.partials.sidebar-styles')
</head>

<body>

    @include('owner.partials.sidebar')

    <main class="main">

        <div class="topbar">
            <div>
                <div class="breadcrumb">Overview / Maintenance Reports</div>
                <h1 class="page-title">Maintenance Reports</h1>
                <p class="page-subtitle">
                    Receive and manage reports submitted by your tenants.
                </p>
            </div>

            <div class="profile">
                {{ auth()->user()->name }}
                <small>Property Owner</small>
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $totalReports = $reports->count();

            $pendingCount = $reports->whereIn('status', [
                'pending',
                'acknowledged'
            ])->count();

            $processCount = $reports->whereIn('status', [
                'in_progress',
                'inspection',
                'waiting_approval',
                'revision'
            ])->count();

            $completedCount = $reports->where('status', 'completed')->count();
        @endphp

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">▣</div>
                <p>Total Reports</p>
                <h2>{{ $totalReports }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">◷</div>
                <p>Pending Reports</p>
                <h2>{{ $pendingCount }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⚙</div>
                <p>In Progress</p>
                <h2>{{ $processCount }}</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✓</div>
                <p>Completed</p>
                <h2>{{ $completedCount }}</h2>
            </div>

        </section>

        <section class="content-card">

            <div class="content-header">
                <div>
                    <h3>All Maintenance Reports</h3>
                    <p>Monitor and manage reports submitted by your tenants.</p>
                </div>
            </div>

            <div class="filters">

                <input
                    type="text"
                    id="searchReport"
                    placeholder="Search report, room, property..."
                >

                <select id="filterStatus">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="acknowledged">Acknowledged</option>
                    <option value="in_progress">In Progress</option>
                    <option value="inspection">Inspection</option>
                    <option value="waiting_approval">Waiting Approval</option>
                    <option value="revision">Revision</option>
                    <option value="completed">Completed</option>
                    <option value="rejected">Rejected</option>
                    <option value="unsubstantiated">Unsubstantiated</option>
                </select>

                <select id="filterUrgency">
                    <option value="">All Urgency</option>
                    <option value="normal">Normal</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                </select>

            </div>

            <div class="table-wrap">

                <table>
                    <thead>
                        <tr>
                            <th>REPORT</th>
                            <th>PROPERTY / ROOM</th>
                            <th>CATEGORY</th>
                            <th>REPORTER</th>
                            <th>URGENCY</th>
                            <th>STATUS</th>
                            <th>DATE</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>

                    <tbody id="reportTable">

                        @forelse($reports as $report)

                            <tr class="report-row"
                                data-status="{{ $report->status }}"
                                data-urgency="{{ $report->urgency }}">

                                <td>
                                    <div class="report-title">
                                        {{ $report->title }}
                                    </div>
                                    <div class="report-id">
                                        REPORT #{{ str_pad($report->id, 4, '0', STR_PAD_LEFT) }}
                                    </div>
                                </td>

                                <td>
                                    <strong>{{ $report->property->name ?? '-' }}</strong>
                                    <br>
                                    <small>{{ $report->room->room_number ?? '-' }}</small>
                                </td>

                                <td>{{ ucfirst($report->category) }}</td>

                                <td>
                                    {{ $report->reporter->name ?? 'Akun tidak tersedia' }}
                                </td>

                                <td>
                                    <span class="urgency-{{ $report->urgency }}">
                                        {{ ucfirst($report->urgency) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge status-{{ $report->status }}">
                                        {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $report->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    <a href="{{ route('owner.reports.show', $report->id) }}"
                                       class="btn-detail">
                                        View Details →
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <div class="empty-icon">▣</div>
                                        <h4>No Reports Yet</h4>
                                        <p>There are currently no maintenance reports to display.</p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                        <tr id="noSearchResult" style="display:none;">
                            <td colspan="8">
                                <div class="empty-state">
                                    <h4>No Matching Reports</h4>
                                    <p>Try changing your search or filters.</p>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>

            </div>

        </section>

    </main>

    <script>
        const searchInput = document.getElementById('searchReport');
        const statusFilter = document.getElementById('filterStatus');
        const urgencyFilter = document.getElementById('filterUrgency');

        function filterReports() {
            const search = searchInput.value.toLowerCase();
            const status = statusFilter.value;
            const urgency = urgencyFilter.value;

            const rows = document.querySelectorAll('.report-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();

                const matchesSearch = text.includes(search);
                const matchesStatus = !status || row.dataset.status === status;
                const matchesUrgency = !urgency || row.dataset.urgency === urgency;

                if (matchesSearch && matchesStatus && matchesUrgency) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            const noResult = document.getElementById('noSearchResult');

            if (noResult) {
                noResult.style.display =
                    rows.length > 0 && visibleCount === 0 ? '' : 'none';
            }
        }

        searchInput.addEventListener('input', filterReports);
        statusFilter.addEventListener('change', filterReports);
        urgencyFilter.addEventListener('change', filterReports);
    </script>

</body>
</html>
