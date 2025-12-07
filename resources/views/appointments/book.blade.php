@extends('layouts.app')

@section('title', 'Book Appointment')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4 text-center">Book New Appointment</h2>
        <form id="bookForm">
            <div class="mb-3">
                <label for="service" class="form-label">Select Service</label>
                <select class="form-select" id="service" required>
                    <option value="">-- Select Service --</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" required>
            </div>

            <div class="mb-3">
                <label for="time" class="form-label">Time</label>
                <input type="time" class="form-control" id="time" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
        </form>
    </div>
</div>

<script>
async function loadServices() {
    const token = localStorage.getItem('token');
    const res = await fetch('/api/services', { headers: { 'Authorization': `Bearer ${token}` } });
    if(res.ok){
        const services = await res.json();
        const select = document.getElementById('service');
        services.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.innerText = s.name;
            select.appendChild(opt);
        });
    } else {
        alert('Failed to load services');
    }
}

document.getElementById('bookForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const token = localStorage.getItem('token');
    const res = await fetch('/api/appointments', {
        method: 'POST',
        headers: { 'Content-Type':'application/json', 'Authorization': `Bearer ${token}` },
        body: JSON.stringify({
            service_id: document.getElementById('service').value,
            date: document.getElementById('date').value,
            time: document.getElementById('time').value
        })
    });

    if(res.ok){
        alert('Appointment booked successfully');
        window.location.href = '/appointments';
    } else {
        const data = await res.json();
        alert(data.error || 'Failed to book');
    }
});

loadServices();
</script>
@endsection
