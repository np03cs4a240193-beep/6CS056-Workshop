<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>
    <div style="display:flex; gap:16px; align-items:center;">
        @guest
            <a href="{{ url('/register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit">Log Out</button>
            </form>
        @endauth
    </div>
</nav>