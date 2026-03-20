<?php

namespace App\Http\Controllers;

use App\Models\DepartmentMenu;
use Illuminate\Http\Request;

class DepartmentMenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>['required', 'string', 'max:255'],
            'department_id'=>['required', 'exists:departments,id'],
            'parent_id'=>['nullable', 'exists:department_menus,id'],
        ]);
        DepartmentMenu::create($data);  
        return redirect()->back()->with('success', 'Menu item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(DepartmentMenu $departmentMenu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DepartmentMenu $departmentMenu)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DepartmentMenu $departmentMenu)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DepartmentMenu $departmentMenu)
    {
        //
    }
}
