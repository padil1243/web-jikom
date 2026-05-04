<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\RestaurantMenu;

class RestaurantMenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $hotelId = $request->user()->hotel_id;

        return view('restaurant-menu.index', [
            'title' => 'restaurant-menu',
            'menu' => RestaurantMenu::where('hotel_id', $hotelId)->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        return view('restaurant-menu.create', [
            'title' => 'restaurant-menu',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $hotelId = $request->user()->hotel_id;

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
        ]);

        $fotoUrl = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $extension = $foto->getClientOriginalExtension();
            $fileName = Str::uuid() . '.' . $extension;
            $destination = public_path('storage/uploads/restaurant-menu');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $foto->move($destination, $fileName);
            $fotoUrl = 'storage/uploads/restaurant-menu/' . $fileName;
        }

        RestaurantMenu::create([
            'hotel_id' => $hotelId,
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'foto_url' => $fotoUrl,
        ]);

        return redirect()->route('admin.restaurant-menu.index')->with('success', 'Menu berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('admin.restaurant-menu.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        $hotelId = $request->user()->hotel_id;
        $menu = RestaurantMenu::where('hotel_id', $hotelId)->findOrFail($id);

        return view('restaurant-menu.edit', [
            'title' => 'restaurant-menu',
            'menu' => $menu,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $hotelId = $request->user()->hotel_id;
        $menu = RestaurantMenu::where('hotel_id', $hotelId)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
        ]);

        $fotoUrl = $menu->foto_url;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $extension = $foto->getClientOriginalExtension();
            $fileName = Str::uuid() . '.' . $extension;
            $destination = public_path('storage/uploads/restaurant-menu');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $foto->move($destination, $fileName);
            $newFotoUrl = 'storage/uploads/restaurant-menu/' . $fileName;

            if ($menu->foto_url && file_exists(public_path($menu->foto_url))) {
                @unlink(public_path($menu->foto_url));
            }

            $fotoUrl = $newFotoUrl;
        }

        $menu->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'foto_url' => $fotoUrl,
        ]);

        return redirect()->route('admin.restaurant-menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $hotelId = $request->user()->hotel_id;
        $menu = RestaurantMenu::where('hotel_id', $hotelId)->findOrFail($id);

        if ($menu->foto_url && file_exists(public_path($menu->foto_url))) {
            @unlink(public_path($menu->foto_url));
        }

        $menu->delete();

        return redirect()->route('admin.restaurant-menu.index')->with('success', 'Menu berhasil dihapus.');
    }
}
