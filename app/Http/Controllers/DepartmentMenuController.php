<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\DepartmentMenu;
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
            ->with(['childrenRecursive' => function ($q) {
                $q->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('DepartmentPage.show', compact('department', 'menus'));
    }

    public function showContent(Department $department, DepartmentMenu $menu)
    {
        abort_unless($menu->department_id === $department->id, 404);

        $menus = $department->menus()
            ->with(['children' => function ($q) {
                $q->where('is_active', true)->orderBy('sort_order');
            }])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('DepartmentPage.content', compact('department', 'menu', 'menus'));
    }

    public function index()
    {
        $this->authorize('viewAny', DepartmentMenu::class);

        $user = auth()->user();

        if ($user->role?->name === 'teacher') {
            $schools = School::with([
                'departments' => function ($q) use ($user) {
                    $q->where('id', $user->department_id)
                        ->with([
                            'departmentMenus' => function ($menuQuery) {
                                $menuQuery->orderBy('parent_id')->orderBy('sort_order');
                            }
                        ]);
                }
            ])->orderBy('name')->get();
        } else {
            $schools = School::with([
                'departments' => function ($q) {
                    $q->with([
                        'departmentMenus' => function ($menuQuery) {
                            $menuQuery->orderBy('parent_id')->orderBy('sort_order');
                        }
                    ])->orderBy('name');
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

            $parentMenus = DepartmentMenu::where('department_id', $user->department_id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            $parents = collect($this->flattenMenus($parentMenus));
        } elseif ($selectedDepartmentId) {
            $department = Department::find($selectedDepartmentId);

            if ($department) {
                $departments = Department::where('school_id', $department->school_id)
                    ->orderBy('name')
                    ->get();

                $parentMenus = DepartmentMenu::where('department_id', $selectedDepartmentId)
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get();

                $parents = collect($this->flattenMenus($parentMenus));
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
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json(
            $this->flattenMenus($menus)
        );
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

        $descendantIds = $this->getDescendantIds($departmentMenu);

        $parentMenusQuery = DepartmentMenu::query()
            ->where('id', '!=', $departmentMenu->id)
            ->whereNotIn('id', $descendantIds)
            ->where('is_active', true);

        if ($user->role?->name === 'teacher') {
            $parentMenusQuery->where('department_id', $user->department_id);
        } else {
            $parentMenusQuery->where('department_id', $departmentMenu->department_id);
        }

        $parentMenus = $parentMenusQuery
            ->orderBy('sort_order')
            ->get();

        $parents = collect($this->flattenMenus($parentMenus));

        return view('department_menus.edit', compact(
            'departmentMenu',
            'schools',
            'departments',
            'parents'
        ));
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

            if ((int) $parent->id === (int) $departmentMenu->id) {
                return back()->withErrors([
                    'parent_id' => 'Цэс өөрөө өөрийнхөө parent байж болохгүй.',
                ])->withInput();
            }

            if ((int) $parent->department_id !== (int) $data['department_id']) {
                return back()->withErrors([
                    'parent_id' => 'Parent menu нь ижил department-д байх ёстой.',
                ])->withInput();
            }

            $descendantIds = $this->getDescendantIds($departmentMenu);

            if (in_array((int) $parent->id, $descendantIds, true)) {
                return back()->withErrors([
                    'parent_id' => 'Өөрийн дэд цэсийг parent болгож сонгох боломжгүй.',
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

    private function getNextSortOrder(int $departmentId, ?int $parentId = null): int
    {
        $maxSort = DepartmentMenu::where('department_id', $departmentId)
            ->where('parent_id', $parentId)
            ->max('sort_order');

        return ($maxSort ?? 0) + 1;
    }

    private function flattenMenus($menus, $parentId = null, $level = 0, $excludeId = null): array
    {
        $result = [];

        foreach ($menus->where('parent_id', $parentId)->sortBy('sort_order') as $menu) {
            if ($excludeId && (int) $menu->id === (int) $excludeId) {
                continue;
            }

            $result[] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'level' => $level,
                'department_id' => $menu->department_id,
            ];

            $result = array_merge(
                $result,
                $this->flattenMenus($menus, $menu->id, $level + 1, $excludeId)
            );
        }

        return $result;
    }

    private function getDescendantIds(DepartmentMenu $menu): array
    {
        $menu->loadMissing('children');

        $ids = [];

        foreach ($menu->children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $this->getDescendantIds($child));
        }

        return $ids;
    }
}