@extends('layouts.admin')

@section('title', 'Patient Enquiries')
@section('page-title', 'Patient Enquiries')

@section('content')

    <div class="admin-page-header">
        <div>
            <h2>Patient Enquiries</h2>
            <p>Manage questions and requests submitted by patients.</p>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="enquiry-stat-card">
                <div class="enquiry-stat-icon blue">
                    <i class="bi bi-inbox"></i>
                </div>
                <div>
                    <p>Total Enquiries</p>
                    <h3>{{ $statistics['total'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="enquiry-stat-card">
                <div class="enquiry-stat-icon orange">
                    <i class="bi bi-bell"></i>
                </div>
                <div>
                    <p>New Enquiries</p>
                    <h3>{{ $statistics['new'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="enquiry-stat-card">
                <div class="enquiry-stat-icon purple">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <p>In Progress</p>
                    <h3>{{ $statistics['in_progress'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="enquiry-stat-card">
                <div class="enquiry-stat-icon green">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <p>Resolved</p>
                    <h3>{{ $statistics['resolved'] }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Search and filters --}}
    <div class="admin-form-card mb-4">

        <form action="{{ route('admin.enquiries.index') }}" method="GET">
            <div class="row g-3 align-items-end">

                <div class="col-lg-5">
                    <label class="form-label">Search Enquiries</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                        placeholder="Name, phone, email or subject">
                </div>

                <div class="col-lg-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="new" @selected(request('status') === 'new')>
                            New
                        </option>
                        <option value="in_progress" @selected(request('status') === 'in_progress')>
                            In Progress
                        </option>
                        <option value="resolved" @selected(request('status') === 'resolved')>
                            Resolved
                        </option>
                    </select>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>

                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i> Search
                    </button>

                    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-light" title="Clear filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </div>
        </form>

    </div>

    {{-- Enquiry table --}}
    <div class="admin-form-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="mb-1">All Enquiries</h5>
                <small class="text-muted">
                    Showing {{ $enquiries->firstItem() ?? 0 }}
                    to {{ $enquiries->lastItem() ?? 0 }}
                    of {{ $enquiries->total() }} enquiries
                </small>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Contact</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($enquiries as $enquiry)
                        <tr>
                            <td>
                                <strong>{{ $enquiry->name }}</strong>
                            </td>

                            <td>
                                <div>{{ $enquiry->phone }}</div>
                                <small class="text-muted">
                                    {{ $enquiry->email }}
                                </small>
                            </td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($enquiry->subject, 35) }}
                            </td>

                            <td>
                                {{ $enquiry->created_at->format('d M Y') }}
                                <br>
                                <small class="text-muted">
                                    {{ $enquiry->created_at->format('h:i A') }}
                                </small>
                            </td>

                            <td>
                                @if($enquiry->status === 'new')
                                    <span class="enquiry-status new">New</span>
                                @elseif($enquiry->status === 'in_progress')
                                    <span class="enquiry-status in-progress">In Progress</span>
                                @elseif($enquiry->status === 'resolved')
                                    <span class="enquiry-status resolved">Resolved</span>
                                @elseif($enquiry->status === 'closed')
                                    <span class="enquiry-status closed">Closed</span>
                                @else
                                    <span class="enquiry-status">{{ ucfirst($enquiry->status) }}</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <h6 class="mt-2">No enquiries found</h6>
                                <p class="text-muted mb-0">
                                    Try changing your search or filters.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $enquiries->links() }}
        </div>

    </div>

@endsection