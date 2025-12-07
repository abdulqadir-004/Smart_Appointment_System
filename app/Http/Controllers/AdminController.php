<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Service;
use App\Models\Appointment;

class AdminController extends Controller
{
    // Admin Dashboard
    public function dashboard()
    {
        $this->authorizeAdmin();

        $user = User::find(session('user_id'));
        $totalUsers = User::count();
        $totalServices = Service::count();
        $totalAppointments = Appointment::count();

        return view('admin.dashboard', compact('user', 'totalUsers', 'totalServices', 'totalAppointments'));
    }

    // Manage Users
    public function users()
    {
        $this->authorizeAdmin();
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    // Delete User
    public function deleteUser($id)
    {
        $this->authorizeAdmin();
        $user = User::findOrFail($id);
        if ($user->role === 'admin') {
            return response()->json(['error' => 'Cannot delete admin user'], 403);
        }
        $user->delete();
        return response()->json(['success' => true]);
    }

    // Manage Services
    public function services()
    {
        $this->authorizeAdmin();
        $services = Service::all();
        return view('admin.services', compact('services'));
    }

    // Add Service
    public function storeService(Request $request)
    {
        $this->authorizeAdmin();
        $request->validate(['name' => 'required|string|max:255']);

        Service::create(['name' => $request->name]);
        return response()->json(['success' => true]);
    }

    // Delete Service
    public function deleteService($id)
    {
        $this->authorizeAdmin();
        $service = Service::findOrFail($id);
        $service->delete();
        return response()->json(['success' => true]);
    }

    // Manage Appointments
    public function appointments()
    {
        $this->authorizeAdmin();
        $appointments = Appointment::with(['user', 'service'])->get();
        return view('admin.appointments', compact('appointments'));
    }

    // Delete Appointment
    public function deleteAppointment($id)
    {
        $this->authorizeAdmin();
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();
        return response()->json(['success' => true]);
    }

    // Helper: only admin access
    private function authorizeAdmin()
    {
        if (!session()->has('user_id') || session('user_role') !== 'admin') {
            abort(403, 'Unauthorized access');
        }
    }
}
