<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function index()
    {
        $schools = School::latest()->paginate(10);
        return view('Schools.index', compact('schools'));
    }

    public function create()
    {
        return view('Schools.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        School::create($data);

        return redirect()->route('admin.schools.index')->with('success', 'Сургууль амжилттай нэмэгдлээ.');
    }

    public function show(School $school)
    {
        return view('Schools.show', compact('school'));
    }

    public function edit(School $school)
    {
        return view('Schools.edit', compact('school'));
    }

    public function update(Request $request, School $school)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $school->update($data);

        return redirect()->route('admin.schools.index')->with('success', 'Сургууль амжилттай шинэчлэгдлээ.');
    }

    public function destroy(School $school)
    {
        $school->delete();

        return redirect()->route('admin.schools.index')->with('success', 'Сургууль амжилттай устлаа.');
    }
}