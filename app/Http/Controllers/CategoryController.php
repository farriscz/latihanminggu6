<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $kategori = CategoryProduct::paginate(5);

        return view('pages.category.show', [
            'kategori' => $kategori,
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data_kategori = CategoryProduct::findOrFail($id);

        return view('pages.category.editCategory', [
            'updated_kategori' => $data_kategori,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_name' => 'required|min:3|max:50',
            'description' => 'required',
        ], [
            'category_name.required' => 'Nama kategori wajib diisi.',
            'category_name.min' => 'Nama kategori minimal 3 karakter.',
            'category_name.max' => 'Nama kategori maksimal 50 karakter.',
            'description.required' => 'Deskripsi kategori wajib diisi.',
        ]);

        CategoryProduct::findOrFail($id)->update([
            'category_name' => $request->category_name,
            'description' => $request->description,
        ]);

        return redirect('/category')->with('message', 'Data Kategori Berhasil Diupdate');
    }

    public function destroy(string $id)
    {
        CategoryProduct::findOrFail($id)->delete();

        return redirect('/category')->with('message', 'Data Kategori Berhasil Dihapus');
    }
}