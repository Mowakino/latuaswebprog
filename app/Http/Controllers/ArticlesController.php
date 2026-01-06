<?php

namespace App\Http\Controllers;

use App\Models\articles;
use App\Models\categories;
use App\Http\Requests\StorearticlesRequest;
use App\Http\Requests\UpdatearticlesRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticlesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = articles::with(['category', 'user'])->latest()->get();
        return view('home', compact('articles'));
    }

    public function show($id)
    {
        $article = articles::findOrFail($id);
        return view('articles.show', compact('article'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(StorearticlesRequest $request)
    // {
    //     //
    // }
    public function store(Request $request)
    {
        $validated = $request->validate([
                    'title' => 'required|max:255',
                    'category_id' => 'required',
                    'description' => 'required',
                    'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
                ]);

                // Proses Upload Gambar
                if ($request->hasFile('image')) {
                    $imageName = time().'.'.$request->image->extension();
                    $request->image->move(public_path('images'), $imageName);
                    $validated['image'] = $imageName;
                }

                // Ambil User ID yang sedang login
                $validated['user_id'] = Auth::id();

                articles::create($validated);

                return redirect()->route('home')->with('success', 'Berita berhasil diterbitkan!');
    }
    /**
     * Display the specified resource.
     */
    // public function show(articles $articles)
    // {
    //     //

    // }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(articles $articles)
    // {
    //     //
    // }
    public function edit($id)
    {
        $article = articles::findOrFail($id);

        // Cek hak akses
        if (Auth::user()->role !== 'admin' && Auth::id() !== $article->user_id) {
            return abort(403);
        }

        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = articles::findOrFail($id);

        // Cek hak akses lagi (keamanan ganda)
        if (Auth::user()->role !== 'admin' && Auth::id() !== $article->user_id) {
            return abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required',
            'description' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if(file_exists(public_path('images/' . $article->image))){
                unlink(public_path('images/' . $article->image));
            }
            // Upload gambar baru
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $validated['image'] = $imageName;
        }

        $article->update($validated);

        return redirect('/article/'.$id)->with('success', 'Berita berhasil diperbarui!');
    }
    /**
     * Update the specified resource in storage.
     */

    public function category($id)
    {
        $category = categories::findOrFail($id);
        $articles = articles::where('category_id', $id)->latest()->get();

        return view('home', [
            'articles' => $articles,
            'title' => 'Kategori: ' . $category->name
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $article = articles::findOrFail($id);

        // LOGIKA KEAMANAN: Cek apakah dia Admin ATAU Pemilik artikel
        if (Auth::user()->role === 'admin' || Auth::id() === $article->user_id) {

            // Hapus file gambar di folder public jika ada
            if(file_exists(public_path('images/' . $article->image))){
                unlink(public_path('images/' . $article->image));
            }

            $article->delete();
            return redirect('/')->with('success', 'Berita berhasil dihapus!');
        }

        return abort(403, 'Anda tidak punya akses menghapus berita ini.');
    }
}
