<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // 1. Daftar Galeri Admin
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view('gallery.index', compact('galleries'));
    }

    // 2. Form Tambah
    public function create()
    {
        return view('gallery.create');
    }

    // 3. Simpan Data Baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $request->file('image')->store('gallery', 'public');

        Gallery::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('gallery.index');
    }

    // 4. Form Edit
    public function edit(Gallery $gallery)
    {
        return view('gallery.edit', compact('gallery'));
    }

    // 5. Update Data (Bagian yang tadi error)
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            // Hapus foto lama
            if ($gallery->image) {
                Storage::disk('public')->delete($gallery->image);
            }
            // Simpan foto baru
            $data['image'] = $request->file('image')->store('gallery', 'public');
        }

        $gallery->update($data);

        // Langsung redirect ke index tanpa ->with() untuk menghindari error flash() on null
        return redirect()->route('gallery.index');
    }

    // 6. Hapus Data
    public function destroy(Gallery $gallery)
    {
        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }
        $gallery->delete();

        return redirect()->route('gallery.index');
    }
}