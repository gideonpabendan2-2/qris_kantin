<?php
namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        return response()->json(Menu::where('tersedia', true)->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string',
            'harga' => 'required|integer',
            'foto'  => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama', 'harga', 'kategori', 'tersedia']);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('menus', 'public');
            $data['foto'] = Storage::url($path);
        }

        return response()->json(Menu::create($data), 201);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->only(['nama', 'harga', 'kategori', 'tersedia']);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('menus', 'public');
            $data['foto'] = Storage::url($path);
        }

        $menu->update($data);
        return response()->json($menu);
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return response()->json(['message' => 'Menu dihapus']);
    }
}