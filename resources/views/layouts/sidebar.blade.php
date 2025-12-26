<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            {{-- <i class="fas fa-laugh-wink"></i> --}}
        </div>
        <div class="sidebar-brand-text mx-3">
            {{ \App\Models\Setting::first()->nama_sistem ?? 'CCTV SYSTEM' }}
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">Main Menu</div>

    <!-- Nav Item - Kamera -->
    <li class="nav-item {{ request()->is('camera*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->is('camera*') ? '' : 'collapsed' }}" href="#" data-toggle="collapse"
            data-target="#collapseCamera" aria-expanded="{{ request()->is('camera*') ? 'true' : 'false' }}"
            aria-controls="collapseCamera">
            <i class="fas fa-fw fa-video"></i>
            <span>Kamera</span>
        </a>

        <div id="collapseCamera" class="collapse {{ request()->is('camera*') ? 'show' : '' }}"
            aria-labelledby="headingCamera" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Menu Kamera:</h6>
                <a class="collapse-item {{ request()->routeIs('camera.live') ? 'active' : '' }}"
                    href="{{ route('camera.live') }}">Tampilan Langsung</a>
                <a class="collapse-item {{ request()->routeIs('camera.index') ? 'active' : '' }}"
                    href="{{ route('camera.index') }}">Kelola Kamera</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Orang -->
    <li class="nav-item {{ request()->is('people*') ? 'active' : '' }}">
        <a class="nav-link {{ request()->is('people*') ? '' : 'collapsed' }}" href="#" data-toggle="collapse"
            data-target="#collapsePeople" aria-expanded="{{ request()->is('people*') ? 'true' : 'false' }}"
            aria-controls="collapsePeople">
            <i class="fas fa-fw fa-users"></i>
            <span>Orang</span>
        </a>

        <div id="collapsePeople" class="collapse {{ request()->is('people*') ? 'show' : '' }}"
            aria-labelledby="headingPeople" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Menu Orang:</h6>
                <a class="collapse-item {{ request()->routeIs('people.index') ? 'active' : '' }}"
                    href="{{ route('people.index') }}">Data Orang</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    {{-- <hr class="sidebar-divider"> --}}

    <!-- Heading -->
    {{-- <div class="sidebar-heading">Settings</div> --}}

    <!-- Nav Item - Settings -->
    {{-- <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-cog"></i>
            <span>System Settings</span>
        </a>
    </li> --}}

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
