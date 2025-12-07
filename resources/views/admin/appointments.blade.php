@extends('layouts.app')

@section('title', 'Manage Appointments')

@section('content')
<div class="row">
    <div class="col-md-12">

        <h2 class="mb-4">Manage Appointments</h2>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            @foreach($appointments as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>{{ $a->user->name }}</td>
                    <td>{{ $a->service->name }}</td>
                    <td>{{ $a->date }}</td>
                    <td>{{ $a->time }}</td>
                    <td>{{ $a->status }}</td>
                    <td>
                        <form action="{{ route('admin.appointments.delete', $a->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Cancel</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
