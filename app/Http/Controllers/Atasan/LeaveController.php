<?php

namespace App\Http\Controllers\Atasan;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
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
        return view('atasan.leaves.index', compact('requests', 'perPage', 'q'));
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
        return view('atasan.leaves.approvals', compact('requests', 'perPage', 'q'));
    }

    public function show(LeaveRequest $leave)
    {
        $leave->load(['employee.user']);
        return view('atasan.leaves.show', compact('leave'));
    }

    public function form()
    {
        $user = Auth::user();
        $employee = optional($user)->employee;
        return view('atasan.leaves.form', compact('user', 'employee'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $employee = optional($user)->employee;
        abort_unless($employee, 403, 'Data karyawan tidak ditemukan. Silakan hubungi administrator.');

        // Convert date format from dd/mm/yyyy to yyyy-mm-dd
        $startDate = $this->convertDateFormat($request->input('start_date'));
        $endDate = $this->convertDateFormat($request->input('end_date'));

        $data = $request->validate([
            'start_date' => 'required|string',
            'end_date' => 'required|string',
            'reason' => 'nullable|string|max:1000',
        ]);

        // Validate converted dates
        if (!$startDate || !$endDate) {
            return back()->withErrors(['date' => 'Format tanggal tidak valid. Gunakan format dd/mm/yyyy'])->withInput();
        }

        if ($endDate < $startDate) {
            return back()->withErrors(['end_date' => 'Tanggal masuk harus setelah atau sama dengan tanggal cuti'])->withInput();
        }

        // Check leave quota (2 times per year)
        $currentYear = date('Y');
        $approvedLeavesThisYear = $employee->leaveRequests()
            ->where('status', 'approved')
            ->whereYear('start_date', $currentYear)
            ->count();

        if ($approvedLeavesThisYear >= 2) {
            return back()->withErrors(['quota' => 'Kuota cuti tahun ' . $currentYear . ' sudah habis (maksimal 2 kali per tahun)'])->withInput();
        }

        $days = (new \Carbon\Carbon($startDate))->diffInDays((new \Carbon\Carbon($endDate))->addDay());

        $defaultLeaveTypeId = LeaveType::value('id');
        if (!$defaultLeaveTypeId) {
            $defaultLeaveTypeId = LeaveType::create([
                'name' => 'Cuti',
                'default_quota' => 12,
                'requires_approval' => true,
            ])->id;
        }

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $defaultLeaveTypeId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'days_total' => $days,
            'reason' => $data['reason'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('atasan.leaves.history')->with('status', 'Pengajuan cuti dikirim');
    }

    private function convertDateFormat($dateString)
    {
        if (empty($dateString)) {
            return null;
        }

        // Handle dd/mm/yyyy format
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $dateString, $matches)) {
            $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $year = $matches[3];
            
            // Validate date
            if (checkdate($month, $day, $year)) {
                return "{$year}-{$month}-{$day}";
            }
        }

        return null;
    }

    public function history(Request $request)
    {
        $user = Auth::user();
        $employee = optional($user)->employee;
        abort_unless($employee, 403, 'Data karyawan tidak ditemukan. Silakan hubungi administrator.');

        $perPage = (int)($request->get('per_page', 10));
        if (!in_array($perPage, [5,10,25,50,100])) { $perPage = 10; }
        $q = trim((string)$request->get('q', ''));

        $query = LeaveRequest::where('employee_id', $employee->id)->latest();
        if ($q !== '') {
            $query->where('reason', 'like', "%{$q}%")->orWhere('status', 'like', "%{$q}%");
        }
        $requests = $query->paginate($perPage)->withQueryString();

        return view('atasan.leaves.history', compact('requests', 'perPage', 'q'));
    }
}
