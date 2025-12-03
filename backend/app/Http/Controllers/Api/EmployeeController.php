<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        return response()->json(Employee::orderByDesc('id')->paginate(10));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:employees,email'],
            'phone'      => ['nullable', 'string', 'max:50'],
            'position'   => ['nullable', 'string', 'max:255'],
            'salary'     => ['nullable', 'numeric', 'min:0'],
            'hired_at'   => ['nullable', 'date'],
        ]);

        $employee = Employee::create($data);
        return response()->json($employee, Response::HTTP_CREATED);
    }

    public function show(Employee $employee)
    {
        return response()->json($employee);
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'first_name' => ['sometimes', 'required', 'string', 'max:255'],
            'last_name'  => ['sometimes', 'required', 'string', 'max:255'],
            'email'      => ['sometimes', 'required', 'email', 'max:255', Rule::unique('employees', 'email')->ignore($employee->id)],
            'phone'      => ['nullable', 'string', 'max:50'],
            'position'   => ['nullable', 'string', 'max:255'],
            'salary'     => ['nullable', 'numeric', 'min:0'],
            'hired_at'   => ['nullable', 'date'],
        ]);

        $employee->update($data);
        return response()->json($employee);
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
