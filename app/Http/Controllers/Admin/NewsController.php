<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->get();
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'excerpt'      => 'nullable|string',
            'content'      => 'required|string',
            'image'        => 'nullable|image|max:2048',
            'author'       => 'nullable|string|max:100',
            'category'     => 'required|in:pengumuman,berita,promo,edukasi',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);
        $data['slug'] = Str::slug($data['title']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }
        if ($data['is_published'] ?? false) {
            $data['published_at'] = $data['published_at'] ?? now();
        }
        News::create($data);
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'excerpt'      => 'nullable|string',
            'content'      => 'required|string',
            'image'        => 'nullable|image|max:2048',
            'author'       => 'nullable|string|max:100',
            'category'     => 'required|in:pengumuman,berita,promo,edukasi',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);
        $data['slug'] = Str::slug($data['title']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
        }
        if (($data['is_published'] ?? false) && !$news->published_at) {
            $data['published_at'] = $data['published_at'] ?? now();
        }
        $news->update($data);
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
