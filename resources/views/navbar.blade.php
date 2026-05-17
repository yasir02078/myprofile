<nav class="navbar navbar-expand-lg navbar-light bg-light px-4 shadow-sm">
    <a class="navbar-brand d-flex align-items-center" href="{{ route('records.index') }}">
        <img src="{{ asset('logos/ame.png') }}" alt="AME Logo" width="40" height="40" class="rounded-circle me-2">
        <strong>YM</strong>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('records.index') }}">Home</a>
            </li>

            @if(!auth()->check())
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('auth.create') }}">Login</a>
                </li>
            @else
                <li class="nav-item d-flex align-items-center">
                    <form action="{{ route('logout') }}" method="POST" class="me-2">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link p-0" style="text-decoration:none;">Logout</button>
                    </form>
                    <span class="text-secondary">{{ auth()->user()->name }}</span>
                </li>
            @endif
        </ul>
    </div>
</nav>
