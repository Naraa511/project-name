<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Department;
use App\Models\NewsType;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    // =========================
    // PUBLIC
    // =========================

    // public function show(News $news)
    // {
    //     $news->load(['department.school', 'newsType']);

    //     $department = $news->department;

    //     $menus = $department->menus()
    //         ->with('children')
    //         ->get();

    //     $otherNews = News::query()
    //         ->where('department_id', $department->id)
    //         ->whereNotNull('published_at')
    //         ->where('id', '!=', $news->id)
    //         ->latest('published_at')
    //         ->take(6)
    //         ->get();

    //     return view('news.show', compact(
    //         'news',
    //         'department',
    //         'menus',
    //         'otherNews'
    //     ));
    // }


// public function publicShow(Department $department)
// {
//     $department->load([
//         'school',
//         'programs.degreeType',
//         'menus.childrenRecursive',
//     ]);

//     $menus = $department->menus()
//         ->whereNull('parent_id')
//         ->with('childrenRecursive')
//         ->orderBy('sort_order')
//         ->get();

//     $programs = $department->programs()
//         ->with('degreeType')
//         ->latest()
//         ->get();

//     $newsList = News::with('newsType')
//         ->where('department_id', $department->id)
//         ->whereNotNull('published_at')
//         ->latest('published_at')
//         ->take(6)
//         ->get();

//     return view('DepartmentPage.home', compact(
//         'department',
//         'menus',
//         'programs',
//         'newsList'
//     ));
// }

    public function byType(NewsType $newsType)
    {
        $news = News::query()
            ->where('news_type_id', $newsType->id)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->get();

        return view('news.by-type', compact('newsType', 'news'));
    }

    // =========================
    // ADMIN
    // =========================

    public function adminIndex(Request $request)
    {
        $departmentId = $request->get('department_id');
        $newsTypeId   = $request->get('news_type_id');
        $q            = trim((string) $request->get('q'));

        $newsList = News::query()
            ->with(['department.school', 'newsType'])
            ->when($q, fn ($query) =>
                $query->where('name', 'like', "%{$q}%")
            )
            ->when($departmentId, fn ($query) =>
                $query->where('department_id', $departmentId)
            )
            ->when($newsTypeId, fn ($query) =>
                $query->where('news_type_id', $newsTypeId)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get(['id', 'name']);
        $newsTypes = NewsType::query()
            ->when($departmentId, fn ($query) =>
                $query->where('department_id', $departmentId)
            )
            ->orderBy('name')
            ->get(['id', 'name', 'department_id']);

        return view('news.admin.index', compact(
            'newsList',
            'departments',
            'newsTypes',
            'departmentId',
            'newsTypeId',
            'q'
        ));
    }

    public function adminCreate()
    {
        $schools = School::orderBy('name')->get(['id', 'name']);

        $newsTypes = NewsType::with('department')
            ->orderBy('name')
            ->get(['id', 'name', 'department_id']);

        return view('news.admin.create', compact('schools', 'newsTypes'));
    }

    public function adminStore(Request $request)
    {
        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'news_type_id' => [
                'nullable',
                Rule::exists('news_types', 'id')->where(fn ($q) =>
                    $q->where('department_id', $request->department_id)
                ),
            ],
            'name' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
        ]);

        $departmentBelongsToSchool = Department::query()
            ->where('id', $data['department_id'])
            ->where('school_id', $data['school_id'])
            ->exists();

        if (! $departmentBelongsToSchool) {
            return back()
                ->withErrors([
                    'department_id' => 'Сонгосон тэнхим тухайн сургуульд хамаарахгүй байна.',
                ])
                ->withInput();
        }

        unset($data['school_id']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        if ($request->boolean('publish_now') && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        News::create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Мэдээ амжилттай бүртгэгдлээ.');
    }

    public function adminEdit(News $news)
    {
        $news->load(['department.school', 'newsType']);

        $schools = School::orderBy('name')->get(['id', 'name']);

        $newsTypes = NewsType::with('department')
            ->orderBy('name')
            ->get(['id', 'name', 'department_id']);

        return view('news.admin.edit', compact('news', 'schools', 'newsTypes'));
    }

    public function adminUpdate(Request $request, News $news)
    {
        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'news_type_id' => [
                'nullable',
                Rule::exists('news_types', 'id')->where(fn ($q) =>
                    $q->where('department_id', $request->department_id)
                ),
            ],
            'name' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
        ]);

        $departmentBelongsToSchool = Department::query()
            ->where('id', $data['department_id'])
            ->where('school_id', $data['school_id'])
            ->exists();

        if (! $departmentBelongsToSchool) {
            return back()
                ->withErrors([
                    'department_id' => 'Сонгосон тэнхим тухайн сургуульд хамаарахгүй байна.',
                ])
                ->withInput();
        }

        unset($data['school_id']);

        if ($request->hasFile('image')) {
            if ($news->image && Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }

            $data['image'] = $request->file('image')->store('news', 'public');
        }

        if ($request->boolean('publish_now') && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->has('unpublish')) {
            $data['published_at'] = null;
        }

        $news->update($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Мэдээ шинэчлэгдлээ.');
    }

    public function adminDestroy(News $news)
    {
        if ($news->image && Storage::disk('public')->exists($news->image)) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Мэдээ устлаа.');
    }

    // =========================
    // TEACHER
    // =========================

    public function teacherIndex(Request $request)
    {
        $user = $request->user();
        $newsTypeId = $request->get('news_type_id');
        $q = trim((string) $request->get('q'));

        $newsList = News::query()
            ->with(['newsType'])
            ->where('department_id', $user->department_id)
            ->when($q, fn ($query) =>
                $query->where('name', 'like', "%{$q}%")
            )
            ->when($newsTypeId, fn ($query) =>
                $query->where('news_type_id', $newsTypeId)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $newsTypes = NewsType::query()
            ->where('department_id', $user->department_id)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('news.teacher.index', compact(
            'newsList',
            'newsTypes',
            'newsTypeId',
            'q'
        ));
    }

    public function teacherCreate(Request $request)
    {
        $user = $request->user();

        if (! $user->department_id) {
            abort(403, 'Teacher has no department assigned.');
        }

        $department = Department::with('school')->findOrFail($user->department_id);

        $newsTypes = NewsType::query()
            ->where('department_id', $user->department_id)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('news.teacher.create', compact('department', 'newsTypes'));
    }

    public function teacherStore(Request $request)
    {
        $user = $request->user();

        if (! $user->department_id) {
            abort(403, 'Teacher has no department assigned.');
        }

        $data = $request->validate([
            'news_type_id' => [
                'nullable',
                Rule::exists('news_types', 'id')->where(fn ($q) =>
                    $q->where('department_id', $user->department_id)
                ),
            ],
            'name' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }

        $data['department_id'] = $user->department_id;

        if ($request->boolean('publish_now') && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        News::create($data);

        return redirect()
            ->route('teacher.news.index')
            ->with('success', 'Мэдээ амжилттай бүртгэгдлээ.');
    }

    public function teacherEdit(Request $request, News $news)
    {
        Gate::authorize('update', $news);

        $news->load(['department.school', 'newsType']);

        $newsTypes = NewsType::query()
            ->where('department_id', $request->user()->department_id)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('news.teacher.edit', compact('news', 'newsTypes'));
    }

    public function teacherUpdate(Request $request, News $news)
    {
        Gate::authorize('update', $news);

        $user = $request->user();

        $data = $request->validate([
            'news_type_id' => [
                'nullable',
                Rule::exists('news_types', 'id')->where(fn ($q) =>
                    $q->where('department_id', $user->department_id)
                ),
            ],
            'name' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
        ]);

        if ($request->hasFile('image')) {
            if ($news->image && Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }

            $data['image'] = $request->file('image')->store('news', 'public');
        }

        if ($request->boolean('publish_now') && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->has('unpublish')) {
            $data['published_at'] = null;
        }

        $news->update($data);

        return redirect()
            ->route('teacher.news.index')
            ->with('success', 'Мэдээ шинэчлэгдлээ.');
    }

    public function teacherDestroy(Request $request, News $news)
    {
        Gate::authorize('delete', $news);

        if ($news->image && Storage::disk('public')->exists($news->image)) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();

        return redirect()
            ->route('teacher.news.index')
            ->with('success', 'Мэдээ устлаа.');
    }
} 