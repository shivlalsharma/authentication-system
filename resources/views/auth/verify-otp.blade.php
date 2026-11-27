<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Verify OTP | Authentication System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @if (session()->has('error'))
        <p class="text-red-400 text-sm py-4">{{ session('error') }}</p>
    @endif

    @if (session()->has('success'))
        <p class="text-green-400 text-sm py-4">{{ session('success') }}</p>
    @endif
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p class="text-red-400 text-sm py-4">{{ $error }}</p>
        @endforeach
    @endif
    <form action="{{ route('verify.otp.store') }}" method="POST">
        @csrf
        <input type="text" name="otp" placeholder="Enter otp">
        <button type="submit">Verify OTP</button>
    </form>

    <form action="{{ route('resend.otp') }}" method="POST">@csrf<button type="submit">Resend OTP</button></form>
</body>

</html>
