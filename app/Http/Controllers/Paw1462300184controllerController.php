<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;    // Model Kategori (Parent)
use App\Models\Destination; // Model Destinasi (Child)

class Paw1462300184controllerController extends Controller
{
    // --- METHOD UNTUK TAMPILAN (VIEW) ---

    // 1. Halaman Utama Admin (Menampilkan Tabel Data)
    // Route: GET /admin
    public function adminIndex()
    {
        // Mengambil data destinasi + kategori (eager loading) dengan pagination
        $data = Destination::with('category')->latest()->paginate(5);
        
        // Mengembalikan view 'index.blade.php'
        return view('index', compact('data'));
    }

    // 2. Halaman Form Tambah Data
    // Route: GET /admin/add
    public function adminAdd()
    {
        // Mengambil data kategori untuk dropdown
        $categories = Category::all();
        
        // Mengembalikan view 'add.blade.php'
        return view('add', compact('categories'));
    }

    // 3. Halaman Form Edit Data
    // Route: GET /admin/edit/{id}
    public function adminEdit($id)
    {
        // Cari data berdasarkan ID, jika tidak ada tampilkan error 404
        $data = Destination::findOrFail($id);
        $categories = Category::all();

        // Mengembalikan view 'edit.blade.php'
        return view('edit', compact('data', 'categories'));
    }

    // 4. Halaman Dashboard / Home
    // Route: GET /home
    public function adminHome()
    {
        return view('index'); // Atau view('home') jika Anda punya file terpisah
    }

    // 5. Halaman Public Destination (Card View)
    // Route: GET /destination
    public function adminDestination()
    {
        // Mengambil semua data untuk ditampilkan di halaman depan
        $destinations = Destination::with('category')->get();
        return view('destination', compact('destinations'));
    }

    // 6. Halaman About
    // Route: GET /about
    public function adminAbout()
    {
        return view('about'); // Pastikan Anda membuat file about.blade.php
    }


    // --- METHOD UNTUK EKSEKUSI DATA (ACTION) ---

    // 7. Proses Simpan Data Baru
    // Route: POST /add
    public function AddAdmin(Request $request)
    {
        // Validasi Input
        $request->validate([
            'category_id' => 'required',
            'name'        => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload Gambar
        $imagePath = $request->file('image')->store('destinations', 'public');

        // Simpan ke Database
        Destination::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $imagePath,
        ]);

        return redirect('/admin')->with('success', 'Data Berhasil Ditambahkan');
    }

    // 8. Proses Update Data
    // Route: POST /edit
    public function EditAdmin(Request $request)
    {
        // Validasi Input (Image nullable karena user mungkin tidak ganti foto)
        $request->validate([
            'id'          => 'required',
            'category_id' => 'required',
            'name'        => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $destination = Destination::findOrFail($request->id);

        // Cek apakah user mengupload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage jika ada
            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }
            // Upload gambar baru
            $imagePath = $request->file('image')->store('destinations', 'public');
            $destination->image = $imagePath;
        }

        // Update data lainnya
        $destination->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            // image sudah dihandle di logic if diatas
        ]);

        return redirect('/admin')->with('success', 'Data Berhasil Diupdate');
    }

    // 9. Proses Hapus Data
    // Route: GET /delete/{id}
    public function DeleteAdmin($id)
    {
        $destination = Destination::findOrFail($id);

        // Hapus file gambar dari storage
        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        // Hapus data dari database
        $destination->delete();

        return redirect('/admin')->with('success', 'Data Berhasil Dihapus');
    }
}