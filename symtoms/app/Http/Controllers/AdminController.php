<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB; // Agar DB facade import karna chahein

class AdminController extends Controller
{
    // Admin Dashboard ka main page
    public function index()
    {
        // Total users ki tadaad nikalna
        $totalUsers = User::count();

        // Dashboard view return karna
        return view('admin.dashboard', compact('totalUsers'));
    }

    // Users ki list dikhane ke liye
    public function showUsers()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    // NAYA FUNCTION: Active Users nikalne ke liye
    public function activeUsers()
    {
        // Sessions table aur Users table ko join kar ke active users nikalna
        $activeUsers = DB::table('sessions')
            ->join('users', 'sessions.user_id', '=', 'users.id')
            ->select('users.name', 'users.email', 'users.role', 'sessions.ip_address', 'sessions.last_activity')
            ->whereNotNull('sessions.user_id')
            ->distinct()
            ->get();

        return view('admin.active-users', compact('activeUsers'));
    }
public function tips() {
    return view('healthy-tips');
}

public function hospitals() {
    return view('hospitals');
}

public function reminders() {
    return view('pill-reminders');
}
    // Admin kisi user ko delete karna chahe
    public function deleteUser($id)
    {
        $user = User::find($id);
        if($user) {
            $user->delete();
        }
        return redirect()->back()->with('success', 'User deleted successfully!');
    }
}