<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register | Authentication System</title>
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
    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Enter name">
        <input type="email" name="email" placeholder="Enter email">
        <input type="password" name="password" placeholder="Enter password">
        <button type="submit">Register</button>
    </form>
</body>

</html>
