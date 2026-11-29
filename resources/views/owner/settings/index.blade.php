
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | INNORA</title>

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

        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            align-items: start;
        }

        .card {
            background: white;
            padding: 27px;
            border-radius: 14px;
            border: 1px solid #eee5ea;
        }

        .card-header {
            padding-bottom: 20px;
            margin-bottom: 22px;
            border-bottom: 1px solid #f0e9ed;
        }

        .card-header h3 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        .card-header p {
            font-size: 11px;
            color: #95848e;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e8dce2;
            border-radius: 9px;
            outline: none;
            font-size: 12px;
            color: #30242c;
            background: #fff;
        }

        .form-group input:focus {
            border-color: #805064;
            box-shadow: 0 0 0 3px rgba(128, 80, 100, 0.08);
        }

        .form-group small {
            display: block;
            margin-top: 7px;
            color: #a08d97;
            font-size: 10px;
        }

        .btn {
            border: none;
            background: #704456;
            color: white;
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn:hover {
            background: #543344;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #e9f5ed;
            color: #28633c;
            border: 1px solid #cce7d3;
        }

        .alert-error {
            background: #fcebec;
            color: #a13b45;
            border: 1px solid #f2cbd0;
        }

        .error-text {
            color: #c03945;
            font-size: 10px;
            margin-top: 6px;
        }

        .security-note {
            margin-top: 20px;
            padding: 14px;
            border-radius: 9px;
            background: #f8f2f5;
            color: #806474;
            font-size: 11px;
            line-height: 1.7;
        }

        .account-info {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #f0e9ed;
            font-size: 11px;
            color: #95848e;
        }

        .account-info strong {
            color: #493541;
        }

        @media(max-width: 1000px) {
            .settings-grid {
                grid-template-columns: 1fr;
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

            .card {
                padding: 20px;
            }

            .welcome {
                padding: 22px;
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
            <h2>Account Settings</h2>
            <p>Manage your INNORA account and security preferences.</p>
        </div>

        <div class="profile">
            ♙ &nbsp; {{ $owner->name }}
        </div>

    </header>


    <section class="welcome">

        <h2>Settings & Preferences</h2>

        <p>Manage your personal information and keep your account secure.</p>

    </section>


    @if(session('success'))
        <div class="alert alert-success">
            ✓ &nbsp; {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            Please check the following errors:
            <ul style="margin: 9px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <section class="settings-grid">

        <!-- PROFILE SETTINGS -->
        <div class="card">

            <div class="card-header">
                <h3>♙ &nbsp; Profile Settings</h3>
                <p>Update your personal information and account details.</p>
            </div>

            <form action="{{ route('owner.settings.profile') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $owner->name) }}"
                        placeholder="Enter your full name"
                        required
                    >
                    @error('name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $owner->email) }}"
                        placeholder="Enter your email"
                        required
                    >
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone', $owner->phone) }}"
                        placeholder="Enter your phone number"
                    >
                    @error('phone')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn">
                    Save Changes
                </button>

            </form>

            <div class="account-info">
                Account Role: <strong>Owner</strong>
            </div>

        </div>


        <!-- SECURITY SETTINGS -->
        <div class="card">

            <div class="card-header">
                <h3>♧ &nbsp; Security Settings</h3>
                <p>Change your password to protect your INNORA account.</p>
            </div>

            <form action="{{ route('owner.settings.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Current Password</label>
                    <input
                        type="password"
                        name="current_password"
                        placeholder="Enter your current password"
                        required
                    >
                    @error('current_password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>New Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your new password"
                        required
                    >
                    <small>Minimum 8 characters.</small>
                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm your new password"
                        required
                    >
                </div>

                <button type="submit" class="btn">
                    Update Password
                </button>

            </form>

            <div class="security-note">
                <strong>Security Tip</strong><br>
                Use a strong password that is difficult to guess.
                Never share your password with other people.
            </div>

        </div>

    </section>

</main>

</body>
</html>
