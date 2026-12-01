<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'UCC IT Portal')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- PWA Manifest and Metadata -->
    @PwaHead
</head>

<body>

    <!-- Website Navigation -->
    <header>
        <nav class="navbar">

            <a href="{{ route('home') }}" class="logo">
                UCC IT Portal
            </a>

            <div class="nav-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('courses.index') }}">Courses</a>
                <a href="{{ route('staff.index') }}">Faculty & Staff</a>
                <a href="{{ route('admissions') }}">Admissions</a>
                <a href="{{ route('social') }}">Social Media</a>
                <a href="{{ route('contact') }}">Contact HOD</a>
            </div>

            <div class="auth-links">
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>

                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.courses.index') }}">Manage Courses</a>
                        <a href="{{ route('admin.staff.index') }}">Manage Staff</a>
                        <a href="{{ route('admin.messages.index') }}">Messages</a>
                        <a href="{{ route('admin.users.index') }}">Users</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </div>

        </nav>
    </header>

    <!-- Main Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Website Footer -->
    <footer>
        <p>&copy; {{ date('Y') }} UCC IT Portal. All rights reserved.</p>
        <p>University of the Commonwealth Caribbean</p>
    </footer>

    <!-- Floating Email Button -->
    <a
        href="mailto:hod@ucc.edu.jm"
        class="email-button"
        aria-label="Send an email to the Head of Department"
    >
        <span aria-hidden="true">✉</span>
        Email HOD &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;      
    </a>

    <!-- PWA Service Worker Registration -->
    @RegisterServiceWorkerScript

</body>
</html>
