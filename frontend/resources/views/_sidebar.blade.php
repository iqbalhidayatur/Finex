<div class="profile d-flex justify-content-center align-items-center gap-2">
    <div class="profile-picture d-flex justify-content-center align-items-center">
        <i class="bi bi-person"></i>
    </div>
    <div class="name d-flex justify-content-center align-items-start flex-column">
        <h3>{{ session('api_user.name', 'User') }}</h3>
        <p>{{ session('api_user.email', '') }}</p>
    </div>
</div>

<div class="nav-links w-100 mt-4 gap-4">

    <div class="menu d-flex flex-column">
        <p>Menu</p>

        <a href="{{ route('dashboard') }}"
            class="{{ request()->is('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ url('/report') }}"
            class="{{ request()->is('report') ? 'active' : '' }}">
            Report
        </a>

        <a href="{{ url('/management') }}"
            class="{{ request()->is('management') ? 'active' : '' }}">
            Management
        </a>

        <a href="{{ url('/costcalculator') }}"
            class="{{ request()->is('costcalculator') ? 'active' : '' }}">
            Cost Calculator
        </a>

        <a href="{{ url('/analytics') }}"
            class="{{ request()->is('analytics') ? 'active' : '' }}">
            Analytics
        </a>
    </div>

    <div class="menu d-flex flex-column">
        <p>General</p>
        <a href="{{ url('/settings') }}"
            class="{{ request()->is('settings') ? 'active' : '' }}">
            Setting
        </a>

        <a href="{{ url('/help') }}"
            class="{{ request()->is('help') ? 'active' : '' }}">
            Help
        </a>
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout">
                <span>Logout</span>
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
</div>