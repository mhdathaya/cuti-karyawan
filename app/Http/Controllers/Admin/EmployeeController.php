<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int)($request->get('per_page', 10));
        if (!in_array($perPage, [5,10,25,50,100])) { $perPage = 10; }
        $q = trim((string)$request->get('q', ''));

        $usersQuery = User::with('employee')->orderBy('name');

        if ($q !== '') {
            $usersQuery->where(function($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('username', 'like', "%{$q}%")
                      ->orWhereHas('employee', function($sub) use ($q) {
                          $sub->where('nip', 'like', "%{$q}%")
                              ->orWhere('position', 'like', "%{$q}%")
                              ->orWhere('department', 'like', "%{$q}%");
                      });
            });
        }

        $users = $usersQuery->paginate($perPage)->withQueryString();

        return view('admin.employees.index', compact('users', 'perPage', 'q'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,karyawan,atasan',
            'nip' => 'required|string|unique:employees,nip',
            'position' => 'nullable|string',
            'department' => 'nullable|string',
            'join_date' => 'nullable|date',
            'annual_quota' => 'nullable|integer|min:0',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'] ?? null,
            'password' => $data['password'],
            'role' => $data['role'],
        ]);

        Employee::create([
            'user_id' => $user->id,
            'nip' => $data['nip'],
            'position' => $data['position'] ?? null,
            'department' => $data['department'] ?? null,
            'join_date' => $data['join_date'] ?? null,
            'annual_quota' => $data['annual_quota'] ?? 12,
        ]);

        return redirect()->route('admin.employees.index')->with('status', 'Karyawan ditambahkan');
    }

    public function show(User $employee)
    {
        $user = $employee->load('employee');
        return view('admin.employees.show', compact('user'));
    }

    public function edit(User $employee)
    {
        $user = $employee->load('employee');
        return view('admin.employees.edit', compact('user'));
    }

    public function update(Request $request, User $employee)
    {
        $user = $employee;
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,karyawan,atasan',
            'nip' => 'nullable|string|unique:employees,nip,' . optional($user->employee)->id,
            'position' => 'nullable|string',
            'department' => 'nullable|string',
            'join_date' => 'nullable|date',
            'annual_quota' => 'nullable|integer|min:0',
        ]);

        $user->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'role' => $validated['role'],
        ]);

        $employeeData = [
            'nip' => $validated['nip'] ?? optional($user->employee)->nip,
            'position' => $validated['position'] ?? null,
            'department' => $validated['department'] ?? null,
            'join_date' => $validated['join_date'] ?? null,
            'annual_quota' => $validated['annual_quota'] ?? optional($user->employee)->annual_quota ?? 12,
        ];

        if ($user->employee) {
            $user->employee->update($employeeData);
        } else {
            Employee::create(array_merge($employeeData, [ 'user_id' => $user->id ]));
        }

        return redirect()->route('admin.employees.index')->with('status', 'Karyawan diperbarui');
    }

    public function destroy(Employee $employee)
    {
        $employee->user()->delete();
        $employee->delete();
        return back()->with('status', 'Karyawan dihapus');
    }
} 