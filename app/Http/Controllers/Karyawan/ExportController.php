<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExportController extends Controller
{
    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $employee = optional($user)->employee;
        $leaves = $employee ? $employee->leaveRequests()->latest()->get() : collect();

        $filename = 'rekap-cuti-'.$user->username.'.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($leaves) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // Headers
            fputcsv($file, ['Tanggal Mulai', 'Tanggal Selesai', 'Hari', 'Alasan', 'Status']);
            
            // Data
            foreach ($leaves as $leave) {
                fputcsv($file, [
                    optional($leave->start_date)->format('d/m/Y'),
                    optional($leave->end_date)->format('d/m/Y'),
                    $leave->days_total,
                    $leave->reason,
                    ucfirst($leave->status)
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $employee = optional($user)->employee;
        $leaves = $employee ? $employee->leaveRequests()->latest()->get() : collect();

        // Return view with print-friendly styling
        return view('karyawan.export_pdf', compact('user','employee','leaves'));
    }
}


