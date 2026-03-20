<?php

namespace App\Http\Controllers;

use App\Models\NewsType;
use App\Models\Department;
use Illuminate\Http\Request;

class NewsTypeController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $newsTypes = NewsType::with('department')->latest()->get();
            $departments = Department::orderBy('name')->get();
        } else {
            $newsTypes = NewsType::with('department')
                ->where('department_id', $user->department_id)
                ->latest()
                ->get();

            $departments = Department::where('id', $user->department_id)->get();
        }

        return view('admin.news-types.index', compact('newsTypes', 'departments'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name' => 'required|string|max:255',
        ];

        if ($user->role === 'admin') {
            $rules['department_id'] = 'required|exists:departments,id';
        }

        $validated = $request->validate($rules);

        $departmentId = $user->role === 'admin'
            ? $request->department_id
            : $user->department_id;

        NewsType::create([
            'name' => $validated['name'],
            'department_id' => $departmentId,
        ]);

        return back()->with('success', 'Мэдээний төрөл амжилттай нэмэгдлээ.');
    }

    public function update(Request $request, NewsType $newsType)
    {
        $user = auth()->user();

        if ($user->role !== 'admin' && $newsType->department_id !== $user->department_id) {
            abort(403, 'Танд энэ мэдээний төрлийг засах эрх байхгүй.');
        }

        $rules = [
            'name' => 'required|string|max:255',
        ];

        if ($user->role === 'admin') {
            $rules['department_id'] = 'required|exists:departments,id';
        }

        $validated = $request->validate($rules);

        $newsType->update([
            'name' => $validated['name'],
            'department_id' => $user->role === 'admin'
                ? $request->department_id
                : $user->department_id,
        ]);

        return back()->with('success', 'Мэдээний төрөл шинэчлэгдлээ.');
    }

    public function destroy(NewsType $newsType)
    {
        $user = auth()->user();

        if ($user->role !== 'admin' && $newsType->department_id !== $user->department_id) {
            abort(403, 'Танд энэ мэдээний төрлийг устгах эрх байхгүй.');
        }

        $newsType->delete();

        return back()->with('success', 'Мэдээний төрөл устгагдлаа.');
    }
}