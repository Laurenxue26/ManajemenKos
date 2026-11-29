
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Report | INNORA</title>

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
            width: 245px;
            height: 100vh;
            position: fixed;
            background: #241b22;
            color: white;
            padding: 30px 18px;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .logo span {
            color: #c18b9c;
        }

        .subtitle {
            color: #a58f9b;
            font-size: 9px;
            letter-spacing: 2px;
            margin-bottom: 40px;
        }

        .menu-title {
            color: #9f8995;
            font-size: 10px;
            letter-spacing: 2px;
            padding: 15px 10px;
        }

        .menu a {
            display: block;
            color: #c8b8c1;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 12px;
        }

        .menu a:hover,
        .menu a.active {
            background: #704456;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 35px 40px;
        }

        .breadcrumb {
            font-size: 11px;
            color: #a18e98;
            margin-bottom: 9px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 800;
        }

        .page-subtitle {
            color: #95858e;
            font-size: 12px;
            margin-top: 7px;
            margin-bottom: 28px;
        }

        .form-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            max-width: 950px;
            box-shadow: 0 5px 20px rgba(40,20,30,.035);
        }

        .form-heading {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0e9ed;
        }

        .form-heading h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .form-heading p {
            font-size: 11px;
            color: #a09299;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #55444e;
        }

        .required {
            color: #b84b60;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #eee5ea;
            border-radius: 9px;
            background: #fcfafb;
            color: #493640;
            font-size: 11px;
            outline: none;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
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
        }

        .error {
            color: #b84b60;
            font-size: 10px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #f0e9ed;
            padding-top: 23px;
            margin-top: 10px;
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

        .alert-error {
            background: #fbe8e9;
            color: #a33d48;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 11px;
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 65px;
                padding: 20px 8px;
            }

            .logo {
                font-size: 12px;
                text-align: center;
            }

            .subtitle,
            .menu-title {
                display: none;
            }

            .menu a {
                font-size: 0;
                text-align: center;
                padding: 13px 5px;
            }

            .main {
                margin-left: 65px;
                padding: 22px 15px;
            }

            .form-card {
                padding: 20px 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-group.full {
                grid-column: auto;
            }

            .page-title {
                font-size: 21px;
            }
        }
    </style>
    @include('owner.partials.sidebar-styles')
</head>

<body>

@include('owner.partials.sidebar')


<main class="main">

    <div class="breadcrumb">
        Overview / Maintenance Reports / Create Report
    </div>

    <h1 class="page-title">Create Maintenance Report</h1>

    <p class="page-subtitle">
        Create a new report to record a problem in your property.
    </p>


    <section class="form-card">

        <div class="form-heading">
            <h3>Report Information</h3>
            <p>Fill in the details below to create a maintenance report.</p>
        </div>


        @if($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="padding-left:18px; margin-top:8px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('owner.reports.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Property <span class="required">*</span></label>

                    <select name="property_id" id="property_id" required>
                        <option value="">Select Property</option>

                        @foreach($properties as $property)
                            <option value="{{ $property->id }}"
                                {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                {{ $property->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="hint">Select the property where the problem occurred.</div>
                </div>


                <div class="form-group">
                    <label>Room <span class="required">*</span></label>

                    <select name="room_id" id="room_id" required>
                        <option value="">Select Room</option>

                        @foreach($properties as $property)
                            @foreach($property->rooms as $room)
                                <option
                                    value="{{ $room->id }}"
                                    data-property="{{ $property->id }}"
                                    {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                    {{ $room->room_number }} — {{ $property->name }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>

                    <div class="hint">Select the room related to this report.</div>
                </div>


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

                    <div class="hint">Choose the urgency level based on the situation.</div>
                </div>


                <div class="form-group full">
                    <label>Report Title <span class="required">*</span></label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Example: AC Room A01 is not working"
                        maxlength="150"
                        required>
                </div>


                <div class="form-group full">
                    <label>Description <span class="required">*</span></label>

                    <textarea
                        name="description"
                        placeholder="Describe the problem in detail..."
                        required>{{ old('description') }}</textarea>

                    <div class="hint">
                        Explain what happened, when it happened, and any relevant details.
                    </div>
                </div>

            </div>


            <div class="form-actions">

                <a href="{{ route('owner.reports.index') }}" class="btn btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn btn-submit">
                    Save Report →
                </button>

            </div>

        </form>

    </section>

</main>


<script>
    const propertySelect = document.getElementById('property_id');
    const roomSelect = document.getElementById('room_id');

    function filterRooms() {
        const selectedProperty = propertySelect.value;
        const options = roomSelect.querySelectorAll('option[data-property]');

        let selectedRoomAvailable = false;

        options.forEach(option => {
            const matches = option.dataset.property === selectedProperty;

            option.hidden = !matches;
            option.disabled = !matches;

            if (matches && option.value === roomSelect.value) {
                selectedRoomAvailable = true;
            }
        });

        if (!selectedRoomAvailable) {
            roomSelect.value = '';
        }

        roomSelect.disabled = !selectedProperty;
    }

    propertySelect.addEventListener('change', filterRooms);

    filterRooms();
</script>

</body>
</html>
