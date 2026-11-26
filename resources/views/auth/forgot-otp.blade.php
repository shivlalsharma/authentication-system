<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Verify OTP | Authentication System</title>
</head>

<body>
    @if (session()->has('error'))
        <p class="text-red-400 text-sm py-4">{{ session('error') }}</p>
    @endif

    @if (session()->has('success'))
        <p class="text-green-400 text-sm py-4">{{ session('success') }}</p>
    @endif
    <form action="{{ route('forgot.otp.store') }}" method="POST">
        <input type="text" name="otp">
        <button type="submit">Verify OTP</button>
    </form>
</body>

</html>
