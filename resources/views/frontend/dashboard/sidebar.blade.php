
@php
    $u = auth()->user();
    $go = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';
@endphp

<aside class="ud-side">

    <div class="ud-user">
        <div class="ud-avatar">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</div>
        <h5>{{ $u->name }}</h5>
        <small>{{ $u->email }}</small>
    </div>

    <ul class="ud-menu">

        <li>
            <a href="{{ $u->role === 'admin' ? $go('admin.dashboard') : $go('dashboard') }}"
                class="{{ request()->routeIs('dashboard', 'admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i><span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ $go('dashboard.my-games') }}"
                class="{{ request()->routeIs('dashboard.my-games*') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-check"></i><span>My Consultations</span>
            </a>
        </li>

        <li>
            <a href="{{ $go('dashboard.reports') }}"
                class="{{ request()->routeIs('dashboard.reports*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i><span>Consultation Reports</span>
            </a>
        </li>

        <li>
            <a href="{{ $go('dashboard.support') }}"
                class="{{ request()->routeIs('dashboard.support*') ? 'active' : '' }}">
                <i class="fa-solid fa-headset"></i><span>Support / Tickets</span>
            </a>
        </li>

        <li>
            <a href="{{ $go('insights') }}"
                class="{{ request()->routeIs('insights') || request()->routeIs('blog*') ? 'active' : '' }}">
                <i class="fa-solid fa-book-open"></i><span>Insights / Blogs</span>
            </a>
        </li>

        <li>
            {{-- <a href="{{ $go('dashboard.testimonial') }}"
                class="{{ request()->routeIs('dashboard.testimonial*') ? 'active' : '' }}">
                <i class="fa-solid fa-star"></i><span>Submit Testimonial</span>
            </a> --}}
        </li>

        <li>
            <a href="{{ $go('dashboard.profile') }}"
                class="{{ request()->routeIs('dashboard.profile*') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i><span>My Profile</span>
            </a>
        </li>

        <li class="ud-book">
            <a href="{{ $go('appointment') }}"
                class="{{ request()->routeIs('appointment*') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-plus"></i><span>Book Consultation</span>
            </a>
        </li>

        <li class="ud-out">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">
                    <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
                </button>
            </form>
        </li>

    </ul>
</aside>