<header class="app-navbar">
    <div class="navbar-left"><button id="sidebar-toggle-btn" class="sidebar-toggle-btn"><i class="fa-solid fa-bars-staggered"></i></button>
        <div class="search-wrapper"><i class="fa-solid fa-magnifying-glass search-icon"></i><input type="text" id="table-search-input" class="search-input" placeholder="Search..."></div>
    </div>
    <div class="navbar-right"><button id="theme-toggle-btn" class="nav-icon-btn"><i class="fa-solid fa-moon"></i></button>
        <div class="dropdown ms-2"><a href="#" data-bs-toggle="dropdown" class="text-decoration-none"><span class="avatar-sm">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span></a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li class="px-3 py-2 border-bottom"><strong>{{ auth()->user()->name }}</strong><br><small>{{ auth()->user()->email }}</small></li>
                <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">@csrf<button class="dropdown-item text-danger">Sign out</button></form>
                </li>
            </ul>
        </div>
    </div>
</header>