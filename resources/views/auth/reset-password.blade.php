
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grid Voice | Reset Password</title>

    <style>
        :root {
            --deep: #C2410C;
            --deeper: #9A3412;
            --orange: #FD7E14;
            --peach: #FFB070;
            --slate: #5B6B7F;
            --background: #F3F4F6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
            background: var(--background);
        }

        .reset-container {
            width: 100%;
            max-width: 450px;
            background: #fff;
            border-top: 5px solid var(--orange);
            border-radius: 12px;
            padding: 38px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.07);
        }

        .logo {
            display: block;
            width: 165px;
            max-width: 100%;
            margin: 0 auto 28px;
            object-fit: contain;
        }

        h2 {
            text-align: center;
            color: #263445;
            font-size: 23px;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: var(--slate);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #344054;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #D0D5DD;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(253, 126, 20, 0.12);
        }

        .reset-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 7px;
            background: var(--orange);
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .reset-btn:hover {
            background: var(--deep);
        }

        .message {
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .error {
            color: #B42318;
            background: #FEF3F2;
        }

        .footer {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
        }

        .footer a {
            color: var(--deep);
            font-weight: 600;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .reset-container {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<div class="reset-container">

    <img
        src="{{ asset('assets/gridvoice/gridvoice-logo.png') }}"
        alt="Grid Voice Logo"
        class="logo"
    >

    <h2>Create New Password</h2>

    <p class="description">
        Please enter your new password below to regain access to your account.
    </p>

    @if ($errors->any())
        <div class="message error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $email) }}"
                autocomplete="email"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">New Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter new password"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm New Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirm new password"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="reset-btn">
            Reset Password
        </button>
    </form>

    <div class="footer">
        <a href="{{ route('login') }}">Back to Login</a>
    </div>

</div>

</body>
</html>
