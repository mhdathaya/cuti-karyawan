<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Logic: total = semua user berperan karyawan
        // aktif = user berperan karyawan yang memiliki entri di tabel employees
        // non-aktif = user berperan karyawan yang BELUM punya entri employees
        $totalStaff = User::where('role', 'karyawan')->count();
        $activeStaff = Employee::whereHas('user', function($q){ $q->where('role','karyawan'); })->count();
        $nonActiveStaff = User::where('role','karyawan')->doesntHave('employee')->count();

        $pendingLeaves = LeaveRequest::where('status', 'pending')->count();

        $perPage = (int) $request->integer('per_page', 10);
        if (!in_array($perPage, [5,10,25,50,100], true)) { $perPage = 10; }
        $q = trim((string) $request->get('q', ''));

        $users = User::with('employee')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%")
                        ->orWhereHas('employee', function ($e) use ($q) {
                            $e->where('nip', 'like', "%{$q}%")
                              ->orWhere('position', 'like', "%{$q}%")
                              ->orWhere('department', 'like', "%{$q}%");
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('dashboard.admin', [
            'totalStaff' => $totalStaff,
            'activeStaff' => $activeStaff,
            'nonActiveStaff' => $nonActiveStaff,
            'pendingLeaves' => $pendingLeaves,
            'users' => $users,
            'perPage' => $perPage,
            'q' => $q,
        ]);
    }
} 