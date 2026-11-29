
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Invoice | INNORA</title>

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

        .form-card {
            background: white;
            border: 1px solid #eee5ea;
            border-radius: 14px;
            padding: 28px;
            max-width: 900px;
        }

        .form-title {
            margin-bottom: 25px;
        }

        .form-title h3 {
            font-size: 17px;
            margin-bottom: 7px;
        }

        .form-title p {
            color: #95848e;
            font-size: 11px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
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
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e9dfe4;
            border-radius: 9px;
            background: #fff;
            color: #30242c;
            font-size: 12px;
            outline: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #805064;
        }

        input:disabled,
        select:disabled {
            background: #f5f1f3;
            color: #95848e;
            cursor: not-allowed;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .hint {
            display: block;
            font-size: 10px;
            color: #95848e;
            margin-top: 7px;
        }

        .error {
            color: #b34458;
            font-size: 10px;
            margin-top: 6px;
        }

        .tenant-info {
            background: #f8f2f5;
            border: 1px solid #eadce3;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .tenant-info strong {
            display: block;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .tenant-info p {
            font-size: 11px;
            color: #805064;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 15px;
        }

        .btn {
            display: inline-block;
            border: none;
            text-decoration: none;
            border-radius: 9px;
            padding: 13px 19px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-primary {
            background: #805064;
            color: white;
        }

        .btn-primary:hover {
            background: #603b4d;
        }

        .btn-secondary {
            background: #f2eaee;
            color: #805064;
        }

        .alert-error {
            background: #fbe5e5;
            color: #a94444;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 11px;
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

            .form-card {
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions .btn {
                text-align: center;
                width: 100%;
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
            <h2>Create Invoice</h2>
            <p>Create a new rental invoice for your tenant.</p>
        </div>

        <div class="profile">
            ♙ &nbsp; {{ auth()->user()->name }}
        </div>
    </header>


    <section class="form-card">

        <div class="form-title">
            <h3>New Rental Invoice</h3>
            <p>Complete the information below to create a rental bill.</p>
        </div>


        @if($errors->any())
            <div class="alert-error">
                <strong>Please check the following:</strong>
                <ul style="padding-left:18px; margin-top:8px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('owner.invoices.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <!-- PROPERTY -->

                <div class="form-group">

                    <label for="property_id">Property</label>

                    <select name="property_id" id="property_id" required>
                        <option value="">Select Property</option>

                        @foreach($properties as $property)
                            <option
                                value="{{ $property->id }}"
                                {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                {{ $property->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('property_id')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- ROOM -->

                <div class="form-group">

                    <label for="room_id">Room</label>

                    <select name="room_id" id="room_id" required disabled>
                        <option value="">Select Property First</option>

                        @foreach($properties as $property)
                            @foreach($property->rooms as $room)

                                @php
                                    $activeOccupancy = $room->activeOccupancy;
                                    $activeTenant = $activeOccupancy?->tenant;
                                @endphp

                                @if($activeTenant && $activeTenant->role === 'tenant' && $activeTenant->is_active)

                                    <option
                                        value="{{ $room->id }}"
                                        data-property="{{ $property->id }}"
                                        data-tenant="{{ $activeTenant->name }}"
                                        data-email="{{ $activeTenant->email }}"
                                        data-rent="{{ $room->rent_price }}"
                                        {{ old('room_id') == $room->id ? 'selected' : '' }}>

                                        {{ $room->room_number }}

                                    </option>

                                @endif

                            @endforeach
                        @endforeach

                    </select>

                    <span class="hint">Only occupied rooms with active tenants are available.</span>

                    @error('room_id')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- TENANT INFORMATION -->

                <div class="form-group full">

                    <div class="tenant-info">

                        <strong>Tenant Information</strong>

                        <p id="tenantName">Select a room to display tenant information.</p>

                        <p id="tenantEmail" style="margin-top:5px;"></p>

                    </div>

                </div>


                <!-- BILLING PERIOD START -->

                <div class="form-group">

                    <label for="billing_period_start">Billing Period Start</label>

                    <input
                        type="date"
                        name="billing_period_start"
                        id="billing_period_start"
                        value="{{ old('billing_period_start', now()->startOfMonth()->format('Y-m-d')) }}"
                        required>

                    @error('billing_period_start')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- BILLING PERIOD END -->

                <div class="form-group">

                    <label for="billing_period_end">Billing Period End</label>

                    <input
                        type="date"
                        name="billing_period_end"
                        id="billing_period_end"
                        value="{{ old('billing_period_end', now()->endOfMonth()->format('Y-m-d')) }}"
                        required>

                    @error('billing_period_end')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- ISSUED DATE -->

                <div class="form-group">

                    <label for="issued_at">Invoice Date</label>

                    <input
                        type="date"
                        name="issued_at"
                        id="issued_at"
                        value="{{ old('issued_at', now()->format('Y-m-d')) }}"
                        required>

                    @error('issued_at')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- DUE DATE -->

                <div class="form-group">

                    <label for="due_date">Due Date</label>

                    <input
                        type="date"
                        name="due_date"
                        id="due_date"
                        value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}"
                        required>

                    @error('due_date')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- AMOUNT -->

                <div class="form-group full">

                    <label for="amount">Invoice Amount (Rp)</label>

                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        min="1"
                        step="1"
                        value="{{ old('amount') }}"
                        placeholder="Example: 1500000"
                        required>

                    <span class="hint">Room rent price can be used as a starting value. You can adjust the amount if needed.</span>

                    @error('amount')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>


                <!-- DESCRIPTION -->

                <div class="form-group full">

                    <label for="description">Invoice Description</label>

                    <textarea
                        name="description"
                        id="description"
                        placeholder="Example: Monthly rental payment for November 2026.">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

            </div>


            <div class="form-actions">

                <a href="{{ route('owner.invoices.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Create Invoice
                </button>

            </div>

        </form>

    </section>

</main>


<script>

    const propertySelect = document.getElementById('property_id');
    const roomSelect = document.getElementById('room_id');

    const tenantName = document.getElementById('tenantName');
    const tenantEmail = document.getElementById('tenantEmail');
    const amountInput = document.getElementById('amount');

    const oldRoomId = @json(old('room_id'));

    const allRoomOptions = Array.from(roomSelect.options)
        .filter(option => option.value !== '');

    function updateRooms() {

        const propertyId = propertySelect.value;

        roomSelect.innerHTML = '<option value="">Select Room</option>';

        tenantName.textContent = 'Select a room to display tenant information.';
        tenantEmail.textContent = '';

        amountInput.value = '';

        if (!propertyId) {
            roomSelect.disabled = true;
            return;
        }

        const availableRooms = allRoomOptions.filter(option =>
            option.dataset.property === propertyId
        );

        availableRooms.forEach(option => {
            roomSelect.appendChild(option.cloneNode(true));
        });

        roomSelect.disabled = availableRooms.length === 0;

        if (availableRooms.length === 0) {
            roomSelect.innerHTML = '<option value="">No eligible rooms available</option>';
        }

        if (oldRoomId) {
            roomSelect.value = oldRoomId;
            updateTenant();
        }

    }

    function updateTenant() {

        const selectedOption = roomSelect.options[roomSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            tenantName.textContent = 'Select a room to display tenant information.';
            tenantEmail.textContent = '';
            amountInput.value = '';
            return;
        }

        tenantName.textContent = 'Tenant: ' + selectedOption.dataset.tenant;
        tenantEmail.textContent = 'Email: ' + selectedOption.dataset.email;

        if (selectedOption.dataset.rent) {
            amountInput.value = Math.round(Number(selectedOption.dataset.rent));
        }

    }

    propertySelect.addEventListener('change', updateRooms);
    roomSelect.addEventListener('change', updateTenant);

    updateRooms();

</script>

</body>
</html>
