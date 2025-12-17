<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int)($request->get('per_page', 10));
        if (!in_array($perPage, [5,10,25,50,100])) { $perPage = 10; }
        $q = trim((string)$request->get('q', ''));

        $query = LeaveRequest::with(['employee.user', 'type'])->latest();

        if ($q !== '') {
            $query->where(function($w) use ($q) {
                $w->whereHas('employee.user', function($u) use ($q){
                        $u->where('name', 'like', "%{$q}%")
                          ->orWhere('username', 'like', "%{$q}%");
                    })
                  ->orWhereHas('employee', function($e) use ($q){
                        $e->where('nip', 'like', "%{$q}%")
                          ->orWhere('position', 'like', "%{$q}%")
                          ->orWhere('department', 'like', "%{$q}%");
                    })
                  ->orWhere('status', 'like', "%{$q}%");
            });
        }

        $requests = $query->paginate($perPage)->withQueryString();
        return view('admin.leaves.index', compact('requests', 'perPage', 'q'));
    }

    public function approve(LeaveRequest $leave)
    {
        $leave->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);
        return back()->with('status', 'Pengajuan disetujui');
    }

    public function reject(Request $request, LeaveRequest $leave)
    {
        $leave->update([
            'status' => 'rejected',
            'approved_at' => null,
            'approved_by' => Auth::id(),
        ]);
        return back()->with('status', 'Pengajuan ditolak');
    }

    public function approvals(Request $request)
    {
        $perPage = (int)($request->get('per_page', 10));
        if (!in_array($perPage, [5,10,25,50,100])) { $perPage = 10; }
        $q = trim((string)$request->get('q', ''));

        $query = LeaveRequest::with(['employee.user'])
            ->where('status', 'pending')
            ->latest();

        if ($q !== '') {
            $query->where(function($w) use ($q) {
                $w->whereHas('employee.user', function($u) use ($q){
                        $u->where('name', 'like', "%{$q}%")
                          ->orWhere('username', 'like', "%{$q}%");
                    })
                  ->orWhereHas('employee', function($e) use ($q){
                        $e->where('nip', 'like', "%{$q}%")
                          ->orWhere('position', 'like', "%{$q}%")
                          ->orWhere('department', 'like', "%{$q}%");
                    });
            });
        }

        $requests = $query->paginate($perPage)->withQueryString();
        return view('admin.leaves.approvals', compact('requests', 'perPage', 'q'));
    }

    public function show(LeaveRequest $leave)
    {
        $leave->load(['employee.user']);
        return view('admin.leaves.show', compact('leave'));
    }
} 