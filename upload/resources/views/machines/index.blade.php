
@extends('layout.app')
@section('title', 'Lab360::Add Machine')


@section('content')

<style>
.machines-page {
    --panel-bg: linear-gradient(160deg, #151d2d 0%, #111827 100%);
    --panel-border: rgba(73, 93, 133, 0.4);
    --text-soft: #9fb1d2;
    --text-strong: #e6edff;
}

.machines-page .machine-list-card {
    border: 1px solid var(--panel-border);
    border-radius: 16px;
    background: var(--panel-bg);
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.32);
}

.machines-page .machine-list-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}

.machines-page .machine-list-title {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: 0.2px;
    color: var(--text-strong);
}

.machines-page .machine-total-badge {
    border: 1px solid rgba(76, 201, 240, 0.4);
    background: rgba(76, 201, 240, 0.12);
    color: #82deff;
    border-radius: 999px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.machines-page .machine-table {
    margin-bottom: 0;
}

.machines-page .machine-table thead th {
    border-top: none;
    border-bottom: 1px solid rgba(98, 117, 156, 0.35);
    color: var(--text-soft);
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding: 14px 16px;
}

.machines-page .machine-table tbody td {
    border-top: 1px solid rgba(98, 117, 156, 0.24);
    padding: 16px;
    vertical-align: middle;
    color: #dce7ff;
}

.machines-page .machine-name {
    font-weight: 600;
    color: var(--text-strong);
}

.machines-page .machine-table .btn {
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    padding: 7px 12px;
}

.machines-page .machine-table .btn-info {
    background: #0ea5e9;
    border-color: #0ea5e9;
    color: #f0f9ff;
}

.machines-page .machine-table .btn-info:hover {
    background: #0284c7;
    border-color: #0284c7;
}

.machines-page .machine-table .btn-outline-light {
    border-color: rgba(255, 255, 255, 0.45);
    color: #f8fbff;
}

.machines-page .machine-table .btn-outline-light:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.65);
    color: #fff;
}

.machines-page .machine-table .btn-danger {
    background: #ef4444;
    border-color: #ef4444;
}

.machines-page .machine-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.machines-page .pagination-wrap {
    margin-top: 20px;
    display: flex;
    justify-content: flex-end;
}

@media (max-width: 991px) {
    .machines-page .table-responsive {
        overflow: visible;
    }

    .machines-page .machine-table thead {
        display: none;
    }

    .machines-page .machine-table,
    .machines-page .machine-table tbody,
    .machines-page .machine-table tr,
    .machines-page .machine-table td {
        display: block;
        width: 100%;
    }

    .machines-page .machine-table tr {
        border: 1px solid rgba(98, 117, 156, 0.35);
        border-radius: 12px;
        padding: 10px 12px;
        margin-bottom: 12px;
        background: rgba(21, 31, 49, 0.7);
    }

    .machines-page .machine-table tbody td {
        border-top: none;
        padding: 8px 0 8px 120px;
        min-height: 34px;
        position: relative;
    }

    .machines-page .machine-table tbody td::before {
        content: attr(data-label);
        position: absolute;
        left: 0;
        top: 8px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.4px;
        color: var(--text-soft);
        text-transform: uppercase;
    }

    .machines-page .machine-table .btn {
        width: 100%;
    }

    .machines-page .machine-actions {
        width: 100%;
        flex-direction: column;
        gap: 6px;
    }

    .machines-page .pagination-wrap {
        justify-content: center;
    }
}

@media (max-width: 767px) {
    .machines-page .machine-list-toolbar {
        flex-direction: column;
        align-items: flex-start;
    }

    .machines-page .machine-list-title {
        font-size: 22px;
    }

    .machines-page .table-responsive {
        border-radius: 10px;
    }
}
</style>

<div class="container-fluid">
    <div class="content-wrapper machines-page">
        <div class="row justify-content-center">
            {{-- Machine List --}}
            <div class="col-12 col-xl-11 grid-margin stretch-card">
                <div class="card machine-list-card">
                    <div class="card-body">
                        <div class="machine-list-toolbar">
                            <h4 class="machine-list-title">Machine List</h4>
                            <span class="machine-total-badge">{{ $machines->total() }} Total</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table machine-table align-middle">
                                <thead>
                                    <tr>
                                        <th>Machine Name</th>
                                        <th>Dashboard</th>
                                        <th>Payment</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($machines as $machine)
                                    <tr>
                                        <td data-label="Machine Name">
                                            <span class="machine-name">{{ $machine->machine_name }}</span>
                                        </td>
                                        <td data-label="Dashboard"><a href="{{ route('machines.dashboard', $machine->id) }}" class="btn btn-info btn-sm">Dashboard</a></td>
                                        <td data-label="Payment"><a href="{{ route('machines.payment', $machine->id) }}" class="btn btn-info btn-sm">Payment</a></td>
                                        <td data-label="Action">
                                            <div class="machine-actions">
                                                <button type="button" class="btn btn-outline-light btn-sm" data-bs-toggle="modal" data-bs-target="#editMachineModal{{ $machine->id }}">Edit/View</button>
                                                <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $machine->id }}">Delete</button>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Edit Modal --}}
                                    <div class="modal fade" id="editMachineModal{{ $machine->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('machines.update', $machine->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header"><h5>Edit Machine</h5></div>
                                                    <div class="modal-body">
                                                        <input type="text" name="machine_name" class="form-control" value="{{ $machine->machine_name }}" required>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                                </tbody>
                            </table>
                            <div class="pagination-wrap">{{ $machines->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Machine Ready Popup --}}
    <div class="modal fade" id="machineReadyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Success!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Your machine is ready to connect!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Duplicate Popup --}}
<div class="modal fade" id="duplicateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Warning!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Machine name or authentication code already exists. Please use a new one.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    const pollUrl = '{{ route('machines.index') }}?poll=1';
    let baselineCount = {{ (int) $machines->total() }};

    // Show Machine Ready Modal
    @if(session('showPopup'))
        var myModalEl = document.getElementById('machineReadyModal');
        var myModal = new bootstrap.Modal(myModalEl);
        myModal.show();

        // Reload page when modal is hidden
        myModalEl.addEventListener('hidden.bs.modal', function () {
            location.reload();
        });
    @endif

    // Show Duplicate Modal
    @if(session('duplicate'))
        var dupModalEl = document.getElementById('duplicateModal');
        var dupModal = new bootstrap.Modal(dupModalEl);
        dupModal.show();

        // Reload page when modal is hidden (optional, or can skip)
        dupModalEl.addEventListener('hidden.bs.modal', function () {
            location.reload();
        });
    @endif

    // Delete machine
    $(document).on('click', '.delete-btn', function() {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This record will be deleted permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/machines/' + id,
                    type: 'DELETE',
                    data: {_token: '{{ csrf_token() }}'},
                    success: function(response) {
                        if(response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 1200,
                                showConfirmButton: false
                            }).then(()=> location.reload());
                        } else {
                            Swal.fire({icon: 'error', title: 'Error!', text: response.message});
                        }
                    },
                    error: function(xhr){
                        Swal.fire({icon: 'error', title: 'Error!', text: xhr.responseJSON?.message || 'Something went wrong!'});
                    }
                });
            }
        });
    });

    // Auto refresh only when a new machine is added
    setInterval(function () {
        if (document.visibilityState !== 'visible') {
            return;
        }
        if (document.querySelector('.modal.show')) {
            return;
        }

        $.getJSON(pollUrl, function (data) {
            const nextCount = Number(data?.count ?? baselineCount);
            if (nextCount > baselineCount) {
                location.reload();
            }
        });
    }, 5000);
});
</script>
@endsection

