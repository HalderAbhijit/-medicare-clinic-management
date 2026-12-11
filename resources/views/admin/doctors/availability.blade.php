@extends('layouts.admin')

@section('title', 'Doctor Availability')
@section('page-heading', 'Doctor Availability')
@section('page-subtitle', 'Manage weekly consultation schedules')

@section('content')

    <div class="dashboard-heading">
        <div>
            <h2>Weekly Availability</h2>
            <p>Manage consultation hours for {{ $doctor->name }}</p>
        </div>

        <a href="{{ route('admin.doctors.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Back to Doctors
        </a>
    </div>

    <form method="POST" action="{{ route('admin.doctors.availability.update', $doctor) }}">

        @csrf
        @method('PUT')

        <div class="admin-panel-card">

            <div class="panel-heading">
                <div>
                    <h5>Weekly Consultation Schedule</h5>
                    <p>Select working days and configure consultation hours</p>
                </div>
            </div>

            <div class="availability-table-wrapper">

                <table class="table availability-table align-middle">

                    <thead>
                        <tr>
                            <th>Working Day</th>
                            <th>Available</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Slot Duration</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($days as $dayNumber => $dayName)

                            @php
                                $schedule = $availabilities->get($dayNumber);
                                $enabled = (bool) old(
                                    "availability.$dayNumber.enabled",
                                    $schedule?->is_available ?? false
                                );
                            @endphp

                            <tr class="availability-row">

                                <td>
                                    <strong>{{ $dayName }}</strong>
                                </td>

                                <td>
                                    <input type="hidden" name="availability[{{ $dayNumber }}][enabled]" value="0">

                                    <input type="checkbox" class="form-check-input availability-toggle"
                                        name="availability[{{ $dayNumber }}][enabled]" value="1" @checked($enabled)>
                                </td>

                                <td>
                                    <input type="time" class="form-control availability-input"
                                        name="availability[{{ $dayNumber }}][start_time]"
                                        value="{{ old("availability.$dayNumber.start_time", $schedule?->start_time ? substr($schedule->start_time, 0, 5) : '09:00') }}">
                                </td>

                                <td>
                                    <input type="time" class="form-control availability-input"
                                        name="availability[{{ $dayNumber }}][end_time]"
                                        value="{{ old("availability.$dayNumber.end_time", $schedule?->end_time ? substr($schedule->end_time, 0, 5) : '17:00') }}">
                                </td>

                                <td>
                                    <select class="form-select availability-input"
                                        name="availability[{{ $dayNumber }}][slot_duration]">

                                        @foreach([15, 30, 60] as $duration)
                                            <option value="{{ $duration }}" @selected(old("availability.$dayNumber.slot_duration", $schedule?->slot_duration ?? 30) == $duration)>
                                                {{ $duration }} Minutes
                                            </option>
                                        @endforeach

                                    </select>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            @if($errors->any())
                <div class="alert alert-danger mx-4">
                    <strong>Please correct these errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="availability-footer">
                <div class="text-muted small">
                    <i class="bi bi-info-circle"></i>
                    Disabled days will not accept appointment bookings.
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i>
                    Save Weekly Schedule
                </button>
            </div>

        </div>

    </form>

@endsection