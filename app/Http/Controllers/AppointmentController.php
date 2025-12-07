<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;

class AppointmentController extends Controller
{
    // Store new appointment
    public function store(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'service_id' => 'required|integer|exists:services,id',
            'date'       => 'required|date',
            'time'       => 'required'
        ]);

        // Check for existing appointment at same time for same service
        $exists = Appointment::where('service_id', $request->service_id)
                    ->where('date', $request->date)
                    ->where('time', $request->time)
                    ->exists();

        if ($exists) {
            return response()->json([
                'error' => 'Time slot already booked for this service'
            ], 409); // HTTP 409 Conflict
        }

        // Create appointment with pending status
        $appointment = Appointment::create([
            'user_id'    => session('user_id'),
            'service_id' => $request->service_id,
            'date'       => $request->date,
            'time'       => $request->time,
            'status'     => 'pending'
        ]);

        return response()->json([
            'success'     => true,
            'appointment' => $appointment
        ]);
    }

    // List all appointments for admin (with user and service info)
    public function index()
    {
        $this->authorizeAdmin();
        $appointments = Appointment::with(['user', 'service'])->get();
        return response()->json($appointments);
    }

    // Delete/cancel appointment
    public function destroy($id)
    {
        $this->authorizeAdminOrOwner($id);
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return response()->json(['success' => true]);
    }

    // Helper: only admin can access
    private function authorizeAdmin()
    {
        if (!session()->has('user_id') || session('user_role') !== 'admin') {
            abort(403, 'Unauthorized access');
        }
    }

    // Helper: admin or owner of appointment can cancel
    private function authorizeAdminOrOwner($appointmentId)
    {
        $appointment = Appointment::findOrFail($appointmentId);
        $userId = session('user_id');
        $role = session('user_role');

        if ($role !== 'admin' && $appointment->user_id != $userId) {
            abort(403, 'Unauthorized access');
        }
    }
}
