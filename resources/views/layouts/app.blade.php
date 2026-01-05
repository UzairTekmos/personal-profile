<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'My Profile')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<nav>
    <a href="{{ route('profile') }}">Profile</a> |
    <a href="{{ route('about.me') }}">About Me</a> |
    <a href="{{ route('contact.me') }}">Contact Me</a>
</nav>

<hr>

@yield('content')

<hr>

<footer>
    © {{ date('Y') }}
</footer>

@yield('scripts')
</body>
</html>