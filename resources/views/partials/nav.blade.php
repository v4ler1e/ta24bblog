<nav class="border-b border-base-300 bg-base-100" aria-label="Main navigation">
    <div class="navbar mx-auto max-w-6xl flex-wrap gap-2 px-4 sm:px-6">
        <a href="{{ route('home') }}" class="btn btn-ghost text-xl">{{ config('app.name') }}</a>
        <div class="ml-auto flex flex-wrap items-center gap-1">
            <a class="btn btn-ghost btn-sm" href="{{ route('buttons') }}">Buttons</a>
            @auth
                <a class="btn btn-ghost btn-sm" href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a class="btn btn-ghost btn-sm" href="{{ route('login') }}">Log in</a>
                <a class="btn btn-ghost btn-sm" href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>
