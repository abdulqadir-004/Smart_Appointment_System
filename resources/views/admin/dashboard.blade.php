@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <h2>Admin Panel</h2>
        <p>Welcome, {{ $user->name }} (Admin)</p>

        <div class="row mt-4">
            {{-- Summary Cards --}}
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Total Users</div>
                    <div class="card-body">
                        <h4 class="card-title">{{ $totalUsers ?? 0 }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Total Services</div>
                    <div class="card-body">
                        <h4 class="card-title">{{ $totalServices ?? 0 }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-header">Total Appointments</div>
                    <div class="card-body">
                        <h4 class="card-title">{{ $totalAppointments ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            {{-- Admin Actions --}}
            <div class="col-md-4">
                <a href="{{ route('admin.users') }}" class="btn btn-primary btn-block mb-2">Manage Users</a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('admin.services') }}" class="btn btn-success btn-block mb-2">Manage Services</a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('admin.appointments') }}" class="btn btn-warning btn-block mb-2">Manage Appointments</a>
            </div>
        </div>

        <a href="{{ url('/logout') }}" class="btn btn-danger mt-4">Logout</a>
    </div>
</div>
@endsection
