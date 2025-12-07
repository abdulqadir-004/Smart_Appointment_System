@extends('layouts.app')

@section('title', 'Manage Services')

@section('content')
<div class="row">
    <div class="col-md-6">

        <h2 class="mb-4">Manage Services</h2>

        {{-- Add Service --}}
        <form action="{{ route('admin.services.store') }}" method="POST" class="mb-3">
            @csrf
            <div class="input-group">
                <input type="text" name="name" class="form-control" placeholder="Service Name" required>
                <button type="submit" class="btn btn-success">Add Service</button>
            </div>
        </form>

        {{-- Services Table --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Service Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($services as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->name }}</td>
                    <td>
                        <form action="{{ route('admin.services.delete', $s->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
