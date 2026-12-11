@extends('layouts.admin')

@section('title', 'FAQ Management')
@section('page-title', 'FAQ Management')

@section('content')

    <div class="admin-page-header">
        <div>
            <h2>FAQ Management</h2>
            <p>Manage frequently asked questions displayed on your website.</p>
        </div>

        <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New FAQ
        </a>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="enquiry-stat-card">
                <div class="enquiry-stat-icon blue">
                    <i class="bi bi-question-circle"></i>
                </div>
                <div>
                    <p>Total FAQs</p>
                    <h3>{{ $statistics['total'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="enquiry-stat-card">
                <div class="enquiry-stat-icon green">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <p>Published</p>
                    <h3>{{ $statistics['active'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="enquiry-stat-card">
                <div class="enquiry-stat-icon orange">
                    <i class="bi bi-eye-slash"></i>
                </div>
                <div>
                    <p>Unpublished</p>
                    <h3>{{ $statistics['inactive'] }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- FAQ list --}}
    <div class="admin-form-card">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="mb-1">All Frequently Asked Questions</h5>
                <small class="text-muted">
                    Manage content, visibility and display order.
                </small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width:80px;">Order</th>
                        <th>Question</th>
                        <th>Answer Preview</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($faqs as $faq)
                        <tr>
                            <td>
                                <span class="faq-order-badge">
                                    {{ $faq->sort_order }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $faq->question }}</strong>
                            </td>

                            <td>
                                <span class="text-muted">
                                    {{ \Illuminate\Support\Str::limit($faq->answer, 90) }}
                                </span>
                            </td>

                            <td>
                                @if($faq->is_active)
                                    <span class="faq-status active">Published</span>
                                @else
                                    <span class="faq-status inactive">Unpublished</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">

                                    <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn btn-sm btn-outline-primary"
                                        title="Edit FAQ">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.faqs.toggle-status', $faq) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="btn btn-sm {{ $faq->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                            title="{{ $faq->is_active ? 'Unpublish' : 'Publish' }}">
                                            <i class="bi {{ $faq->is_active ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST"
                                        onsubmit="return confirm('Permanently delete this FAQ?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete FAQ">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-question-circle fs-1 text-muted"></i>
                                <h6 class="mt-2">No FAQs found</h6>
                                <p class="text-muted mb-0">
                                    Add your first FAQ to get started.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $faqs->links() }}
        </div>

    </div>

@endsection