<?php

namespace App\Http\Controllers;

use App\Models\NewsType;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class NewsTypeController extends Controller
{
    // =========================
    // ADMIN
    // =========================

    public function adminIndex(Request $request)
    {
        $departmentId = $request->get('department_id');
        $q = trim((string) $request->get('q'));

        $newsTypes = NewsType::query()
            ->with('department')
            ->when($q, fn ($query) =>
                $query->where('name', 'like', "%{$q}%")
            )
            ->when($departmentId, fn ($query) =>
                $query->where('department_id', $departmentId)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get(['id', 'name']);

        return view('news-types.admin.index', compact(
            'newsTypes',
            'departments',
            'departmentId',
            'q'
        ));
    }

    public function adminCreate()
    {
        $departments = Department::orderBy('name')->get(['id', 'name']);

        return view('news-types.admin.create', compact('departments'));
    }

    public function adminStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'department_id' => ['required', 'exists:departments,id'],
        ]);

        NewsType::create($data);

        return redirect()
            ->route('admin.news-types.index')
            ->with('success', 'Мэдээний төрөл амжилттай бүртгэгдлээ.');
    }

    public function adminEdit(NewsType $newsType)
    {
        $newsType->load('department');
        $departments = Department::orderBy('name')->get(['id', 'name']);

        return view('news-types.admin.edit', compact('newsType', 'departments'));
    }

    public function adminUpdate(Request $request, NewsType $newsType)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'department_id' => ['required', 'exists:departments,id'],
        ]);

        $newsType->update($data);

        return redirect()
            ->route('admin.news-types.index')
            ->with('success', 'Мэдээний төрөл шинэчлэгдлээ.');
    }

    public function adminDestroy(NewsType $newsType)
    {
        $newsType->delete();

        return redirect()
            ->route('admin.news-types.index')
            ->with('success', 'Мэдээний төрөл устлаа.');
    }

    // =========================
    // TEACHER
    // =========================

    public function teacherIndex(Request $request)
    {
        $user = $request->user();
        $q = trim((string) $request->get('q'));

        if (!$user->department_id) {
            abort(403, 'Teacher has no department assigned.');
        }

        $newsTypes = NewsType::query()
            ->with('department')
            ->where('department_id', $user->department_id)
            ->when($q, fn ($query) =>
                $query->where('name', 'like', "%{$q}%")
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $department = Department::findOrFail($user->department_id);

        return view('news-types.teacher.index', compact(
            'newsTypes',
            'department',
            'q'
        ));
    }

    public function teacherCreate(Request $request)
    {
        $user = $request->user();

        if (!$user->department_id) {
            abort(403, 'Teacher has no department assigned.');
        }

        $department = Department::findOrFail($user->department_id);

        return view('news-types.teacher.create', compact('department'));
    }

    public function teacherStore(Request $request)
    {
        $user = $request->user();

        if (!$user->department_id) {
            abort(403, 'Teacher has no department assigned.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $data['department_id'] = $user->department_id;

        NewsType::create($data);

        return redirect()
            ->route('teacher.news-types.index')
            ->with('success', 'Мэдээний төрөл амжилттай бүртгэгдлээ.');
    }

    public function teacherEdit(Request $request, NewsType $newsType)
    {
        Gate::authorize('update', $newsType);

        $newsType->load('department');

        return view('news-types.teacher.edit', compact('newsType'));
    }

    public function teacherUpdate(Request $request, NewsType $newsType)
    {
        Gate::authorize('update', $newsType);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $newsType->update($data);

        return redirect()
            ->route('teacher.news-types.index')
            ->with('success', 'Мэдээний төрөл шинэчлэгдлээ.');
    }

    public function teacherDestroy(Request $request, NewsType $newsType)
    {
        Gate::authorize('delete', $newsType);

        $newsType->delete();

        return redirect()
            ->route('teacher.news-types.index')
            ->with('success', 'Мэдээний төрөл устлаа.');
    }
}