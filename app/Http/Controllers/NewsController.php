<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Categories;
use Illuminate\Support\Facades\File;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $news = News::all();
        return view('news.tampil', ['news' => $news]);
        }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Categories::all();
        return view('news.tambah', ['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title'       => 'required|max:255',
            'content'     => 'required',
            'category_id' => 'required|integer',
            'thumbnail'   => 'required|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Simpan thumbnail
        $imageName = time() . '.' . $request->thumbnail->extension();
        $request->thumbnail->move(public_path('uploads'), $imageName);

        // Simpan data ke database
        $news = new News;
        $news->title       = $request->input('title');
        $news->content     = $request->input('content');
        $news->category_id = $request->input('category_id');
        $news->thumbnail   = $imageName;
        $news->save();

        return redirect('/news')->with('success', 'Data Berita berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $news = News::find($id);
        return view('news.detail', ['news' => $news]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
      $categories = Categories::all();
        $news = News::find($id);
        return view('news.edit', ['news' => $news, 'categories' => $categories]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
       $request->validate([
    'title'       => 'required|max:255',
    'content'     => 'required',
    'category_id' => 'required|integer',
    'thumbnail'   => 'mimes:jpg,jpeg,png|max:2048',
]);

$news = News::find($id);

$news->title       = $request->input('title');
$news->content     = $request->input('content');
$news->category_id = $request->input('category_id');

if ($request->hasFile('thumbnail')) {
    // Hapus file lama jika ada
    if ($news->thumbnail) {
        $path = public_path('uploads/') . $news->thumbnail;
        File::delete($path);
    }

    // Simpan file baru
    $imageName = time() . '.' . $request->thumbnail->extension();
    $request->thumbnail->move(public_path('uploads'), $imageName);
    $news->thumbnail = $imageName;
}

$news->save();

return redirect('/news')->with('success', 'Data Berita berhasil diupdate');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       $news = News::find($id);
            $path = "uploads/";
            File::delete($path . $news->thumbnail);
            $news->delete();
            return redirect('/news')->with('success', 'Data Berita berhasil Didelete');
    }

    public function __construct()
    {
        $this->middleware('auth')->except('detail');
    }

    public function detail($id)
    {
        $news = News::find($id);
        return view('detail', ['news' => $news]);
    }

}