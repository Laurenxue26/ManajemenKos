
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Requests | INNORA</title>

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
            margin-bottom: 30px;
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
            padding: 26px 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #ead9e0;
            font-size: 12px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            border: 1px solid #eee5ea;
        }

        .stat-label {
            color: #95848e;
            font-size: 11px;
        }

        .stat-number {
            font-size: 28px;
            margin-top: 12px;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            border: 1px solid #eee5ea;
        }

        .section-title {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            color: #95848e;
            font-size: 10px;
            letter-spacing: 0.5px;
            padding: 14px 12px;
            background: #faf7f9;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #f0e9ed;
            font-size: 11px;
            vertical-align: middle;
        }

        .muted {
            color: #95848e;
            font-size: 10px;
            margin-top: 5px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .pending {
            background: #fff2d9;
            color: #98651b;
        }

        .approved {
            background: #e4f4e9;
            color: #34774a;
        }

        .rejected {
            background: #fce8e9;
            color: #a23c45;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 125px;
        }

        .btn {
            border: none;
            border-radius: 7px;
            padding: 9px 12px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
        }

        .btn-approve {
            background: #704456;
            color: white;
        }

        .btn-reject {
            background: #f8e8e9;
            color: #a23c45;
        }

        .btn-approve:hover {
            background: #543344;
        }

        .btn-reject:hover {
            background: #f1d4d6;
        }

        .note-input {
            width: 100%;
            padding: 8px;
            border: 1px solid #e8dce2;
            border-radius: 7px;
            font-size: 10px;
            margin-bottom: 7px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .success {
            background: #e9f5ed;
            color: #28633c;
        }

        .error {
            background: #fcebec;
            color: #a13b45;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #95848e;
            font-size: 12px;
        }

        .empty strong {
            display: block;
            color: #493541;
            font-size: 15px;
            margin-bottom: 8px;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: 1fr 1fr;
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

            .topbar h2 {
                font-size: 18px;
            }

            .profile {
                font-size: 10px;
                padding: 9px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .table-card {
                padding: 16px;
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
            <h2>Registration Requests</h2>
            <p>Review and manage new tenant registration requests.</p>
        </div>

        <div class="profile">
            ♙ &nbsp; {{ auth()->user()->name }}
        </div>

    </header>


    <section class="welcome">

        <h2>Tenant Registration Management</h2>

        <p>Review applications before granting access to your property.</p>

    </section>


    @if(session('success'))
        <div class="alert success">
            ✓ &nbsp; {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    <section class="stats">

        <div class="card">
            <div class="stat-label">TOTAL REQUESTS</div>
            <div class="stat-number">{{ $requests->count() }}</div>
        </div>

        <div class="card">
            <div class="stat-label">PENDING APPROVAL</div>
            <div class="stat-number">
                {{ $requests->where('status', 'pending')->count() }}
            </div>
        </div>

        <div class="card">
            <div class="stat-label">PROCESSED REQUESTS</div>
            <div class="stat-number">
                {{ $requests->whereIn('status', ['approved', 'rejected'])->count() }}
            </div>
        </div>

    </section>


    <section class="table-card">

        <h3 class="section-title">Registration List</h3>

        @if($requests->isEmpty())

            <div class="empty">
                <strong>No Registration Requests Yet</strong>
                There are currently no tenant registration requests.
            </div>

        @else

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>APPLICANT</th>
                            <th>PROPERTY</th>
                            <th>ROOM</th>
                            <th>CHECK-IN</th>
                            <th>STATUS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($requests as $registration)

                            <tr>

                                <td>
                                    <strong>{{ $registration->name }}</strong>
                                    <div class="muted">{{ $registration->email }}</div>
                                    <div class="muted">{{ $registration->phone ?? 'No phone number' }}</div>
                                </td>

                                <td>
                                    {{ $registration->property->name ?? 'Property unavailable' }}
                                </td>

                                <td>
                                    {{ $registration->room->room_number ?? 'Room unavailable' }}
                                </td>

                                <td>
                                    {{ $registration->requested_check_in
                                        ? $registration->requested_check_in->format('d M Y')
                                        : '-' }}
                                </td>

                                <td>

                                    @if($registration->status === 'pending')
                                        <span class="status pending">Pending</span>
                                    @elseif($registration->status === 'approved')
                                        <span class="status approved">Approved</span>
                                    @else
                                        <span class="status rejected">Rejected</span>
                                    @endif

                                </td>

                                <td>

                                    @if($registration->status === 'pending')

                                        <div class="actions">

                                            <form action="{{ route('owner.registrations.approve', $registration->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Approve this tenant registration?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn btn-approve">
                                                    Approve
                                                </button>

                                            </form>

                                            <form action="{{ route('owner.registrations.reject', $registration->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Reject this tenant registration?')">

                                                @csrf
                                                @method('PATCH')

                                                <input
                                                    type="text"
                                                    name="owner_notes"
                                                    class="note-input"
                                                    maxlength="1000"
                                                    placeholder="Reason (optional)"
                                                >

                                                <button type="submit" class="btn btn-reject">
                                                    Reject
                                                </button>

                                            </form>

                                        </div>

                                    @else

                                        <div class="muted">
                                            {{ $registration->reviewed_at
                                                ? $registration->reviewed_at->format('d M Y H:i')
                                                : 'Already processed' }}
                                        </div>

                                        @if($registration->owner_notes)
                                            <div class="muted">
                                                Note: {{ $registration->owner_notes }}
                                            </div>
                                        @endif

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </section>

</main>

</body>
</html>
