<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('employee.index', compact('employees'));
    }

    public function store(Request $request)
    {
        Employee::create([
            'name' => $request->name,
            'age' => $request->age,
            'length_of_work' => $request->length_of_work,
            'qr_token' => Str::random(15),
        ]);
        return back()->with('success', 'Karyawan berhasil dibuat!');
    }

    public function showQr($id)
    {
        $employee = Employee::findOrFail($id);
        $qrInfo = QrCode::size(250)->generate($employee->qr_token);
        return view('employee.qr', compact('employee', 'qrInfo'));
    }
}
