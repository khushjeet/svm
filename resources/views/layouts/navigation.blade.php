<ul class="navbar-nav header-right">
    <!-- 🔔 Notification Dropdown -->
    <li class="nav-item dropdown notification_dropdown">
        <a class="nav-link bell ai-icon" href="#" role="button" data-bs-toggle="dropdown">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" class="feather feather-bell">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
            <div class="pulse-css"></div>
        </a>
    </li>

    <!-- 👤 Profile -->
    <li class="nav-item dropdown header-profile">
        <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown">
            <img src="{{ asset('images/profile/education/pic1.jpg') }}" width="20" alt="">
        </a>
        <div class="dropdown-menu dropdown-menu-right">
            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">Logout</button>
            </form>
        </div>
    </li>
</ul>
