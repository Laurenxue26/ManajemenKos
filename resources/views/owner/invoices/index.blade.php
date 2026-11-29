
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Management | INNORA</title>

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
            transition: .2s;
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

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
        }

        .page-heading h3 {
            font-size: 17px;
            margin-bottom: 6px;
        }

        .page-heading p {
            font-size: 11px;
            color: #95848e;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 9px;
            padding: 12px 17px;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-primary {
            background: #805064;
            color: white;
        }

        .btn-primary:hover {
            background: #603b4d;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: white;
            padding: 20px;
            border: 1px solid #eee5ea;
            border-radius: 13px;
        }

        .summary-card span {
            color: #95848e;
            font-size: 11px;
        }

        .summary-card h2 {
            font-size: 25px;
            margin-top: 12px;
        }

        .table-card {
            background: white;
            border: 1px solid #eee5ea;
            border-radius: 13px;
            padding: 23px;
        }

        .table-title {
            font-size: 15px;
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
            font-size: 10px;
            color: #95848e;
            font-weight: 700;
            padding: 14px 12px;
            background: #faf7f8;
        }

        td {
            padding: 16px 12px;
            font-size: 11px;
            border-bottom: 1px solid #f0e9ed;
            vertical-align: middle;
        }

        .invoice-number {
            font-weight: 700;
            color: #805064;
        }

        .tenant-name {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .muted {
            color: #95848e;
            font-size: 10px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-unpaid {
            background: #fff2d9;
            color: #9b6b17;
        }

        .status-waiting {
            background: #e9e5f8;
            color: #66529b;
        }

        .status-paid {
            background: #e2f3e9;
            color: #34744d;
        }

        .status-rejected {
            background: #fbe5e5;
            color: #a94444;
        }

        .status-overdue {
            background: #f9e2e8;
            color: #a23f5c;
        }

        .action-link {
            color: #805064;
            font-weight: 700;
            text-decoration: none;
            font-size: 10px;
        }

        .action-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
            color: #95848e;
            font-size: 12px;
        }

        .empty-state h3 {
            color: #30242c;
            font-size: 15px;
            margin-bottom: 9px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 11px;
        }

        .alert-success {
            background: #e2f3e9;
            color: #34744d;
        }

        .alert-error {
            background: #fbe5e5;
            color: #a94444;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
        }

        .pagination a,
        .pagination span {
            color: #805064;
            text-decoration: none;
            padding: 5px;
        }

        @media(max-width: 900px) {
            .summary-grid {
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

            .topbar h2 {
                font-size: 18px;
            }

            .profile {
                font-size: 10px;
                padding: 9px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .summary-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .summary-card {
                padding: 15px;
            }

            .summary-card h2 {
                font-size: 20px;
            }

            .table-card {
                padding: 15px;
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
            <h2>Finance Management</h2>
            <p>Manage rental invoices and tenant payments.</p>
        </div>

        <div class="profile">
            ♙ &nbsp; {{ auth()->user()->name }}
        </div>
    </header>


    <div class="page-heading">

        <div>
            <h3>Invoice Management</h3>
            <p>Monitor and manage rental invoices for your properties.</p>
        </div>

        <a href="{{ route('owner.invoices.create') }}" class="btn btn-primary">
            + Create Invoice
        </a>

    </div>


    <!-- NOTIFICATIONS -->

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif


    <!-- SUMMARY -->

    <section class="summary-grid">

        <div class="summary-card">
            <span>Total Invoices</span>
            <h2>{{ $invoices->total() }}</h2>
        </div>

        <div class="summary-card">
            <span>Waiting Payment / Verification</span>
            <h2>
                {{ $invoices->getCollection()->whereIn('status', ['unpaid', 'waiting_verification'])->count() }}
            </h2>
        </div>

        <div class="summary-card">
            <span>Paid Invoices</span>
            <h2>
                {{ $invoices->getCollection()->where('status', 'paid')->count() }}
            </h2>
        </div>

    </section>


    <!-- INVOICE TABLE -->

    <section class="table-card">

        <h3 class="table-title">Invoice List</h3>

        @if($invoices->count() > 0)

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>INVOICE NUMBER</th>
                            <th>TENANT</th>
                            <th>PROPERTY / ROOM</th>
                            <th>PERIOD</th>
                            <th>AMOUNT</th>
                            <th>DUE DATE</th>
                            <th>STATUS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($invoices as $invoice)

                            @php
                                $statusLabels = [
                                    'unpaid' => 'Unpaid',
                                    'waiting_verification' => 'Waiting Verification',
                                    'paid' => 'Paid',
                                    'rejected' => 'Rejected',
                                    'overdue' => 'Overdue',
                                ];

                                $statusClasses = [
                                    'unpaid' => 'status-unpaid',
                                    'waiting_verification' => 'status-waiting',
                                    'paid' => 'status-paid',
                                    'rejected' => 'status-rejected',
                                    'overdue' => 'status-overdue',
                                ];
                            @endphp

                            <tr>

                                <td>
                                    <span class="invoice-number">
                                        {{ $invoice->invoice_number }}
                                    </span>
                                </td>

                                <td>
                                    <div class="tenant-name">
                                        {{ $invoice->tenant->name ?? 'Tenant unavailable' }}
                                    </div>

                                    <div class="muted">
                                        {{ $invoice->tenant->email ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="tenant-name">
                                        {{ $invoice->property->name ?? '-' }}
                                    </div>

                                    <div class="muted">
                                        Room {{ $invoice->room->room_number ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $invoice->billing_period_start->format('d M Y') }}
                                    <br>
                                    <span class="muted">
                                        to {{ $invoice->billing_period_end->format('d M Y') }}
                                    </span>
                                </td>

                                <td>
                                    <strong>
                                        Rp {{ number_format((float) $invoice->amount, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $invoice->due_date->format('d M Y') }}
                                </td>

                                <td>
                                    <span class="status {{ $statusClasses[$invoice->status] ?? 'status-unpaid' }}">
                                        {{ $statusLabels[$invoice->status] ?? ucfirst($invoice->status) }}
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('owner.invoices.show', $invoice->id) }}"
                                        class="action-link">
                                        View Details
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="pagination">
                {{ $invoices->links() }}
            </div>

        @else

            <div class="empty-state">
                <h3>No Invoices Yet</h3>
                <p>You haven't created any rental invoices.</p>
                <p style="margin-top:8px;">Create your first invoice to get started.</p>
            </div>

        @endif

    </section>

</main>

</body>
</html>
