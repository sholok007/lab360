<nav class="sidebar sidebar-offcanvas user-sidebar" id="sidebar">
    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
        <a class="sidebar-brand brand-logo" href="{{ route('machines.index') }}">
            <img src="{{ asset('images/logo.svg') }}" alt="logo" style="width: auto; height: 35px;" />
        </a>
        <a class="sidebar-brand brand-logo-mini" href="{{ route('machines.index') }}">
            <img src="{{ asset('images/logo-mini.svg') }}" alt="logo" style="width: auto; height: 30px;" />
        </a>
    </div>
    
    <ul class="nav">
        <!-- User Profile Info -->
        <li class="nav-item profile">
            <div class="profile-desc">
                <div class="profile-pic">
                    <div class="count-indicator">
                        <img class="img-xs rounded-circle" 
                             src="{{ Auth::user()->profile_picture ? asset('storage/' . Auth::user()->profile_picture) : asset('images/faces/face15.jpg') }}" 
                             alt="Profile image">
                        <span class="count bg-success"></span>
                    </div>
                    <div class="profile-name">
                        <h5 class="mb-0 font-weight-normal text-white">{{ Auth::user()->name }}</h5>
                        <span>{{ Auth::user()->role }}</span>
                    </div>
                </div>
            </div>
        </li>

        <li class="nav-item nav-category">
            <span class="nav-link font-weight-bold" style="letter-spacing: 0.8px; font-size: 11px; text-transform: uppercase; color: #6c757d;">General Navigation</span>
        </li>

        <!-- General Links -->
        <li class="nav-item menu-items {{ request()->routeIs('machines.index') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('machines.index') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-robot text-primary"></i>
                </span>
                <span class="menu-title">Machine List</span>
            </a>
        </li>

        <li class="nav-item menu-items {{ request()->routeIs('users.index') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('users.index') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-account text-info"></i>
                </span>
                <span class="menu-title">My Profile</span>
            </a>
        </li>

        <!-- Active/Fallback Machine Links -->
        @php
            $sidebarMachine = null;
            if (isset($machine)) {
                $sidebarMachine = $machine;
            } elseif (Auth::check()) {
                $sidebarMachine = \App\Models\Machine::where('user_id', Auth::id())->orderBy('id')->first();
            }
        @endphp

        <li class="nav-item nav-category">
            <span class="nav-link font-weight-bold" style="letter-spacing: 0.8px; font-size: 11px; text-transform: uppercase; color: #6c757d;">
                Machine Settings
                @if(isset($machine))
                    <small class="d-block text-success mt-1 text-truncate" style="max-width: 180px; font-size: 10px;">
                         Active: {{ $machine->machine_name }}
                    </small>
                @elseif($sidebarMachine)
                    <small class="d-block text-muted mt-1 text-truncate" style="max-width: 180px; font-size: 10px;">
                         Default: {{ $sidebarMachine->machine_name }}
                    </small>
                @endif
            </span>
        </li>

        @if($sidebarMachine)
            <li class="nav-item menu-items {{ request()->routeIs('machines.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('machines.dashboard', $sidebarMachine->id) }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-view-dashboard text-success"></i>
                    </span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>

            <li class="nav-item menu-items {{ request()->routeIs('machines.setup') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('machines.setup', $sidebarMachine->id) }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-flask text-warning"></i>
                    </span>
                    <span class="menu-title">Reagent Setup</span>
                </a>
            </li>

            <li class="nav-item menu-items {{ request()->routeIs('machines.calibrate.setup') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('machines.calibrate.setup', $sidebarMachine->id) }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-tune text-danger"></i>
                    </span>
                    <span class="menu-title">Calibrate</span>
                </a>
            </li>

            <li class="nav-item menu-items {{ request()->routeIs('machines.machine-setup') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('machines.machine-setup', $sidebarMachine->id) }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-settings text-secondary"></i>
                    </span>
                    <span class="menu-title">Machine Setup</span>
                </a>
            </li>

            <li class="nav-item menu-items {{ request()->routeIs('machines.operation') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('machines.operation', $sidebarMachine->id) }}">
                    <span class="menu-icon">
                        <i class="mdi mdi-play-circle text-info"></i>
                    </span>
                    <span class="menu-title">Test Operations</span>
                </a>
            </li>
        @else
            <li class="nav-item menu-items sidebar-link-disabled" style="opacity: 0.4; cursor: not-allowed;" title="Add a machine first">
                <a class="nav-link" href="#" onclick="return false;">
                    <span class="menu-icon">
                        <i class="mdi mdi-view-dashboard text-muted"></i>
                    </span>
                    <span class="menu-title text-muted">Dashboard</span>
                </a>
            </li>
            <li class="nav-item menu-items sidebar-link-disabled" style="opacity: 0.4; cursor: not-allowed;" title="Add a machine first">
                <a class="nav-link" href="#" onclick="return false;">
                    <span class="menu-icon">
                        <i class="mdi mdi-flask text-muted"></i>
                    </span>
                    <span class="menu-title text-muted">Reagent Setup</span>
                </a>
            </li>
            <li class="nav-item menu-items sidebar-link-disabled" style="opacity: 0.4; cursor: not-allowed;" title="Add a machine first">
                <a class="nav-link" href="#" onclick="return false;">
                    <span class="menu-icon">
                        <i class="mdi mdi-tune text-muted"></i>
                    </span>
                    <span class="menu-title text-muted">Calibrate</span>
                </a>
            </li>
            <li class="nav-item menu-items sidebar-link-disabled" style="opacity: 0.4; cursor: not-allowed;" title="Add a machine first">
                <a class="nav-link" href="#" onclick="return false;">
                    <span class="menu-icon">
                        <i class="mdi mdi-settings text-muted"></i>
                    </span>
                    <span class="menu-title text-muted">Machine Setup</span>
                </a>
            </li>
            <li class="nav-item menu-items sidebar-link-disabled" style="opacity: 0.4; cursor: not-allowed;" title="Add a machine first">
                <a class="nav-link" href="#" onclick="return false;">
                    <span class="menu-icon">
                        <i class="mdi mdi-play-circle text-muted"></i>
                    </span>
                    <span class="menu-title text-muted">Test Operations</span>
                </a>
            </li>
        @endif

        <!-- Logout Section in Sidebar -->
        <li class="nav-item nav-category">
            <span class="nav-link font-weight-bold" style="letter-spacing: 0.8px; font-size: 11px; text-transform: uppercase; color: #6c757d;">Account Actions</span>
        </li>
        <li class="nav-item menu-items">
            <form id="logout-form-sidebar" method="POST" action="{{ route('logout') }}" style="display: none;">
                @csrf
            </form>
            <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
                <span class="menu-icon">
                    <i class="mdi mdi-logout text-danger"></i>
                </span>
                <span class="menu-title">Logout</span>
            </a>
        </li>
    </ul>
</nav>
