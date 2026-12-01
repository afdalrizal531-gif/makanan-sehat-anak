<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vegetable;
use Illuminate\Support\Facades\File;

class VegetableController extends Controller
{
    // HALAMAN TAMBAH SAYURAN
    public function create()
    {
        return view('admin.sayuran.create');
    }

    // SIMPAN SAYURAN BARU
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'emoji' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'summary' => 'required|string',
            'benefit1' => 'required|string',
            'benefit2' => 'required|string',
            'benefit3' => 'required|string',
            'serving' => 'required|string',
        ]);

        $data = $request->only([
            'name', 'emoji', 'summary',
            'benefit1', 'benefit2', 'benefit3', 'serving',
        ]);

        if ($request->hasFile('image')) {
            $folder = public_path('images/sayuran');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->extension();

            $file->move($folder, $filename);

            $data['image'] = 'images/sayuran/' . $filename;
        }

        // Simpan ke database
        Vegetable::create($data);

        // Kembali ke dashboard dengan data terbaru
        return redirect('/admin/dashboard')
            ->with('success', 'Data sayuran berhasil ditambahkan!');
    }

    // HALAMAN EDIT SAYURAN
    public function edit($id)
    {
        $vegetable = Vegetable::findOrFail($id);

        return view('admin.sayuran.edit', compact('vegetable'));
    }

    // UPDATE SAYURAN
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'emoji' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'summary' => 'required|string',
            'benefit1' => 'required|string',
            'benefit2' => 'required|string',
            'benefit3' => 'required|string',
            'serving' => 'required|string',
        ]);

        $vegetable = Vegetable::findOrFail($id);

        $data = $request->only([
            'name', 'emoji', 'summary',
            'benefit1', 'benefit2', 'benefit3', 'serving',
        ]);

        if ($request->hasFile('image')) {
            // Hapus foto lama
            if ($vegetable->image) {
                $oldImage = public_path($vegetable->image);

                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }

            // Simpan foto baru
            $folder = public_path('images/sayuran');

            if (!File::exists($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->extension();

            $file->move($folder, $filename);

            $data['image'] = 'images/sayuran/' . $filename;
        }

        $vegetable->update($data);

        return redirect('/admin/dashboard')
            ->with('success', 'Data sayuran berhasil diperbarui!');
    }

    // HAPUS SAYURAN
    public function destroy($id)
    {
        $vegetable = Vegetable::findOrFail($id);

        // Hapus file foto
        if ($vegetable->image) {
            $imagePath = public_path($vegetable->image);

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        // Hapus data dari database
        $vegetable->delete();

        return redirect('/admin/dashboard')
            ->with('success', 'Data sayuran berhasil dihapus!');
    }

    // DETAIL SAYURAN
    public function show($id)
    {
        $vegetable = Vegetable::findOrFail($id);

        return view('sayuran.detail', compact('vegetable'));
    }
}
