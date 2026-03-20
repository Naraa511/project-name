<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Department;
use App\Models\NewsType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = News::with(['department', 'newsType'])->latest();

        // багш зөвхөн өөрийн тэнхимийн мэдээг харна
        if ($user->role !== 'admin') {
            $query->where('department_id', $user->department_id);
        }

        $news = $query->get();

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $user = auth()->user();

        $departments = $user->role === 'admin'
            ? Department::all()
            : Department::where('id', $user->department_id)->get();

        $newsTypes = NewsType::when($user->role !== 'admin', function ($q) use ($user) {
            $q->where('department_id', $user->department_id);
        })->get();

        return view('admin.news.create', compact('departments', 'newsTypes'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'news_type_id' => 'nullable|exists:news_types,id',
            'department_id' => $user->role === 'admin'
                ? 'required|exists:departments,id'
                : 'nullable',
        ]);

        // department_id шийдэх
        $departmentId = $user->role === 'admin'
            ? $request->department_id
            : $user->department_id;

        // зураг upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        // publish logic (checkbox name="publish" гэж үзэв)
        $validated['published_at'] = $request->has('publish') ? now() : null;

        News::create([
            ...$validated,
            'department_id' => $departmentId,
        ]);

        return redirect()->route('news.index')
            ->with('success', 'Мэдээ амжилттай нэмэгдлээ.');
    }

    public function edit(News $news)
    {
        $this->authorizeAction($news);

        $user = auth()->user();

        $departments = $user->role === 'admin'
            ? Department::all()
            : Department::where('id', $user->department_id)->get();

        $newsTypes = NewsType::when($user->role !== 'admin', function ($q) use ($user) {
            $q->where('department_id', $user->department_id);
        })->get();

        return view('admin.news.edit', compact('news', 'departments', 'newsTypes'));
    }

    public function update(Request $request, News $news)
    {
        $this->authorizeAction($news);

        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'news_type_id' => 'nullable|exists:news_types,id',
            'department_id' => $user->role === 'admin'
                ? 'required|exists:departments,id'
                : 'nullable',
        ]);

        $departmentId = $user->role === 'admin'
            ? $request->department_id
            : $user->department_id;

        // зураг солих
        if ($request->hasFile('image')) {
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }

            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        // publish toggle
        $validated['published_at'] = $request->has('publish')
            ? ($news->published_at ?? now())
            : null;

        $news->update([
            ...$validated,
            'department_id' => $departmentId,
        ]);

        return redirect()->route('news.index')
            ->with('success', 'Мэдээ шинэчлэгдлээ.');
    }

    public function destroy(News $news)
    {
        $this->authorizeAction($news);

        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();

        return back()->with('success', 'Мэдээ устгагдлаа.');
    }

    /*
    |--------------------------------------------------------------------------
    | Permission helper
    |--------------------------------------------------------------------------
    */
    private function authorizeAction(News $news)
    {
        $user = auth()->user();

        if ($user->role !== 'admin' && $news->department_id !== $user->department_id) {
            abort(403, 'Танд эрх байхгүй.');
        }
    }
}