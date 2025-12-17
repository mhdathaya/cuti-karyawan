<?php

namespace App\Http\Controllers\Atasan;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $pendingLeaves = LeaveRequest::where('status', 'pending')->count();
        $approvedLeaves = LeaveRequest::where('status', 'approved')->count();
        $rejectedLeaves = LeaveRequest::where('status', 'rejected')->count();
        $totalLeaves = LeaveRequest::count();

        $perPage = (int) $request->integer('per_page', 10);
        if (!in_array($perPage, [5,10,25,50,100], true)) { $perPage = 10; }
        $q = trim((string) $request->get('q', ''));

        $requests = LeaveRequest::with(['employee.user', 'type'])
            ->where('status', 'pending')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->whereHas('employee.user', function($u) use ($q){
                            $u->where('name', 'like', "%{$q}%")
                              ->orWhere('username', 'like', "%{$q}%");
                        })
                      ->orWhereHas('employee', function($e) use ($q){
                            $e->where('nip', 'like', "%{$q}%")
                              ->orWhere('position', 'like', "%{$q}%")
                              ->orWhere('department', 'like', "%{$q}%");
                        });
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('dashboard.atasan', [
            'pendingLeaves' => $pendingLeaves,
            'approvedLeaves' => $approvedLeaves,
            'rejectedLeaves' => $rejectedLeaves,
            'totalLeaves' => $totalLeaves,
            'requests' => $requests,
            'perPage' => $perPage,
            'q' => $q,
        ]);
    }
}
