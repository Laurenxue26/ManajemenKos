
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Report | INNORA</title>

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

        .header {
            background: #241b22;
            padding: 20px 7%;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .logo span {
            color: #c18b9c;
        }

        .header small {
            color: #c8b8c1;
            font-size: 11px;
        }

        .main {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            text-decoration: none;
            color: #8b6576;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 800;
        }

        .page-subtitle {
            color: #95858e;
            font-size: 12px;
            margin-top: 8px;
            margin-bottom: 25px;
        }

        .notice {
            background: #f0e6eb;
            border-left: 4px solid #a76e83;
            border-radius: 9px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 11px;
            line-height: 1.7;
            color: #624956;
        }

        .form-card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 5px 20px rgba(40,20,30,.035);
        }

        .form-heading {
            padding-bottom: 20px;
            margin-bottom: 23px;
            border-bottom: 1px solid #f0e9ed;
        }

        .form-heading h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .form-heading p {
            color: #a09299;
            font-size: 11px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #55444e;
            margin-bottom: 9px;
        }

        .required {
            color: #b84b60;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #eee5ea;
            border-radius: 9px;
            background: #fcfafb;
            color: #493640;
            font-size: 11px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #a76e83;
            background: white;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.7;
        }

        .hint {
            color: #a09299;
            font-size: 10px;
            margin-top: 7px;
            line-height: 1.6;
        }

        .alert-error {
            background: #fbe8e9;
            color: #a33d48;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 11px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #f0e9ed;
            padding-top: 22px;
            margin-top: 5px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-cancel {
            background: #f4eef1;
            color: #745d69;
        }

        .btn-submit {
            background: #49303e;
            color: white;
        }

        .btn-submit:hover {
            background: #624153;
        }

        @media(max-width: 600px) {
            .header {
                padding: 18px 20px;
            }

            .main {
                margin: 25px auto;
                padding: 0 14px;
            }

            .form-card {
                padding: 20px 16px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .full {
                grid-column: auto;
            }

            .page-title {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div>
        <div class="logo">INN<span>ORA</span></div>
        <small>SMART KOST MANAGEMENT</small>
    </div>

    <small>Tenant Portal</small>
</header>


<main class="main">

    <a href="{{ route('tenant.dashboard') }}" class="back">
        ← Back to Dashboard
    </a>

    <h1 class="page-title">Submit a Report</h1>

    <p class="page-subtitle">
        Tell us about a problem or situation in your kost.
    </p>

    <div class="notice">
        <strong>Important information</strong><br>
        Your report will be sent to the property management team.
        Your identity will be protected from other tenants.
    </div>


    <section class="form-card">

        <div class="form-heading">
            <h3>Report Information</h3>
            <p>Please provide accurate information about the situation.</p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                <strong>Please check your information:</strong>
                <ul style="padding-left:18px; margin-top:8px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tenant.reports.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Report Category <span class="required">*</span></label>

                    <select name="category" required>
                        <option value="">Select Category</option>
                        <option value="ketertiban" {{ old('category') == 'ketertiban' ? 'selected' : '' }}>Ketertiban</option>
                        <option value="keamanan" {{ old('category') == 'keamanan' ? 'selected' : '' }}>Keamanan</option>
                        <option value="fasilitas" {{ old('category') == 'fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                        <option value="kebersihan" {{ old('category') == 'kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                        <option value="pelanggaran" {{ old('category') == 'pelanggaran' ? 'selected' : '' }}>Pelanggaran Aturan Kos</option>
                        <option value="lainnya" {{ old('category') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Urgency Level <span class="required">*</span></label>

                    <select name="urgency" required>
                        <option value="">Select Urgency</option>
                        <option value="normal" {{ old('urgency') == 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="medium" {{ old('urgency') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('urgency') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ old('urgency') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>

                    <div class="hint">
                        Choose based on how serious the situation is.
                    </div>
                </div>

                <div class="form-group full">
                    <label>Report Title <span class="required">*</span></label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Example: Water leakage in bathroom"
                        maxlength="150"
                        required>
                </div>

                <div class="form-group full">
                    <label>Description <span class="required">*</span></label>

                    <textarea
                        name="description"
                        placeholder="Describe what happened and provide relevant details..."
                        required>{{ old('description') }}</textarea>

                    <div class="hint">
                        Include when and where the problem happened.
                    </div>
                </div>

            </div>

            <div class="actions">
                <a href="{{ route('tenant.dashboard') }}" class="btn btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">
                    Submit Report →
                </button>
            </div>

        </form>

    </section>

</main>

</body>
</html>
