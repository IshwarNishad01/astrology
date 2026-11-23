<div class="dashboard-sidebar">

    <div class="sidebar-user text-center mb-4">
        <div class="user-avatar mb-3">
            <i class="fa-solid fa-circle-user"></i>
        </div>

        <h5 class="mb-1">{{ auth()->user()->name }}</h5>
        <small class="text-muted">{{ auth()->user()->email }}</small>
    </div>

    <ul class="sidebar-menu list-unstyled">

        <li>
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ route('dashboard.profile') }}"
                class="{{ request()->routeIs('dashboard.profile') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i>
                <span>Profile</span>
            </a>
        </li>

        <li>
            <a href="{{ route('dashboard.my-games') }}"
                class="{{ request()->routeIs('dashboard.my-games') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-check"></i>
                <span>My Bookings</span>
            </a>
        </li>

        <li>
            <a href="{{ route('dashboard.leaderboard') }}"
                class="{{ request()->routeIs('dashboard.leaderboard') ? 'active' : '' }}">
                <i class="fa-solid fa-bag-shopping"></i>
                <span>Orders</span>
            </a>
        </li>

        {{-- <li>
            <a href="{{ route('dashboard.wallet') }}"
            class="{{ request()->routeIs('dashboard.wallet') ? 'active' : '' }}">
                <i class="fa-solid fa-wallet"></i>
                <span>Wallet</span>
            </a>
        </li>
        <li>
            <a href="{{ route('dashboard.withdrawals') }}"
            class="{{ request()->routeIs('dashboard.withdrawals') ? 'active' : '' }}">
                <i class="fa-solid fa-wallet"></i>
                <span>Withdrawal History</span>
            </a>
        </li> --}}

        <li>
            <a href="{{ route('blogs') }}"
                class="{{ request()->routeIs('blogs*') || request()->routeIs('blog*') ? 'active' : '' }}">
                <i class="fa-solid fa-newspaper"></i>
                <span>Blogs</span>
            </a>
        </li>

        <li>
            <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop*') ? 'active' : '' }}">
                <i class="fa-solid fa-gem"></i>
                <span>Products</span>
            </a>
        </li>

        <li>
            <a href="">
                <i class="fa-solid fa-gem"></i>
                <span>Review and Feedback</span>
            </a>
        </li>
        <li>
            <a href="{{ route('dashboard.support') }}"
                class="{{ request()->routeIs('dashboard.support*') ? 'active' : '' }}">
                <i class="fa-solid fa-headset"></i>
                <span>Support</span>
            </a>
        </li>

        {{-- <li>
            <a href="{{ route('dashboard.my-games') }}"
                class="{{ request()->routeIs('dashboard.my-games') ? 'active' : '' }}">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>History</span>
            </a>
        </li> --}}

        {{-- <li>
            <a href="{{ route('dashboard.profile') }}"
                class="{{ request()->routeIs('dashboard.profile') ? 'active' : '' }}">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>
        </li> --}}

        <li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>
        </li>

    </ul>

</div>
