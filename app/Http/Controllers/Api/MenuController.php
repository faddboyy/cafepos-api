<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LogActivity;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function all()
    {
        return response()->json([
            'status' => 'success',
            'data' => Menu::latest()->get()
        ]);
    }

    public function index()
    {
        $menus = Menu::latest()->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Menus retrieved successfully',
            'data' => $menus
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0'
        ]);

        $menu = Menu::create($validated);
        $log = LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => "Created menu: {$menu->name}"
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Menu created',
            'data' => [
                'menu' => $menu,
                'log' => $log
            ]
        ], 201);
    }

    public function show(Menu $menu)
    {
        return response()->json([
            'status' => 'success',
            'data' => $menu
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:100'
        ]);

        $query = Menu::query();

        if ($request->q) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $menus = $query
            ->orderBy('name')
            ->limit(10) // penting untuk live search
            ->get(['id', 'name', 'price']);

        return response()->json([
            'status' => 'success',
            'total' => $menus->count(),
            'data' => $menus
        ]);
    }


    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0'
        ]);

        $menu->update($validated);
        $log = LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => "Updated menu: {$menu->name}"
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Menu updated',
            'data' => [
                'menu' => $menu,
                'log' => $log
            ]
        ]);
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        $log = LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => "Deleted menu: {$menu->name}"
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Menu deleted',
            'data' => [
                'log' => $log
            ]
        ]);
    }
}
