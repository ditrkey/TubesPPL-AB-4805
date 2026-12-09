<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->get();
        if (view()->exists('warga.edukasi')) {
            return view('warga.edukasi', compact('articles'));
        }

        return view('admin.dashboard', ['stats' => [], 'reports' => collect(), 'sosAlerts' => collect(), 'zones' => collect(), 'parkingZones' => collect(), 'weather' => [], 'articles' => $articles]);
    }

    public function show(Article $article): View
    {
        return view('articles.show', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|in:edukasi,SOP krisis,Umum',
        ]);
        $article->update($validated);

        return back()->with('success', 'Materi edukasi berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return back()->with('success', 'Materi edukasi berhasil dihapus.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|in:edukasi,SOP krisis,Umum',
        ]);

        Article::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'category' => $validated['category'] ?? 'Umum',
        ]);

        return back()->with('success', 'Materi edukasi berhasil ditambahkan.');
    }
}
