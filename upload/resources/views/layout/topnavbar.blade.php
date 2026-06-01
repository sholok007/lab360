 <nav class="navbar p-0 fixed-top d-flex flex-row app-topbar">
          <div class="navbar-brand-wrapper d-flex d-lg-none align-items-center justify-content-center">
            <a class="navbar-brand brand-logo-mini" href="{{ route('machines.index') }}"><img src="{{ asset('images/logo-mini.svg') }}" alt="logo" /></a>
          </div>
          <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
            @if(Auth::check() && Auth::user()->role !== 'Admin')
              <div class="dropdown topbar-quick-menu d-lg-none">
                <button class="align-self-center menu-toggle-btn topbar-quick-toggle d-lg-none" type="button" id="quickMenuDropdown" data-toggle="dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false" aria-label="Open quick menu">
                  <span class="mdi mdi-menu"></span>
                </button>
                <div class="dropdown-menu topbar-quick-dropdown" aria-labelledby="quickMenuDropdown">
                  <div class="topbar-quick-user">{{ Auth::user()->name }}</div>
                  @isset($machine)
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="{{ route('machines.dashboard', $machine->id) }}">
                    <i class="mdi mdi-view-dashboard mr-2"></i>Dashboard
                  </a>
                  <a class="dropdown-item" href="{{ route('machines.setup', $machine->id) }}">
                    <i class="mdi mdi-flask mr-2"></i>Reagent
                  </a>
                  <a class="dropdown-item" href="{{ route('machines.calibrate.setup', $machine->id) }}">
                    <i class="mdi mdi-tune mr-2"></i>Calibrate
                  </a>
                  <a class="dropdown-item" href="{{ route('machines.machine-setup', $machine->id) }}">
                    <i class="mdi mdi-settings mr-2"></i>Setup
                  </a>
                  <a class="dropdown-item" href="{{ route('machines.operation', $machine->id) }}">
                    <i class="mdi mdi-play-circle mr-2"></i>Test
                  </a>
                  <div class="dropdown-divider"></div>
                  @endisset
                  <a class="dropdown-item" href="{{ route('machines.index') }}">
                    <i class="mdi mdi-robot mr-2"></i>Machine List
                  </a>
                  <a class="dropdown-item" href="{{ route('users.index') }}">
                    <i class="mdi mdi-account mr-2"></i>My Profile
                  </a>
                  <div class="dropdown-divider"></div>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item topbar-logout-item">
                      <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i>Logout
                    </button>
                  </form>
                </div>
              </div>
            @else
              <div class="dropdown topbar-quick-menu">
                <button class="align-self-center menu-toggle-btn topbar-quick-toggle" type="button" id="quickMenuDropdown" data-toggle="dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false" aria-label="Open quick menu">
                  <span class="mdi mdi-menu"></span>
                </button>
                <div class="dropdown-menu topbar-quick-dropdown" aria-labelledby="quickMenuDropdown">
                  <div class="topbar-quick-user">{{ Auth::user()->name }}</div>
                  @isset($machine)
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="{{ route('machines.dashboard', $machine->id) }}">
                    <i class="mdi mdi-view-dashboard mr-2"></i>Dashboard
                  </a>
                  <a class="dropdown-item" href="{{ route('machines.setup', $machine->id) }}">
                    <i class="mdi mdi-flask mr-2"></i>Reagent
                  </a>
                  <a class="dropdown-item" href="{{ route('machines.calibrate.setup', $machine->id) }}">
                    <i class="mdi mdi-tune mr-2"></i>Calibrate
                  </a>
                  <a class="dropdown-item" href="{{ route('machines.machine-setup', $machine->id) }}">
                    <i class="mdi mdi-settings mr-2"></i>Setup
                  </a>
                  <a class="dropdown-item" href="{{ route('machines.operation', $machine->id) }}">
                    <i class="mdi mdi-play-circle mr-2"></i>Test
                  </a>
                  <div class="dropdown-divider"></div>
                  @endisset
                  <a class="dropdown-item" href="{{ route('machines.index') }}">
                    <i class="mdi mdi-robot mr-2"></i>Machine List
                  </a>
                  <a class="dropdown-item" href="{{ route('users.index') }}">
                    <i class="mdi mdi-account mr-2"></i>My Profile
                  </a>
                  <div class="dropdown-divider"></div>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item topbar-logout-item">
                      <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i>Logout
                    </button>
                  </form>
                </div>
              </div>
            @endif
            <div class="topbar-spacer"></div>
            <ul class="navbar-nav navbar-nav-right topbar-right-nav">
            </ul>
            <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
              <span class="mdi mdi-format-line-spacing"></span>
            </button>
          </div>
        </nav>




        <!-- Create Machine Modal -->
<div class="modal fade" id="createMachineModal" tabindex="-1" role="dialog" aria-labelledby="createMachineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createMachineModalLabel">
                    Add New Machine
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="{{ route('machines.store') }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="form-group">
                        <label>Machine Name</label>
                        <input type="text" name="machine_name" class="form-control" placeholder="Machine Name" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"> Save Machine </button>
                </div>
            </form>
        </div>
    </div>
</div>
