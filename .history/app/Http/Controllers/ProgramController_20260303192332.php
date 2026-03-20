<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\School;
use App\Models\Department;
use App\Models\DegreeType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    // =========================
    // ADMIN
    // =========================

    public function adminIndex(Request $request)
    {
        $schoolId = $request->get('school_id');
        $deptId = $request->get('department_id');
        $q = trim((string) $request->get('q'));

        $programs = Program::query()
            ->with(['department.school', 'degreeType'])
            ->when($q, function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%");
            })
            ->when($schoolId, function ($query) use ($schoolId) {
                $query->whereHas('department', fn($d) => $d->where('school_id', $schoolId));
            })
            ->when($deptId, fn($query) => $query->where('department_id', $deptId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $schools = School::orderBy('name')->get(['id', 'name']);

        // department filter dropdown (хэрвээ school сонгосон бол тэр school-ийнхийг л харуулна)
        $departments = Department::query()
            ->when($schoolId, fn($q) => $q->where('school_id', $schoolId))
            ->orderBy('name')
            ->get(['id', 'name', 'school_id']);

        return view('programs.admin.index', compact(
            'programs', 'schools', 'departments', 'schoolId', 'deptId', 'q'
        ));
    }

    public function adminCreate()
    {
        $schools = School::orderBy('name')->get(['id', 'name']);
        $degreeTypes = DegreeType::orderBy('name')->get(['id', 'name']);

        return view('programs.admin.create', compact('schools', 'degreeTypes'));
    }

    public function adminStore(Request $request)
    {
        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'], // form дээр department filter хийхэд хэрэгтэй
            'department_id' => [
                'required',
                Rule::exists('departments', 'id')->where(fn($q) =>
                    $q->where('school_id', $request->school_id)
                ),
            ],
            'degree_type_id' => ['required', 'exists:degree_types,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        // programs table-д school_id байхгүй — зөвхөн department_id хадгална
        unset($data['school_id']);

        Program::create($data);

        return redirect()->route('programs.index')->with('success', 'Program created');
    }

    public function adminEdit(Program $program)
    {
        $program->load(['department.school', 'degreeType']);

        $schools = School::orderBy('name')->get(['id', 'name']);
        $degreeTypes = DegreeType::orderBy('name')->get(['id', 'name']);

        // edit дээр department select-д тухайн school-ийн departments
        $departments = Department::where('school_id', $program->department->school_id)
            ->orderBy('name')->get(['id', 'name']);

        return view('programs.admin.edit', compact('program', 'schools', 'departments', 'degreeTypes'));
    }

    public function adminUpdate(Request $request, Program $program)
    {
        $schoolId = $request->get('school_id');

        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'department_id' => [
                'required',
                Rule::exists('departments', 'id')->where(fn($q) =>
                    $q->where('school_id', $schoolId)
                ),
            ],
            'degree_type_id' => ['required', 'exists:degree_types,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        unset($data['school_id']);

        $program->update($data);

        return redirect()->route('programs.index')->with('success', 'Program updated');
    }

    public function adminDestroy(Program $program)
    {
        $program->delete();
        return redirect()->route('programs.index')->with('success', 'Program deleted');
    }

    // =========================
    // TEACHER
    // =========================

    public function teacherIndex(Request $request)
    {
        $user = $request->user();

        $programs = Program::query()
            ->with(['degreeType'])
            ->where('department_id', $user->department_id)
            ->latest()
            ->paginate(10);

        return view('programs.teacher.index', compact('programs'));
    }

    public function teacherCreate(Request $request)
    {
        $user = $request->user();

        // teacher-д department_id байхгүй бол program нэмэхийг хаана
        if (!$user->department_id) {
            abort(403, 'Teacher has no department assigned.');
        }

        $department = Department::with('school')->findOrFail($user->department_id);
        $degreeTypes = DegreeType::orderBy('name')->get(['id', 'name']);

        return view('programs.teacher.create', compact('department', 'degreeTypes'));
    }

    public function teacherStore(Request $request)
    {
        $user = $request->user();

        if (!$user->department_id) {
            abort(403, 'Teacher has no department assigned.');
        }

        $data = $request->validate([
            'degree_type_id' => ['required', 'exists:degree_types,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $data['department_id'] = $user->department_id;

        Program::create($data);

        return redirect()->route('teacher.programs.index')->with('success', 'Program created');
    }
}