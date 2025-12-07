@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h2>Welcome, {{ $user->name }}!</h2>
        <p>Email: {{ $user->email }}</p>

        <h4 class="mt-4">Book a Service</h4>
        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Choose Service</label>
                <select name="service_id" class="form-control" required>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }} - {{ $service->duration }} mins</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Appointment Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Appointment Time</label>
                <input type="time" name="time" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Book Appointment</button>
        </form>

        <h4 class="mt-5">Your Appointments</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user->appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->service->name }}</td>
                        <td>{{ $appointment->date }}</td>
                        <td>{{ $appointment->time }}</td>
                        <td>{{ ucfirst($appointment->status) }}</td>
                        <td>
                            @if($appointment->status === 'pending')
                                <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ url('/logout') }}" class="btn btn-danger mt-3">Logout</a>
    </div>
</div>
@endsection
