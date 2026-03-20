<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\School;
use App\Models\Department;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request)
{
    $q = trim((string) $request->get('q'));
    $role = $request->get('role');     // role_id
    $status = $request->get('status');

    $users = \App\Models\User::query()
        ->with(['role', 'school', 'department'])
        ->when($q, function ($query) use ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        })
        ->when($role, fn($query) => $query->where('role_id', $role))
        ->when($status, fn($query) => $query->where('status', $status))
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $roles = \App\Models\Role::whereIn('name', ['admin', 'teacher'])
        ->orderBy('name')
        ->get(['id', 'name']);

    return view('users.index', compact('users', 'roles', 'q', 'role', 'status'));
}
    public function create()
    {
        $roles = Role::whereIn('name', ['admin', 'teacher'])->orderBy('name')->get();
        $schools = School::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('users.create', compact('roles','schools','departments'));
    }

    public function store(Request $request)
    {
        $roles = Role::whereIn('name', ['admin', 'teacher'])->pluck('id', 'name'); // ['admin'=>1,'teacher'=>2]

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role_id' => ['required', Rule::in($roles->values()->all())],
            'school_id' => ['nullable', 'exists:schools,id'],
            'department_id' => [
                'nullable',
                Rule::exists('departments', 'id')->where(fn ($q) =>
                    $q->where('school_id', $request->school_id)
                ),

            ],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ]);

        // Admin бол school/department-ийг null болгож цэвэрхэн байлгаж болно
        $adminRoleId = $roles['admin'] ?? null;
        if ($adminRoleId && (int)$data['role_id'] === (int)$adminRoleId) {
            $data['school_id'] = null;
            $data['department_id'] = null;
        }

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User created');
    }

    public function edit(User $user)
    {
        $roles = Role::whereIn('name', ['admin', 'teacher'])->orderBy('name')->get();
        $schools = School::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('users.edit', compact('user','roles','schools','departments'));
    }

    public function update(Request $request, User $user)
    {
        $roles = Role::whereIn('name', ['admin', 'teacher'])->pluck('id', 'name');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users','email')->ignore($user->id)],
            'password' => ['nullable', 'min:6'],
            'role_id' => ['required', Rule::in($roles->values()->all())],
            'school_id' => ['nullable', 'exists:schools,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ]);

        $adminRoleId = $roles['admin'] ?? null;
        if ($adminRoleId && (int)$data['role_id'] === (int)$adminRoleId) {
            $data['school_id'] = null;
            $data['department_id'] = null;
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Хэрэглэгч амжилттай шинэчлэгдлээ.');
    }

    public function destroy(User $user)
    {
        // өөрийгөө устгахгүй хамгаалалт
        if (auth()->id() === $user->id) {
            return back()->with('success', "Та өөрийгөө устгаж болохгүй.");
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Хэрэглэгч амжилттай устгагдлаа.');
    }
}