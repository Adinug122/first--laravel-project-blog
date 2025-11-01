<?php

namespace App\Http\Controllers;

use App\Models\Article; // Menggunakan Model Article
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Menggunakan Model Article untuk mengambil data
        $posts = Article::latest()->get();
        // PERBAIKAN: Menggunakan 'index' karena file ada di resources/views/index.blade.php
        return view('index', compact('posts')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // PERBAIKAN: Menggunakan 'create' karena file ada di resources/views/create.blade.php
        return view('create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);
        
        // Menggunakan Article::create()
        Article::create($request->all()); 
        
        return redirect()->route('posts.index')
                         ->with('success', 'Data berhasil ditambahkan!'); 
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $post) // Menggunakan Article untuk resolusi rute
    {
        // PERBAIKAN: Menggunakan 'edit' karena file ada di resources/views/edit.blade.php
        return view('edit', compact('post')); 
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $post) // Menggunakan Article
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required', 
        ]);
        
        $post->update($request->all());
        
        return redirect()->route('posts.index') 
                         ->with('success', 'Data berhasil diubah!'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Biarkan kosong
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $post) // Menggunakan Article
    {
        $post->delete();
        
        return redirect()->route('posts.index')
                         ->with('success', 'Postingan berhasil dihapus!');
    }
}
