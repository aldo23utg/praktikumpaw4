<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    // Halaman Admin: Menampilkan Tabel Lengkap
    public function index()
    {
        // Mengambil data destinasi beserta data kategorinya (eager loading)
        $data = Destination::with('category')->latest()->paginate(5);
        return view('admin.index', compact('data'));
    }

    // Halaman Admin: Form Tambah
    public function create()
    {
        $categories = Category::all(); // Mengambil kategori untuk dropdown
        return view('admin.add', compact('categories'));
    }

    // Proses Simpan Data (Termasuk Upload Foto)
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload Image
        $imagePath = $request->file('image')->store('destinations', 'public');

        Destination::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
        ]);

        return redirect('/admin')->with('success', 'Destinasi berhasil ditambahkan!');
    }

    // Halaman Admin: Form Edit
    public function edit($id)
    {
        $data = Destination::find($id);
        $categories = Category::all();
        return view('admin.edit', compact('data', 'categories'));
    }

    // Proses Update
    public function update(Request $request)
    {
        $destination = Destination::find($request->id);

        // Cek jika ada gambar baru diupload
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }
            $imagePath = $request->file('image')->store('destinations', 'public');
            $destination->image = $imagePath;
        }

        $destination->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            // Image dihandle logic atas
        ]);

        return redirect('/admin')->with('success', 'Data berhasil diupdate!');
    }

    // Proses Hapus
    public function destroy($id)
    {
        $destination = Destination::find($id);
        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }
        $destination->delete();
        return redirect('/admin');
    }

    // Halaman Destination (Public / Card View)
    public function showPublic()
    {
        $destinations = Destination::all();
        return view('destination', compact('destinations'));
    }
}