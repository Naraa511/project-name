<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\DepartmentMenu;
use App\Models\Program;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentMenuController extends Controller
{
        public function publicShow(Department $department)
        {
            $department->load('programs');

            $menus = DepartmentMenu::where('department_id', $department->id)
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->with('childrenRecursive')
                ->orderBy('sort_order')
                ->get();

            $currentMenu = DepartmentMenu::where('department_id', $department->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->first();

            return view('DepartmentPage.show', compact('department', 'menus', 'currentMenu'));
        }
        public function publicShowMenu(Department $department, DepartmentMenu $menu)
        {
            if ((int) $menu->department_id !== (int) $department->id || !$menu->is_active) {
                abort(404);
            }

            $department->load('programs');

            $menus = DepartmentMenu::where('department_id', $department->id)
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->with('childrenRecursive')
                ->orderBy('sort_order')
                ->get();

            $menu->load([
                'childrenRecursive' => function ($q) {
                    $q->where('is_active', true)->orderBy('sort_order');
                }
            ]);

            return view('DepartmentPage.show', [
                'department' => $department,
                'menus' => $menus,
                'currentMenu' => $menu,
            ]);
        }
        public function index()
        {
            $this->authorize('viewAny', DepartmentMenu::class);

            $user = auth()->user();

            if ($user->role?->name === 'teacher') {
                $schools = \App\Models\School::with([
                    'departments' => function ($q) use ($user) {
                        $q->where('id', $user->department_id)
                        ->with(['departmentMenus' => function ($menuQuery) {
                            $menuQuery->orderBy('parent_id')->orderBy('sort_order');
                        }]);
                    }
                ])->orderBy('name')->get();
            } else {
                $schools = \App\Models\School::with([
                    'departments' => function ($q) {
                        $q->with(['departmentMenus' => function ($menuQuery) {
                            $menuQuery->orderBy('parent_id')->orderBy('sort_order');
                        }])->orderBy('name');
                    }
                ])->orderBy('name')->get();
            }

        return view('department_menus.index', compact('schools'));
    }
        public function create(Request $request)
        {
            $this->authorize('create', DepartmentMenu::class);

            $user = auth()->user();

            $selectedDepartmentId = $request->get('department_id');
            $selectedParentId = $request->get('parent_id');

            $schools = $user->role?->name === 'admin'
                ? School::orderBy('name')->get()
                : collect();

            $departments = $user->role?->name === 'admin'
                ? collect()
                : Department::where('id', $user->department_id)->orderBy('name')->get();

            $parents = collect();

            if ($user->role?->name === 'teacher') {
                $selectedDepartmentId = $user->department_id;

                $parents = DepartmentMenu::where('department_id', $user->department_id)
                    ->whereNull('parent_id')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();
            } elseif ($selectedDepartmentId) {
                $department = Department::find($selectedDepartmentId);

                if ($department) {
                    $departments = Department::where('school_id', $department->school_id)
                        ->orderBy('name')
                        ->get();

                    $parents = DepartmentMenu::where('department_id', $selectedDepartmentId)
                        ->whereNull('parent_id')
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->get();
                }
            }

            return view('department_menus.create', compact(
                'schools',
                'departments',
                'parents',
                'selectedDepartmentId',
                'selectedParentId'
            ));
        }

        public function parentMenusByDepartment(Department $department)
        {
            $user = auth()->user();

            if ($user->role?->name === 'teacher' && (int) $user->department_id !== (int) $department->id) {
                abort(403);
            }

            $menus = DepartmentMenu::where('department_id', $department->id)
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->with('childrenRecursive')
                ->orderBy('sort_order')
                ->get();

            return response()->json($menus);
        }
        private function getNextSortOrder(int $departmentId, ?int $parentId = null): int
        {
            $maxSort = DepartmentMenu::where('department_id', $departmentId)
                ->where('parent_id', $parentId)
                ->max('sort_order');

            return ($maxSort ?? 0) + 1;
        }

        private function getMenuDepth(?DepartmentMenu $menu): int
        {
            $depth = 0;

            while ($menu) {
                $depth++;
                $menu = $menu->parent;
            }

            return $depth;
        }



        public function store(Request $request)
        {
            $this->authorize('create', DepartmentMenu::class);

            $user = auth()->user();

            $allowedDepartmentIds = $user->role?->name === 'admin'
                ? Department::pluck('id')->toArray()
                : [$user->department_id];

            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'url' => ['nullable', 'string', 'max:255'],
                'department_id' => ['required', Rule::in($allowedDepartmentIds)],
                'parent_id' => ['nullable', 'exists:department_menus,id'],
                'is_active' => ['nullable', 'boolean'],
                'content' => ['nullable', 'string'],
            ]);

            if ($user->role?->name === 'teacher') {
                $data['department_id'] = $user->department_id;
            }

            if (!empty($data['parent_id'])) {
                $parent = DepartmentMenu::findOrFail($data['parent_id']);

                if ((int) $parent->department_id !== (int) $data['department_id']) {
                    return back()->withErrors([
                        'parent_id' => 'Parent menu нь ижил department-д байх ёстой.',
                    ])->withInput();
                }

                $parentDepth = $this->getMenuDepth($parent);

                if ($parentDepth >= 3) {
                    return back()->withErrors([
                        'parent_id' => '3 түвшнээс илүү nested menu үүсгэх боломжгүй.',
                    ])->withInput();
                }
            }            

            $data['sort_order'] = $this->getNextSortOrder(
                $data['department_id'],
                $data['parent_id'] ?? null
            );

            $data['is_active'] = $request->boolean('is_active');

            DepartmentMenu::create($data);

            return redirect()->route('department-menus.index')
                ->with('success', 'Цэс амжилттай нэмэгдлээ.');
        }

    public function edit(DepartmentMenu $departmentMenu)
    {
        $this->authorize('update', $departmentMenu);

        $user = auth()->user();

        $schools = $user->role?->name === 'admin'
            ? School::orderBy('name')->get()
            : collect();

        $departments = $user->role?->name === 'admin'
            ? Department::where('school_id', $departmentMenu->department->school_id)->orderBy('name')->get()
            : Department::where('id', $user->department_id)->get();

        $parents = DepartmentMenu::where('id', '!=', $departmentMenu->id)
            ->whereNull('parent_id')
            ->when($user->role?->name === 'teacher', function ($q) use ($user) {
                $q->where('department_id', $user->department_id);
            })
            ->orderBy('name')
            ->get();

        return view('department_menus.edit', compact('departmentMenu', 'schools', 'departments', 'parents'));
    }


    
    public function update(Request $request, DepartmentMenu $departmentMenu)
    {
        $this->authorize('update', $departmentMenu);

        $user = auth()->user();

        $allowedDepartmentIds = $user->role?->name === 'admin'
            ? Department::pluck('id')->toArray()
            : [$user->department_id];

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:255'],
            'department_id' => ['required', Rule::in($allowedDepartmentIds)],
            'parent_id' => ['nullable', 'exists:department_menus,id'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'content' => ['nullable', 'string'],
        ]);

        if ($user->role?->name === 'teacher') {
            $data['department_id'] = $user->department_id;
        }

        if (!empty($data['parent_id'])) {
            $parent = DepartmentMenu::findOrFail($data['parent_id']);

            if ($parent->id === $departmentMenu->id) {
                return back()->withErrors([
                    'parent_id' => 'Цэс өөрөө өөрийнхөө parent байж болохгүй.',
                ])->withInput();
            }

            if ((int)$parent->department_id !== (int)$data['department_id']) {
                return back()->withErrors([
                    'parent_id' => 'Parent menu нь ижил department-д байх ёстой.',
                ])->withInput();
            }

            $parentDepth = $this->getMenuDepth($parent);

            if ($parentDepth >= 3) {
                return back()->withErrors([
                    'parent_id' => '3 түвшнээс илүү nested menu үүсгэх боломжгүй.',
                ])->withInput();
            }
        }

        $data['is_active'] = $request->boolean('is_active');

        $departmentMenu->update($data);

        return redirect()->route('department-menus.index')
            ->with('success', 'Цэс амжилттай шинэчлэгдлээ.');
    }
    public function destroy(DepartmentMenu $departmentMenu)
    {
        $this->authorize('delete', $departmentMenu);

        if ($departmentMenu->children()->exists()) {
            return redirect()->route('department-menus.index')
                ->with('error', 'Дэд цэсний мэдээлэлтэй тул устгах боломжгүй.');
        }

        $departmentMenu->delete();

        return redirect()->route('department-menus.index')
            ->with('success', 'Цэс устгагдлаа.');
    }
}