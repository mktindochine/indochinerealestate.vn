<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Traits\SavesTranslations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    use SavesTranslations;

    public function index()
    {
        $all = Menu::with('translations')->orderBy('view', 'asc')->orderBy('id', 'asc')->get();
        $items = $this->buildMenuTree($all);
        return view('admin.menus.index', compact('items'));
    }

    private function buildMenuTree($menus, int $parentId = 0, int $depth = 0, array &$visited = []): \Illuminate\Support\Collection
    {
        $result = collect();
        foreach ($menus->where('parent', $parentId) as $item) {
            if (isset($visited[$item->id])) {
                continue;
            }
            $visited[$item->id] = true;
            $item->tree_depth = $depth;
            $result->push($item);

            $children = $this->buildMenuTree($menus, (int) $item->id, $depth + 1, $visited);
            foreach ($children as $child) {
                $result->push($child);
            }
        }

        if ($depth === 0) {
            foreach ($menus as $item) {
                if (!isset($visited[$item->id])) {
                    $visited[$item->id] = true;
                    $item->tree_depth = 0;
                    $result->push($item);
                }
            }
        }

        return $result;
    }

    public function create()
    {
        $parents = Menu::with('translations')->orderBy('view', 'asc')->get();
        $item = new Menu();
        return view('admin.menus.form', compact('item', 'parents'));
    }

    public function store(Request $request)
    {
        $menu = new Menu();
        $menu->user_id = Auth::id();
        $menu->parent = (int) $request->input('parent', 0);
        $menu->view = (int) $request->input('view', 0);
        $menu->new_tab = $request->boolean('new_tab') ? 1 : 0;

        $this->syncTranslations($menu, $request, ['name', 'slug'], null);
        $menu->save();

        return redirect()->route('admin.menus.index')->with('success', 'Tạo menu thành công!');
    }

    public function edit(Menu $menu)
    {
        $menu->load('translations');
        $parents = Menu::with('translations')->where('id', '!=', $menu->id)->orderBy('view', 'asc')->get();
        return view('admin.menus.form', ['item' => $menu, 'parents' => $parents]);
    }

    public function update(Request $request, Menu $menu)
    {
        $parent = (int) $request->input('parent', 0);
        if ($parent !== $menu->id) {
            $menu->parent = $parent;
        }
        $menu->view = (int) $request->input('view', 0);
        $menu->new_tab = $request->boolean('new_tab') ? 1 : 0;

        $this->syncTranslations($menu, $request, ['name', 'slug'], null);
        $menu->save();

        return redirect()->route('admin.menus.index')->with('success', 'Cập nhật menu thành công!');
    }

    public function updateOrder(Request $request, Menu $menu)
    {
        $menu->view = (int) $request->input('view', 0);
        $menu->save();

        return response()->json([
            'ok' => true,
            'view' => $menu->view,
        ]);
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('admin.menus.index')->with('success', 'Đã xóa menu!');
    }
}
