<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon">
        <img src="{{ asset('template_admin/img/LogoPT2.png') }}" alt="..." width="50" class="rounded-circle">
        </div>
        <div class="sidebar-brand-text mx-3">Admin Dashboard</div>
    </a>

    
    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ Request::is('editor') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('editor.home') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>
    
    <!-- Divider Users-->
    <hr class="sidebar-divider my-0">
        <li class="nav-item {{ Request::is('editor/users') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('editor.users') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>User</span>
        </a>
    </li>
    
    <!-- Divider Masterhead-->
    <hr class="sidebar-divider my-0">
        <li class="nav-item {{ Request::is('editor/master-head') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('editor.master-head') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Master Head</span>
        </a>
    </li>

    <!-- Divider Masterhead-->
    <hr class="sidebar-divider my-0">
        <li class="nav-item {{ Request::is('editor/service') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('editor.service') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Services</span>
        </a>
    </li>

    <!-- Divider Contact -->
    <hr class="sidebar-divider my-0">
        <li class="nav-item {{ Request::is('editor/contact') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('editor.contact') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Contact</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>