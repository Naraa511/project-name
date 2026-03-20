<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
class DepartmentController extends Controller
{
        public function publicShow(Department $department)
    {
        $department->load([
            'school',
            'programs.degreeType',
            'menus.childrenRecursive',
        ]);

        $menus = $department->menus()
            ->whereNull('parent_id')
            ->with('childrenRecursive')
            ->orderBy('sort_order')
            ->get();

        $programs = $department->programs()
            ->with('degreeType')
            ->latest()
            ->get();

        $newsList = News::with('newsType')
            ->where('department_id', $department->id)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->take(6)
            ->get();

        return view('DepartmentPage.home', compact(
            'department',
            'menus',
            'programs',
            'newsList'
        ));
    }

    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $schoolId = $request->string('school_id')->toString();

        $departments = Department::with('school')
            ->when($q, fn ($query) =>
                $query->where('name', 'like', "%{$q}%")
            )
            ->when($schoolId, fn ($query) =>
                $query->where('school_id', $schoolId)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $schools = School::orderBy('name')->get();

        return view('departments.index', compact(
            'departments',
            'schools',
            'q',
            'schoolId'
        ));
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
        $department->load(['school', 'programs.degreeType']);

        $menus = $department->menus()
            ->with('children')
            ->get();

        $programs = $department->programs;

        return view('DepartmentPage.home', compact('department', 'menus', 'programs'));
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