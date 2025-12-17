<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\User;

class ExportController extends Controller
{
    public function exportExcel(Request $request)
    {
        // Get all leave requests with employee and user data
        $leaves = LeaveRequest::with(['employee.user'])
            ->latest()
            ->get();

        $filename = 'rekap-cuti-semua-karyawan-'.now()->format('Y-m-d').'.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($leaves) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Headers
            fputcsv($file, ['Tanggal Input', 'Nama Karyawan', 'NIP', 'Jabatan', 'Bagian', 'Tanggal Mulai', 'Tanggal Selesai', 'Hari', 'Alasan', 'Status']);
            
            // Data
            foreach ($leaves as $leave) {
                fputcsv($file, [
                    $leave->created_at->format('d/m/Y'),
                    $leave->employee?->user?->name ?? '-',
                    $leave->employee?->nip ?? '-',
                    $leave->employee?->position ?? '-',
                    $leave->employee?->department ?? '-',
                    optional($leave->start_date)->format('d/m/Y'),
                    optional($leave->end_date)->format('d/m/Y'),
                    $leave->days_total,
                    $leave->reason ?? '-',
                    ucfirst($leave->status)
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        // Get all leave requests with employee and user data
        $leaves = LeaveRequest::with(['employee.user'])
            ->latest()
            ->get();

        // Group by employee for summary
        $employeeSummary = $leaves->groupBy('employee_id')->map(function ($employeeLeaves) {
            $employee = $employeeLeaves->first()->employee;
            return [
                'employee' => $employee,
                'total_leaves' => $employeeLeaves->count(),
                'approved_leaves' => $employeeLeaves->where('status', 'approved')->count(),
                'pending_leaves' => $employeeLeaves->where('status', 'pending')->count(),
                'rejected_leaves' => $employeeLeaves->where('status', 'rejected')->count(),
            ];
        });

        // Return view with print-friendly styling
        return view('admin.export_pdf', compact('leaves', 'employeeSummary'));
    }
}
