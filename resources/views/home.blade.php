<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
</head>
<body>
    <h1>Welcome, {{ Auth::user()->name }} </h1>
    <p>Role {{ Auth::user()->role }} </p>
    @if (Auth::user()->role === 'admin')
        <a href="{{ route('dashboard') }}">Masuk ke Dashboard Admin</a>
    @endif

    <form method="GET" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
