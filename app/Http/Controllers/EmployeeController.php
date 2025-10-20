<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Position; // Jangan lupa tambahkan ini
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('department', 'position')->latest()->paginate(10);
        return view('page.employees.index', compact('employees'));
    }

   // app/Http/Controllers/EmployeeController.php

public function create()
{
    $departments = Department::orderBy('name')->get();
    $positions = Position::orderBy('name')->get();
    return view('page.employees.create', compact('departments', 'positions'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'    => 'required|string|max:255',
            'email'           => 'required|email|max:255|unique:employees',
            'nomor_telepon'   => 'required|string|max:20',
            'tanggal_lahir'   => 'required|date',
            'alamat'          => 'required|string',
            'tanggal_masuk'   => 'required|date',
            'status'          => 'required|string|max:50',
            'department_id'   => 'required|exists:departments,id',
            'position_id'     => 'required|exists:positions,id',
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index')->with('success', 'Karyawan baru berhasil ditambahkan.');
    }

    public function show(Employee $employee)
    {
        return view('page.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::orderBy('name')->get();
        $positions = Position::orderBy('name')->get();
        return view('page.employees.edit', compact('employee', 'departments', 'positions'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'nama_lengkap'    => 'required|string|max:255',
            'email'           => 'required|email|max:255|unique:employees,email,' . $employee->id,
            'nomor_telepon'   => 'required|string|max:20',
            'tanggal_lahir'   => 'required|date',
            'alamat'          => 'required|string',
            'tanggal_masuk'   => 'required|date',
            'status'          => 'required|string|max:50',
            'department_id'   => 'required|exists:departments,id',
            'position_id'     => 'required|exists:positions,id',
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}