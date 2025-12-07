@extends('layouts.app')

@section('title', 'My Appointments')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">My Appointments</h2>
        <a href="{{ url('/appointments/book') }}" class="btn btn-success mb-3">Book New Appointment</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="appointmentsTable">
                <tr><td colspan="6" class="text-center">Loading...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
async function loadAppointments() {
    const token = localStorage.getItem('token');
    const res = await fetch('/api/appointments', {
        headers: { 'Authorization': `Bearer ${token}` }
    });

    if(res.ok){
        const appointments = await res.json();
        const tbody = document.getElementById('appointmentsTable');
        tbody.innerHTML = '';
        appointments.forEach(app => {
            tbody.innerHTML += `
            <tr>
                <td>${app.id}</td>
                <td>${app.service_name}</td>
                <td>${app.date}</td>
                <td>${app.time}</td>
                <td>${app.status}</td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="deleteAppointment(${app.id})">Cancel</button>
                </td>
            </tr>`;
        });
    } else {
        alert('Failed to load appointments');
    }
}

async function deleteAppointment(id){
    if(!confirm('Are you sure to cancel this appointment?')) return;
    const token = localStorage.getItem('token');
    const res = await fetch(`/api/appointments/${id}`, {
        method: 'DELETE',
        headers: { 'Authorization': `Bearer ${token}` }
    });
    if(res.ok){
        alert('Appointment canceled');
        loadAppointments();
    } else {
        alert('Failed to cancel');
    }
}

loadAppointments();
</script>
@endsection
