
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Details | INNORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Plus Jakarta Sans',sans-serif; }
        body { background:#f6f2f4; color:#30252c; }

        .sidebar {
            width:245px; height:100vh; background:#241b22; color:white;
            position:fixed; left:0; top:0; padding:30px 20px;
            display:flex; flex-direction:column;
        }

        .brand { font-size:25px; font-weight:800; letter-spacing:2px; }
        .brand span { color:#c18b9c; }
        .brand-subtitle { font-size:10px; color:#aa9ba4; letter-spacing:2px; margin-bottom:40px; }
        .menu-label { font-size:10px; color:#9f8d97; font-weight:700; letter-spacing:1.5px; margin:20px 0 12px 10px; }

        .menu a {
            display:block; text-decoration:none; color:#c8bbc2;
            padding:13px 14px; margin-bottom:7px; border-radius:10px; font-size:12px;
        }

        .menu a:hover, .menu a.active { background:#49303e; color:white; }
        .menu a.active { border-left:3px solid #c18b9c; }
        .sidebar-bottom { margin-top:auto; }
        .sidebar-bottom button { background:none; border:none; color:#c8bbc2; font-size:12px; cursor:pointer; padding:12px; }

        .main { margin-left:245px; padding:35px 40px; min-height:100vh; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; gap:15px; }
        .breadcrumb { color:#998891; font-size:11px; margin-bottom:8px; }
        .page-title { font-size:25px; font-weight:800; }
        .page-subtitle { color:#95858e; font-size:12px; margin-top:7px; }
        .profile { background:white; padding:10px 16px; border-radius:12px; font-size:12px; font-weight:700; }
        .profile small { display:block; font-size:10px; color:#a18e98; font-weight:400; margin-top:3px; }

        .back-link { display:inline-block; margin-bottom:22px; color:#985d73; text-decoration:none; font-size:12px; font-weight:700; }

        .alert-success, .alert-error { padding:14px 18px; border-radius:10px; font-size:12px; margin-bottom:20px; }
        .alert-success { background:#e7f5ed; color:#267447; }
        .alert-error { background:#fbe8e9; color:#a33d48; }

        .layout { display:grid; grid-template-columns:minmax(0,1.6fr) minmax(280px,1fr); gap:20px; align-items:start; }
        .card { background:white; border-radius:16px; padding:24px; margin-bottom:20px; box-shadow:0 5px 20px rgba(40,20,30,.035); }
        .card h3 { font-size:15px; font-weight:800; margin-bottom:20px; color:#392832; }

        .report-heading { display:flex; justify-content:space-between; gap:15px; align-items:flex-start; margin-bottom:20px; }
        .report-heading h2 { font-size:20px; margin-bottom:7px; }
        .report-id { color:#a09299; font-size:10px; }

        .badge { display:inline-block; padding:7px 11px; border-radius:20px; font-size:10px; font-weight:700; white-space:nowrap; }
        .status-pending { background:#fff2d9; color:#a87622; }
        .status-acknowledged { background:#e9e5f7; color:#7155a4; }
        .status-in_progress,.status-inspection { background:#e3efff; color:#4673aa; }
        .status-waiting_approval { background:#f4e7f5; color:#92539a; }
        .status-revision { background:#fff0e2; color:#b66b31; }
        .status-completed { background:#e3f4e9; color:#43845b; }
        .status-rejected,.status-unsubstantiated { background:#fbe8e9; color:#b34e59; }

        .urgency-normal { color:#66846c; font-weight:700; }
        .urgency-medium { color:#b18539; font-weight:700; }
        .urgency-high { color:#d07839; font-weight:700; }
        .urgency-urgent { color:#bd3e4a; font-weight:800; }

        .description { background:#fcfafb; padding:18px; border-radius:11px; font-size:12px; line-height:1.9; color:#65545e; white-space:pre-line; }
        .info-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:20px; }
        .info-item small { display:block; color:#a09299; font-size:10px; margin-bottom:7px; }
        .info-item strong { font-size:12px; color:#493541; overflow-wrap:anywhere; }

        .photo-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:12px; }
        .photo-item img { width:100%; height:155px; object-fit:cover; border-radius:10px; background:#f6f2f4; }
        .photo-item p { font-size:10px; color:#8d7d86; margin-top:7px; }

        .no-data { font-size:11px; color:#a09299; padding:15px; background:#fcfafb; border-radius:10px; line-height:1.7; }

        .form-group { margin-bottom:17px; }
        .form-group label { display:block; font-size:11px; font-weight:700; margin-bottom:8px; color:#65545e; }
        .form-group select,.form-group textarea {
            width:100%; padding:12px; border:1px solid #eee6ea;
            border-radius:9px; background:#fcfafb; font-size:11px; color:#55444e; outline:none;
        }
        .form-group textarea { resize:vertical; min-height:95px; }
        .btn-primary {
            width:100%; padding:13px; border:none; border-radius:9px;
            background:#49303e; color:white; font-size:11px; font-weight:700; cursor:pointer;
        }
        .btn-primary:hover { background:#624153; }

        .history-item { position:relative; padding:0 0 22px 20px; border-left:2px solid #eadde3; }
        .history-item:last-child { border-left-color:transparent; padding-bottom:0; }
        .history-dot { position:absolute; width:9px; height:9px; border-radius:50%; background:#b77c8e; left:-5.5px; top:3px; }
        .history-item strong { font-size:11px; color:#493541; }
        .history-item p { font-size:10px; color:#8d7d86; margin-top:5px; line-height:1.6; }
        .history-item small { display:block; font-size:9px; color:#ad9da5; margin-top:5px; }

        @media(max-width:1050px) {
            .layout { grid-template-columns:1fr; }
        }

        @media(max-width:700px) {
            .sidebar { width:65px; padding:20px 8px; }
            .brand { font-size:13px; text-align:center; }
            .brand-subtitle,.menu-label,.menu a span,.sidebar-bottom span { display:none; }
            .menu a { text-align:center; padding:13px 5px; }
            .main { margin-left:65px; padding:22px 15px; }
            .profile { display:none; }
            .info-grid { grid-template-columns:1fr; }
            .card { padding:18px; }
        }
    </style>
    @include('owner.partials.sidebar-styles')
</head>

<body>

@include('owner.partials.sidebar')

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">Overview / Maintenance Reports / Details</div>
            <h1 class="page-title">Report Details</h1>
            <p class="page-subtitle">Review and manage tenant maintenance reports.</p>
        </div>

        <div class="profile">
            {{ auth()->user()->name }}
            <small>Property Owner</small>
        </div>
    </div>

    <a href="{{ route('owner.reports.index') }}" class="back-link">
        ← Back to Maintenance Reports
    </a>

    @if(session('success'))
        <div class="alert-success">✓ {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="layout">

        <div>

            <section class="card">
                <div class="report-heading">
                    <div>
                        <h2>{{ $report->title }}</h2>
                        <div class="report-id">
                            REPORT #{{ str_pad($report->id, 4, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>

                    <span class="badge status-{{ $report->status }}">
                        {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                    </span>
                </div>

                <h3>Report Description</h3>
                <div class="description">{{ $report->description }}</div>
            </section>

            <section class="card">
                <h3>Report Information</h3>

                <div class="info-grid">
                    <div class="info-item">
                        <small>Property</small>
                        <strong>{{ $report->property->name ?? '-' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Room Number</small>
                        <strong>{{ $report->room->room_number ?? '-' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Category</small>
                        <strong>{{ ucfirst($report->category) }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Urgency</small>
                        <strong class="urgency-{{ $report->urgency }}">
                            {{ ucfirst($report->urgency) }}
                        </strong>
                    </div>

                    <div class="info-item">
                        <small>Reporter</small>
                        <strong>{{ $report->reporter->name ?? 'Akun tidak tersedia' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Reporter Email</small>
                        <strong>{{ $report->reporter->email ?? '-' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Assigned Guard</small>
                        <strong>{{ $report->assignedGuard->name ?? 'Belum ada Guard yang mengambil tugas' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Report Date</small>
                        <strong>{{ $report->created_at->format('d M Y, H:i') }}</strong>
                    </div>
                </div>
            </section>

            <section class="card">
                <h3>Report Photos</h3>

                @if($report->photos->count() > 0)
                    <div class="photo-grid">
                        @foreach($report->photos as $photo)
                            <div class="photo-item">
                                <a href="{{ asset('storage/' . $photo->photo_path) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="Report evidence">
                                </a>
                                <p>
                                    {{ ucfirst(str_replace('_', ' ', $photo->photo_type)) }}
                                    @if($photo->description)
                                        - {{ $photo->description }}
                                    @endif
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="no-data">
                        Belum ada foto bukti yang dilampirkan.
                    </div>
                @endif
            </section>

            <section class="card">
                <h3>Report Status History</h3>

                @forelse($report->statusHistories->sortByDesc('created_at') as $history)
                    <div class="history-item">
                        <div class="history-dot"></div>

                        <strong>
                            {{ ucfirst(str_replace('_', ' ', $history->new_status)) }}
                        </strong>

                        <p>{{ $history->notes ?: 'Status laporan diperbarui.' }}</p>

                        <small>
                            {{ $history->changedBy->name ?? 'System' }}
                            · {{ $history->created_at->format('d M Y, H:i') }}
                        </small>
                    </div>
                @empty
                    <div class="no-data">Belum ada riwayat perubahan status.</div>
                @endforelse
            </section>

        </div>

        <div>

            <section class="card">
                <h3>Manage Report</h3>

                @if($report->status === 'pending')

                    <p style="font-size:11px;color:#8d7d86;margin-bottom:18px;line-height:1.7;">
                        Laporan baru diterima. Owner dapat mengonfirmasi bahwa laporan sudah diketahui.
                    </p>

                    <form action="{{ route('owner.reports.updateStatus', $report->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="acknowledged">

                        <div class="form-group">
                            <label for="notes">Notes / Explanation</label>
                            <textarea name="notes" id="notes" placeholder="Write notes about this report..."></textarea>
                        </div>

                        <button type="submit" class="btn-primary">
                            Acknowledge Report
                        </button>
                    </form>

                @elseif($report->status === 'waiting_approval')

                    <p style="font-size:11px;color:#8d7d86;margin-bottom:18px;line-height:1.7;">
                        Guard telah mengirim hasil penanganan. Periksa hasilnya sebelum menyetujui atau meminta revisi.
                    </p>

                    <form action="{{ route('owner.reports.updateStatus', $report->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="form-group">
                            <label for="status">Owner Decision</label>
                            <select name="status" id="status" required>
                                <option value="completed">Approve - Completed</option>
                                <option value="revision">Request Revision</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes / Explanation</label>
                            <textarea name="notes" id="notes" placeholder="Write approval notes or revision instructions..."></textarea>
                        </div>

                        <button type="submit" class="btn-primary">
                            Submit Decision
                        </button>
                    </form>

                @else

                    <div class="no-data">
                        Tidak ada tindakan Owner yang tersedia untuk status laporan saat ini. Owner tetap dapat memantau perkembangan laporan.
                    </div>

                @endif
            </section>

            <section class="card">
                <h3>Report Summary</h3>

                <div class="info-item" style="margin-bottom:18px;">
                    <small>Current Status</small>
                    <strong>{{ ucfirst(str_replace('_', ' ', $report->status)) }}</strong>
                </div>

                <div class="info-item" style="margin-bottom:18px;">
                    <small>Last Updated</small>
                    <strong>{{ $report->updated_at->format('d M Y, H:i') }}</strong>
                </div>

                <div class="info-item">
                    <small>Completion Date</small>
                    <strong>
                        {{ $report->completed_at ? $report->completed_at->format('d M Y, H:i') : 'Not completed' }}
                    </strong>
                </div>
            </section>

        </div>

    </div>

</main>

</body>
</html>
