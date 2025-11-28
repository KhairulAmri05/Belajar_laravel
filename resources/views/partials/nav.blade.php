<nav>
    <div>
        <a href="{{ route('home') }}">Home</a>

        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('articles.index') }}">Artikel</a>
        @endauth
    </div>

    <div>
        @auth
            <span class="muted" style="margin-right:1rem;">
                {{ auth()->user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button style="background:#da3633;">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endguest
    </div>
</nav>
