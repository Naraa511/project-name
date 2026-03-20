<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\School;
use App\Models\Department;
use App\Models\DegreeType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Models\StudyMode;

class ProgramController extends Controller
{ 
    //тэнхимүүдийн веб дээрх хөтөлбөрүүдийн дэлгэрэнгүй харуулах хэсэг 
    public function show(Program $program)
    {
        $program->load(['department.school', 'degreeType']);

        $department = $program->department;

        $menus = $department->menus()
            ->with('children')
            ->get();

        $otherPrograms = $department->programs()
            ->orderBy('name')
            ->get();

        return view('programs.show', compact(
            'program',
            'department',
            'menus',
            'otherPrograms'
        ));
    }


    // public function programList()
    // {
    //     $programs = Program::with(['department.school'])
    //         ->orderBy('name')
    //         ->get();

    //     return view('layouts.university.programslist', compact('programs'));
public function programList(Request $request)
{
    $q = $request->string('q')->toString();

    $baseQuery = Program::query()
        ->with('studyModes')
        ->when($q, function ($query) use ($q) {
            $query->where('name', 'like', '%' . $q . '%');
        })
        ->orderBy('name');

    $dayPrograms = (clone $baseQuery)
        ->whereHas('studyModes', function ($query) {
            $query->where('name', 'Өдрийн сургалт');
        })
        ->get();

    $dualPrograms = (clone $baseQuery)
        ->whereHas('studyModes', function ($query) {
            $query->where('name', 'Хос хөтөлбөр');
        })
        ->get();

    $eveningPrograms = (clone $baseQuery)
        ->whereHas('studyModes', function ($query) {
            $query->where('name', 'Орой, Эчнээ');
        })
        ->get();

    return view('layouts.university.programslist', compact(
        'dayPrograms',
        'dualPrograms',
        'eveningPrograms',
        'q'
    ));
}
    // =========================
    // ADMIN
    // =========================
    public function adminIndex(Request $request)
    {
        $schoolId = $request->get('school_id');
        $deptId   = $request->get('department_id');
        $degreeId = $request->get('degree_types_id');
        $q        = trim((string) $request->get('q'));

        $programs = Program::query()
            ->with(['department.school', 'degreeType'])
            ->when($q, fn ($query) =>
                $query->where('name', 'like', "%{$q}%")
            )
            ->when($schoolId, fn ($query) =>
                $query->whereHas('department', fn ($d) => $d->where('school_id', $schoolId))
            )
            ->when($deptId, fn ($query) => $query->where('department_id', $deptId))
            ->when($degreeId, fn ($query) => $query->where('degree_types_id', $degreeId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $schools = School::orderBy('name')->get(['id', 'name']);

        $departments = Department::query()
            ->when($schoolId, fn ($q) => $q->where('school_id', $schoolId))
            ->orderBy('name')
            ->get(['id', 'name', 'school_id']);

        $degreeTypes = DegreeType::orderBy('name')->get(['id', 'name']);

        return view('programs.admin.index', compact(
            'programs',
            'schools',
            'departments',
            'degreeTypes',
            'schoolId',
            'deptId',
            'degreeId',
            'q'
        ));
    }

    public function adminCreate()
    {
        $schools = School::orderBy('name')->get(['id', 'name']);
        $degreeTypes = DegreeType::orderBy('name')->get(['id', 'name']);
        $studyModes = StudyMode::orderBy('name')->get();
        return view('programs.admin.create', compact('schools', 'degreeTypes', 'studyModes'));
    }

    // public function adminStore(Request $request)
    // {
    //     $data = $request->validate([
    //         'school_id' => ['required', 'exists:schools,id'],
    //         'department_id' => [
    //             'required',
    //             Rule::exists('departments', 'id')->where(fn ($q) =>
    //                 $q->where('school_id', $request->school_id)
    //             ),
    //         ],
    //         'degree_types_id' => ['required', 'exists:degree_types,id'],
    //         'name' => ['required', 'string', 'max:255'],
    //         'description' => ['nullable', 'string'],
    //         'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    //         'study_modes' => ['nullable', 'array'],
    //         'study_modes.*' => ['exists:study_modes,id'],
    //     ]);

    //     if ($request->hasFile('image')) {
    //         $data['image'] = $request->file('image')->store('programs', 'public');
    //     }

    //     unset($data['school_id']);
        
    //     Program::create($data);
    //     $program->studyModes()->sync($request->input('study_modes', []));
    //     return redirect()
    //         ->route('admin.programs.index')
    //         ->with('success', 'Хөтөлбөр амжилттай бүртгэгдлээ');
    // }
public function adminStore(Request $request)
{
    $data = $request->validate([
        'school_id' => ['required', 'exists:schools,id'],
        'department_id' => [
            'required',
            Rule::exists('departments', 'id')->where(fn ($q) =>
                $q->where('school_id', $request->school_id)
            ),
        ],
        'degree_types_id' => ['required', 'exists:degree_types,id'],
        'name' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'study_modes' => ['nullable', 'array'],
        'study_modes.*' => ['exists:study_modes,id'],
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('programs', 'public');
    }

    unset($data['school_id']);

    $program = Program::create($data);
    $program->studyModes()->sync($request->input('study_modes', []));

    return redirect()
        ->route('admin.programs.index')
        ->with('success', 'Хөтөлбөр амжилттай бүртгэгдлээ');
}
    public function adminEdit(Program $program)
    {
        $program->load(['department.school', 'degreeType', 'studyModes']);
        $studyModes = StudyMode::orderBy('name')->get();
        $schools = School::orderBy('name')->get(['id', 'name']);
        $degreeTypes = DegreeType::orderBy('name')->get(['id', 'name']);

        $departments = Department::where('school_id', $program->department->school_id)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('programs.admin.edit', compact('program', 'schools', 'departments', 'degreeTypes', 'studyModes'));
    }

    public function adminUpdate(Request $request, Program $program)
    {
        $schoolId = $request->get('school_id');

        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'department_id' => [
                'required',
                Rule::exists('departments', 'id')->where(fn ($q) =>
                    $q->where('school_id', $schoolId)
                ),
            ],
            'degree_types_id' => ['required', 'exists:degree_types,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'study_modes' => ['nullable', 'array'],
            'study_modes.*' => ['exists:study_modes,id'],    
        ]);

        if ($request->hasFile('image')) {
            if ($program->image && Storage::disk('public')->exists($program->image)) {
                Storage::disk('public')->delete($program->image);
            }

            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        unset($data['school_id']);

        $program->update($data);
        $program->studyModes()->sync($request->input('study_modes', []));
        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Хөтөлбөр шинэчлэгдлээ');
    }

    public function adminDestroy(Program $program)
    {
        if ($program->image && Storage::disk('public')->exists($program->image)) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Хөтөлбөр устлаа');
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

        if (!$user->department_id) {
            abort(403, 'Teacher has no department assigned.');
        }
         $studyModes = StudyMode::orderBy('name')->get();
        $department = Department::with('school')->findOrFail($user->department_id);
        $degreeTypes = DegreeType::orderBy('name')->get(['id', 'name']);

        return view('programs.teacher.create', compact('department', 'degreeTypes', 'studyModes'));
    }

    // public function teacherStore(Request $request)
    // {
    //     $user = $request->user();

    //     if (!$user->department_id) {
    //         abort(403, 'Teacher has no department assigned.');
    //     }

    //     $data = $request->validate([
    //         'degree_types_id' => ['required', 'exists:degree_types,id'],
    //         'name' => ['required', 'string', 'max:255'],
    //         'description' => ['nullable', 'string'],
    //         'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    //         'study_modes' => ['nullable', 'array'],
    //         'study_modes.*' => ['exists:study_modes,id'],
    //     ]);

    //     if ($request->hasFile('image')) {
    //         $data['image'] = $request->file('image')->store('programs', 'public');
    //     }

    //     $data['department_id'] = $user->department_id;

    //     Program::create($data);
    //     $program->studyModes()->sync($request->input('study_modes', []));
    //     return redirect()
    //         ->route('teacher.programs.index')
    //         ->with('success', 'Хөтөлбөр амжилттай бүртгэгдлээ');
    // }
public function teacherStore(Request $request)
{
    $user = $request->user();

    if (!$user->department_id) {
        abort(403, 'Teacher has no department assigned.');
    }

    $data = $request->validate([
        'degree_types_id' => ['required', 'exists:degree_types,id'],
        'name' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'study_modes' => ['nullable', 'array'],
        'study_modes.*' => ['exists:study_modes,id'],
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('programs', 'public');
    }

    $data['department_id'] = $user->department_id;

    $program = Program::create($data);
    $program->studyModes()->sync($request->input('study_modes', []));

    return redirect()
        ->route('teacher.programs.index')
        ->with('success', 'Хөтөлбөр амжилттай бүртгэгдлээ');
}
    public function teacherEdit(Request $request, Program $program)
    {
        Gate::authorize('update', $program);
        $studyModes = StudyMode::orderBy('name')->get();
        $program->load(['degreeType', 'department.school', 'studyModes']);
        $degreeTypes = DegreeType::orderBy('name')->get(['id', 'name']);

        return view('programs.teacher.edit', compact('program', 'degreeTypes','studyModes'));
    }

    public function teacherUpdate(Request $request, Program $program)
    {
        Gate::authorize('update', $program);

        $data = $request->validate([
            'degree_types_id' => ['required', 'exists:degree_types,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'study_modes' => ['nullable', 'array'],
            'study_modes.*' => ['exists:study_modes,id'],
        ]);

        if ($request->hasFile('image')) {
            if ($program->image && Storage::disk('public')->exists($program->image)) {
                Storage::disk('public')->delete($program->image);
            }

            $data['image'] = $request->file('image')->store('programs', 'public');
        }
       
        $program->update($data);
 $program->studyModes()->sync($request->input('study_modes', []));
        return redirect()
            ->route('teacher.programs.index')
            ->with('success', 'Хөтөлбөр шинэчлэгдлээ');
    }

    public function teacherDestroy(Request $request, Program $program)
    {
        Gate::authorize('delete', $program);

        if ($program->image && Storage::disk('public')->exists($program->image)) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return redirect()
            ->route('teacher.programs.index')
            ->with('success', 'Хөтөлбөр устлаа');
    }
}