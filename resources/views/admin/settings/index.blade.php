@extends('layouts.admin')

@section('title', 'Clinic Settings')
@section('page-title', 'Clinic Settings')

@section('content')

<div class="admin-page-header">
    <div>
        <h2>Clinic Settings</h2>
        <p>Manage your clinic information and website configuration.</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="bi bi-check-circle me-2"></i>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    Please correct the errors below and try again.
</div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    @method('PUT')

    {{-- CLINIC INFORMATION --}}
    <div class="admin-form-card mb-4">

        <div class="settings-section-heading">
            <i class="bi bi-hospital"></i>
            <div>
                <h5>Clinic Information</h5>
                <p>Basic identity and branding information.</p>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <label class="form-label">Clinic Name *</label>
                <input type="text" name="clinic_name" class="form-control @error('clinic_name') is-invalid @enderror"
                    value="{{ old('clinic_name', $settings['clinic_name'] ?? '') }}" required>
                @error('clinic_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tagline</label>
                <input type="text" name="tagline" class="form-control @error('tagline') is-invalid @enderror"
                    value="{{ old('tagline', $settings['tagline'] ?? '') }}">
                @error('tagline')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    {{-- CONTACT INFORMATION --}}
    <div class="admin-form-card mb-4">

        <div class="settings-section-heading">
            <i class="bi bi-telephone"></i>
            <div>
                <h5>Contact Information</h5>
                <p>How patients can reach your clinic.</p>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <label class="form-label">Phone Number *</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $settings['phone'] ?? '') }}" required>
                @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $settings['email'] ?? '') }}" required>
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Clinic Address *</label>
                <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror"
                    required>{{ old('address', $settings['address'] ?? '') }}</textarea>
                @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Website URL</label>
                <input type="url" name="website" class="form-control @error('website') is-invalid @enderror"
                    value="{{ old('website', $settings['website'] ?? '') }}" placeholder="https://example.com">
                @error('website')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    {{-- BUSINESS HOURS --}}
    <div class="admin-form-card mb-4">

        <div class="settings-section-heading">
            <i class="bi bi-clock"></i>
            <div>
                <h5>Business Hours</h5>
                <p>Clinic opening and closing information.</p>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-12">
                <label class="form-label">Opening Hours *</label>
                <textarea name="opening_hours" rows="3"
                    class="form-control @error('opening_hours') is-invalid @enderror"
                    placeholder="Monday - Saturday, 9:00 AM - 7:00 PM"
                    required>{{ old('opening_hours', $settings['opening_hours'] ?? '') }}</textarea>
                @error('opening_hours')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    {{-- REGIONAL SETTINGS --}}
    <div class="admin-form-card mb-4">

        <div class="settings-section-heading">
            <i class="bi bi-globe"></i>
            <div>
                <h5>Regional Preferences</h5>
                <p>Currency configuration for the clinic.</p>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <label class="form-label">Currency Code *</label>
                <input type="text" name="currency" class="form-control @error('currency') is-invalid @enderror"
                    value="{{ old('currency', $settings['currency'] ?? 'INR') }}" maxlength="10" required>
                @error('currency')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Currency Symbol *</label>
                <input type="text" name="currency_symbol"
                    class="form-control @error('currency_symbol') is-invalid @enderror"
                    value="{{ old('currency_symbol', $settings['currency_symbol'] ?? '₹') }}" maxlength="10" required>
                @error('currency_symbol')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    {{-- BILLING AND TAX SETTINGS --}}
    <div class="admin-form-card mb-4">

        <div class="settings-section-heading">
            <i class="bi bi-receipt"></i>
            <div>
                <h5>Billing & Tax Settings</h5>
                <p>Configure invoice taxation and GST preferences.</p>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <label class="form-label">Tax Mode *</label>
                <select name="tax_mode" class="form-select @error('tax_mode') is-invalid @enderror" required>
                    <option value="none"
                        {{ old('tax_mode', $settings['tax_mode'] ?? 'none') === 'none' ? 'selected' : '' }}>
                        No Tax
                    </option>
                    <option value="gst"
                        {{ old('tax_mode', $settings['tax_mode'] ?? 'none') === 'gst' ? 'selected' : '' }}>
                        GST
                    </option>
                </select>
                @error('tax_mode')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">GST Rate (%) *</label>
                <input type="number" name="gst_rate" class="form-control @error('gst_rate') is-invalid @enderror"
                    value="{{ old('gst_rate', $settings['gst_rate'] ?? '0') }}" min="0" max="100" step="0.01" required>
                @error('gst_rate')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">GST Type *</label>
                <select name="gst_type" class="form-select @error('gst_type') is-invalid @enderror" required>
                    <option value="intra_state"
                        {{ old('gst_type', $settings['gst_type'] ?? 'intra_state') === 'intra_state' ? 'selected' : '' }}>
                        CGST + SGST (Intra-state)
                    </option>
                    <option value="inter_state"
                        {{ old('gst_type', $settings['gst_type'] ?? 'intra_state') === 'inter_state' ? 'selected' : '' }}>
                        IGST (Inter-state)
                    </option>
                </select>
                @error('gst_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="alert alert-info mt-4 mb-0">
            <i class="bi bi-info-circle me-2"></i>
            New invoices will use these tax settings. Previously issued invoices will retain their original
            calculations.
        </div>

    </div>

    <div class="settings-save-bar">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="bi bi-check-circle me-2"></i>
            Save Clinic Settings
        </button>
    </div>

</form>

@endsection