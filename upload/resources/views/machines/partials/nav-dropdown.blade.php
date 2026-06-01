{{-- Machine Navigation Dropdown --}}
<div class="row justify-content-center mt-4 mb-2">
    <div class="col-auto">
        <div class="dropdown">
            <button class="btn btn-primary btn-lg dropdown-toggle px-5" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                Menu
            </button>
            <ul class="dropdown-menu dropdown-menu-dark">
                <li><a class="dropdown-item" href="{{ route('machines.dashboard', $machine->id) }}">Dashboard</a></li>
                <li><a class="dropdown-item" href="{{ route('machines.setup', $machine->id) }}">Reagent</a></li>
                <li><a class="dropdown-item" href="{{ route('machines.calibrate.setup', $machine->id) }}">Calibrate</a></li>
                <li><a class="dropdown-item" href="{{ route('machines.machine-setup', $machine->id) }}">Setup</a></li>
                <li><a class="dropdown-item" href="{{ route('machines.operation', $machine->id) }}">Test</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('machines.index') }}">Machine List</a></li>
            </ul>
        </div>
    </div>
</div>
