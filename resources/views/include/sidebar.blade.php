  <!-- SIDEBAR -->
    <aside class="app-sidebar">
      <div class="sidebar-logo">
        <a href="{{route('dashboard')}}" class="brand-link">
          <div class="brand-icon"><i class="fa-solid fa-prescription-bottle-medical"></i></div>
          <div class="sidebar-logo-text"><h5 class="brand-text mb-0">MediStore <span>Pro</span></h5><small class="text-muted" style="font-size: 0.68rem;">ADMIN SAAS PANEL</small></div>
        </a>
      </div>
      <div class="sidebar-content">
        <div class="sidebar-heading">Core System</div>
        <ul class="sidebar-menu">
          <li class="menu-item"><a href="{{route('dashboard')}}" class="menu-link"><i class="fa-solid fa-chart-pie menu-icon"></i><span class="menu-text">Dashboard</span></a></li>
          <li class="menu-item"><a href="{{route('medicines')}}" class="menu-link"><i class="fa-solid fa-pills menu-icon"></i><span class="menu-text">Medicines</span></a></li>
          <li class="menu-item"><a href="{{route('categories')}}" class="menu-link"><i class="fa-solid fa-tags menu-icon"></i><span class="menu-text">Categories</span></a></li>
          <li class="menu-item"><a href="{{route('companies')}}" class="menu-link"><i class="fa-solid fa-building-flag menu-icon"></i><span class="menu-text">Companies</span></a></li>
          <li class="menu-item"><a href="{{route('suppliers')}}" class="menu-link"><i class="fa-solid fa-truck-field menu-icon"></i><span class="menu-text">Suppliers</span></a></li>
          <li class="menu-item"><a href="{{route('customers')}}" class="menu-link"><i class="fa-solid fa-users menu-icon"></i><span class="menu-text">Customers</span></a></li>
        </ul>
        <div class="sidebar-heading">Preferences</div>
        <ul class="sidebar-menu">
          <li class="menu-item"><a href="{{route('profile')}}" class="menu-link"><i class="fa-solid fa-circle-user menu-icon"></i><span class="menu-text">My Profile</span></a></li>
          <li class="menu-item active"><a href="{{route('changePassword')}}" class="menu-link"><i class="fa-solid fa-key menu-icon"></i><span class="menu-text">Change Password</span></a></li>
          <li class="menu-item active"> <form action="{{route('logout')}}" method="post" onsubmit="return  confirm('Are you sure to logout?')">
            @csrf
            <button type="submit" class="btn btn-danger w-100"><i class="fa-solid fa-right-from-bracket menu-icon"></i>
          <span class="menu-text">logout</span></button>
          </form>
        </li>
        </ul>
      </div>
     
      </div>
    </aside>