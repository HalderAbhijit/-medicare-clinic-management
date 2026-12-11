@extends('layouts.admin')

@section('title', 'User Management')
@section('page-heading', 'User Management')
@section('page-subtitle', 'Manage registered users and administrator accounts')

@section('content')

<div class="container-fluid px-0">

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Users</p>
                            <h3 class="fw-bold mb-0">{{ $totalUsers }}</h3>
                        </div>
                        <i class="bi bi-people fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Administrators</p>
                            <h3 class="fw-bold mb-0">{{ $totalAdmins }}</h3>
                        </div>
                        <i class="bi bi-shield-check fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Active Accounts</p>
                            <h3 class="fw-bold mb-0">{{ $activeUsers }}</h3>
                        </div>
                        <i class="bi bi-person-check fs-2 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Inactive Accounts</p>
                            <h3 class="fw-bold mb-0">{{ $inactiveUsers }}</h3>
                        </div>
                        <i class="bi bi-person-x fs-2 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- User Directory -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>
                    <h5 class="fw-bold mb-1">Registered Users</h5>
                    <p class="text-muted mb-0 small">
                        View and manage all website accounts.
                    </p>
                </div>

                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus me-1"></i>
                    Create User
                </a>

            </div>

            <!-- Search and Filters -->
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 mt-3">

                <div class="col-lg-5">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or email..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-lg-3">
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="admin" @selected(request('role')==='admin' )>
                            Administrator
                        </option>
                        <option value="user" @selected(request('role')==='user' )>
                            Normal User
                        </option>
                    </select>
                </div>

                <div class="col-lg-2">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active" @selected(request('status')==='active' )>
                            Active
                        </option>
                        <option value="inactive" @selected(request('status')==='inactive' )>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i> Filter
                    </button>

                    <a href="{{ route('admin.users.index') }}" class="btn btn-light border">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>

        </div>


        <!-- Table -->
        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-4">User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Registered On</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                    <tr>

                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">

                                <div class="rounded-circle bg-light text-primary
                                                                                                d-flex align-items-center justify-content-center
                                                                                                fw-bold"
                                    style="width:42px;height:42px;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div>
                                    <div class="fw-semibold">
                                        {{ $user->name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $user->email }}
                                    </small>
                                </div>

                            </div>
                        </td>

                        <td>
                            @if($user->is_admin)
                            <span class="badge bg-primary-subtle text-primary">
                                Administrator
                            </span>
                            @else
                            <span class="badge bg-secondary-subtle text-secondary">
                                Normal User
                            </span>
                            @endif
                        </td>

                        <td>
                            @if($user->is_active)
                            <span class="badge bg-success-subtle text-success">
                                Active
                            </span>
                            @else
                            <span class="badge bg-danger-subtle text-danger">
                                Inactive
                            </span>
                            @endif
                        </td>

                        <td>
                            <span class="text-muted">
                                {{ $user->created_at?->format('d M Y') }}
                            </span>
                        </td>

                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">


                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-light border"
                                    title="View User">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <!-- Edit -->
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-light border"
                                    title="Edit User">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <!-- Activate / Deactivate -->
                                @if($user->id !== auth()->id())

                                <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}"
                                    onsubmit="return confirm('Are you sure you want to {{ $user->is_active ? 'deactivate' : 'activate' }} this account?');">

                                    @csrf
                                    @method('PATCH')

                                    @if($user->is_active)
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Deactivate User">
                                        <i class="bi bi-person-x"></i>
                                    </button>
                                    @else
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Activate User">
                                        <i class="bi bi-person-check"></i>
                                    </button>
                                    @endif

                                </form>

                                @else

                                <button type="button" class="btn btn-sm btn-light border" disabled
                                    title="You cannot deactivate your own account">
                                    <i class="bi bi-shield-lock"></i>
                                </button>

                                @endif

                            </div>
                        </td>


                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-people fs-1 text-muted"></i>
                            <p class="text-muted mt-2 mb-0">
                                No users found.
                            </p>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- Pagination -->
        @if($users->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $users->links() }}
        </div>
        @endif

    </div>

</div>

@endsection