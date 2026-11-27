<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home | Authentication System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <h1 class="text-2xl text-center py-4">Home</h1>
    <form action="{{ route('logout') }}" method="POST">
        @csrf<button type="submit" class="p-4 bg-blue-600 text-white">Logout</button></form>
</body>

</html>
