<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link rel="stylesheet" href="{{ asset('css/succes.css') }}">
    <link rel="icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <title>Terima Kasih</title>
</head>

<body>
    <div class="container">
        <div class="image-container">
            <img src="{{ asset('img/success3.svg') }}" alt="Thank You">
        </div>
        <h1>Terima Kasih</h1>
        <p>Formulir Anda telah berhasil dikirim. Kami sangat menghargai waktu dan usaha Anda.</p>
        <a href="{{ route('user.dashboard') }}" class="button">Kembali ke halaman formulir</a>
    </div>
    <script src="{{ asset('js/back.js') }}"></script>
</body>

</html>
