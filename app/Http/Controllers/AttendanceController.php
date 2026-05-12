<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function scanner()
    {
        return view('attendance.scanner');
    }

    public function process(Request $request)
    {
        $employee = Employee::where('qr_token', $request->qr_token)->first();

        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'QR Code Tidak Dikenali!']);
        }

        $today = date('Y-m-d');
        $timeNow = date('H:i:s');
        $attendance = Attendance::where('employee_id', $employee->id)->where('date', $today)->first();

        if ($attendance) {
            if ($attendance->time_out == null) {
                $attendance->update(['time_out' => $timeNow]);
                return response()->json(['success' => true, 'message' => 'Berhasil Absen Pulang: ' . $employee->name]);
            } else {
                return response()->json(['success' => false, 'message' => 'Anda sudah Absen Masuk dan Pulang hari ini!']);
            }
        }

        Attendance::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'time_in' => $timeNow
        ]);
        return response()->json(['success' => true, 'message' => 'Berhasil Absen Masuk: ' . $employee->name]);
    }
}
