{{-- resources/views/auth/passwords/email.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/reset.css') }}">
    <link rel="icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <title>Reset Password | KA'RITA</title>
</head>

<body>
    <div class="reset-password-container">
        <h2>Reset Kata Sandi</h2>
        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="form-field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Masukkan email" required>
                @if ($errors->has('email'))
                    <span class="error-message">{{ $errors->first('email') }}</span>
                @endif
                @if (session('status'))
                    <span class="success-message">{{ session('status') }}</span>
                @endif
            </div>

            <div class="form-field">
                <button type="submit">Kirim Tautan Reset</button>
            </div>
        </form>
    </div>
</body>

</html>
