<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\School;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('school')->latest()->paginate(10);
        return view('departments.layout', compact('departments'));
    }

    public function create()
    {
        $schools = School::orderBy('name')->get();
        return view('departments.create', compact('schools'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        Department::create($data);

        return redirect()->route('admin.departments.index')->with('success', 'Тэнхим амжилттай нэмэгдлээ');
    }

    public function show(Department $department)
    {
        $department->load(['school', 'programs']);
        return view('departments.show', compact('department'));
    }
    public function publicShow(Department $department)
    {
        $department->load('programs');

        $menus = $department->menus()
            ->with('children')
            ->get();

        return view('DepartmentPage.show', compact('department', 'menus'));
    }
        public function publicShow(Department $department)
        {
            // Тэнхимийн page дээр програмуудаа харуулах бол:
            $department->load('programs'); // Department model дээр programs() байгаа гэж үзэв

            return view('DepartmentPage.layout', compact('department'));
            // эсвэл: return view('DepartmentPage.show', compact('department'));
        }
    public function edit(Department $department)
    {
        $schools = School::orderBy('name')->get();
        return view('departments.edit', compact('department', 'schools'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $department->update($data);

        return redirect()->route('admin.departments.index')->with('success', 'Тэнхим амжилттай шинэчлэгдлээ.');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('admin.departments.index')->with('success', 'Тэнхим амжилттай устлаа.');
    }
    public function bySchool(School $school)
    {
        $departments = $school->departments()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json($departments);
    }
}