@extends('layout.app-partials')
@section('title', 'EspSensor::Users List')
@section('content')
<style>
    .app-topbar .topbar-right-nav .create-new-button {
        display: none !important;
    }

    .app-topbar .navbar-menu-wrapper {
        justify-content: space-between;
        padding-left: 15px !important;
        margin-left: 0 !important;
        width: 100% !important;
    }

    .app-topbar .topbar-quick-menu,
    .app-topbar .topbar-quick-toggle {
        margin-left: 3rem !important;
    }

    .users-list-card {
        border: 1px solid rgba(88, 112, 158, 0.35);
        border-radius: 16px;
        overflow: hidden;
    }

    .users-list-table {
        margin-bottom: 0;
    }

    .users-list-table thead th {
        border-top: none;
        border-bottom: 1px solid rgba(88, 112, 158, 0.35);
        color: #8fa5cb;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
        padding: 14px 16px;
    }

    .users-list-table tbody td {
        border-top: 1px solid rgba(88, 112, 158, 0.25);
        padding: 16px;
        vertical-align: top;
    }

    .user-card-layout {
        display: grid;
        gap: 14px;
        max-width: 460px;
    }

    .account-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border: 1px solid rgba(88, 112, 158, 0.35);
        background: rgba(14, 22, 38, 0.9);
        border-radius: 0;
        padding: 8px 12px;
    }

    .account-strip .account-label {
        color: #8fa5cb;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }

    .account-strip .account-value {
        color: #edf3ff;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.2px;
        line-height: 1;
    }

    .user-details-stack {
        display: grid;
        gap: 8px;
        min-width: 260px;
        border: 1px solid rgba(88, 112, 158, 0.35);
        background: rgba(14, 22, 38, 0.9);
        padding: 14px;
    }

    .user-meta-line {
        display: flex;
        gap: 10px;
        align-items: flex-start;
    }

    .user-meta-label {
        width: 100px;
        color: #8fa5cb;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    .user-meta-value {
        color: #edf3ff;
        font-size: 14px;
        line-height: 1.35;
        word-break: break-word;
    }

    .user-account-box {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }

    .account-qr-svg {
        width: 143px;
        height: 143px;
        border-radius: 6px;
        border: 1px solid rgba(215, 226, 252, 0.3);
        background: #fff;
        padding: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: auto;
    }

    .account-qr-svg svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .users-action-wrap {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }

    @media (max-width: 991px) {
        .users-list-table,
        .users-list-table tbody,
        .users-list-table tr,
        .users-list-table td {
            display: block;
            width: 100%;
        }

        .users-list-table thead {
            display: none;
        }

        .users-list-table tr {
            border-bottom: 1px solid rgba(88, 112, 158, 0.3);
            padding: 12px 0;
        }

        .users-list-table tbody td {
            border-top: none;
            padding: 10px 16px;
        }

        .users-action-wrap .btn {
            min-width: 96px;
        }

        .account-qr-svg {
            width: 123px;
            height: 123px;
        }
    }
</style>
<div class="container-fluid">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card users-list-card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Users List</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table users-list-table">
                            <thead>
                                <tr>
                                    <th>User Information</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>
                                            <div class="user-card-layout">
                                                <div class="account-strip">
                                                    <span class="account-label">Account No</span>
                                                    <span class="account-value">{{ $user->account_no ?: 'N/A' }}</span>
                                                </div>

                                                @if(!empty($user->qr_svg))
                                                    <div class="user-account-box">
                                                        <div class="account-qr-svg" aria-label="QR for {{ $user->account_no }}">
                                                            {!! $user->qr_svg !!}
                                                        </div>
                                                    </div>
                                                @endif

                                                <div class="user-details-stack">
                                                    <div class="user-meta-line">
                                                        <span class="user-meta-label">ID</span>
                                                        <span class="user-meta-value">#{{ $user->id }}</span>
                                                    </div>
                                                    <div class="user-meta-line">
                                                        <span class="user-meta-label">Name</span>
                                                        <span class="user-meta-value">{{ $user->name }}</span>
                                                    </div>
                                                    <div class="user-meta-line">
                                                        <span class="user-meta-label">Username</span>
                                                        <span class="user-meta-value">{{ $user->username }}</span>
                                                    </div>
                                                    <div class="user-meta-line">
                                                        <span class="user-meta-label">Role</span>
                                                        <span class="user-meta-value">{{ $user->role }}</span>
                                                    </div>
                                                    <div class="user-meta-line">
                                                        <span class="user-meta-label">Email</span>
                                                        <span class="user-meta-value">{{ $user->email }}</span>
                                                    </div>
                                                    <div class="user-meta-line">
                                                        <span class="user-meta-label">Contact No</span>
                                                        <span class="user-meta-value">{{ $user->contact_no ?: 'N/A' }}</span>
                                                    </div>
                                                </div>

                                                <div class="users-action-wrap">
                                                    @if(Auth::user()->role === 'Proprietor' || Auth::user()->role === 'Admin')
                                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                                                        Create User
                                                    </button>
                                                    @endif
                                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                                        Edit
                                                    </button>
                                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this user?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div>{{ $users->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createUserLabel">Create User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-control" required>
                            <option value="Proprietor">Proprietor</option>
                            <option value="Moderator">Moderator</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Contact No</label>
                        <input type="text" name="contact_no" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modals -->
@foreach($users as $user)
<div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserLabel{{ $user->id }}" aria-hidden="true">
    <div class="modal-dialog">
         <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserLabel{{ $user->id }}">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="{{ $user->username }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Password (Leave blank if not changing)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-control" required>
                            <option value="Proprietor" {{ $user->role === 'Proprietor' ? 'selected' : '' }}>Proprietor</option>
                            <option value="Moderator" {{ $user->role === 'Moderator' ? 'selected' : '' }}>Moderator</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Contact No</label>
                        <input type="text" name="contact_no" class="form-control" value="{{ $user->contact_no }}">
                    </div>
                    <div class="mb-3">
                        <label>Profile Picture (Optional)</label>
                        <input type="file" name="profile_picture" class="form-control">
                        @if($user->profile_picture)
                            <img src="{{ asset('storage/'.$user->profile_picture) }}" alt="Profile Picture" class="img-thumbnail mt-2" width="100">
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.modal').forEach((modal) => {
        modal.addEventListener('hide.bs.modal', () => {
            document.activeElement.blur();
        });
    });
</script>
@endsection
