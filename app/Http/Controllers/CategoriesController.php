<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Categories;

class CategoriesController extends Controller
{


    public function show($id)
{
$categories = Categories::find($id);
return view('category.detail', ['categories' =>
$categories]);
}

    //
    public function create()
    {
        return view('category.tambah');
    }
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    DB::table('categories')->insert([
        'name' => $request->input('name'),
    ]);

    return redirect('categories')->with('added', 'Data berhasil ditambahkan');
}
     
    public function index()
{
$categories = DB::table('categories')->get();
return view('category.tampil', ['categories' =>
$categories]);
}

public function edit($id)
{
$category = DB::table('categories')->where('id',
$id)->first();
return view('category.edit', ['category' => $category]);
}
public function update(Request $request, $id)
{
$request->validate([
'name' => 'required|max:255',
]);
DB::table('categories')
->where('id', $id)
->update(
[
'name' => $request->input('name'),
]
);
return redirect('/categories')->with('updated', 'Data berhasil Diedit');
}

public function destroy($id)
{
DB::table('categories')->where('id', $id)->delete();
return redirect('/categories')->with('deleted', 'Data berhasil Dihapus');
}
}