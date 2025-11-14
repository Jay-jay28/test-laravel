<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shoe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ShoeController extends Controller
{
    public function index()
    {
        $shoes = Shoe::orderBy('name')->paginate(12);
        return view('admin.shoes.index', compact('shoes'));
    }

    public function create()
    {
        return view('admin.shoes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100|unique:shoes,sku',
            'brand' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('shoes', 'public');
            $data['image'] = Storage::url($path);
        }

        Shoe::create($data);

        return redirect()->route('admin.shoes.index')->with('success', 'Produk sepatu berhasil ditambahkan.');
    }

    public function edit(Shoe $shoe)
    {
        return view('admin.shoes.edit', compact('shoe'));
    }

    public function update(Request $request, Shoe $shoe)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100|unique:shoes,sku,' . $shoe->id,
            'brand' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('shoes', 'public');
            $data['image'] = Storage::url($path);
        }

        $shoe->update($data);

        return redirect()->route('admin.shoes.index')->with('success', 'Produk sepatu berhasil diperbarui.');
    }

    public function destroy(Shoe $shoe)
    {
        $shoe->delete();
        return redirect()->route('admin.shoes.index')->with('success', 'Produk sepatu berhasil dihapus.');
    }
}
