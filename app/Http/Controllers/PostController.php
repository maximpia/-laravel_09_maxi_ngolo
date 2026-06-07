<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Lista articoli
     */
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Form creazione
     */
    public function create()
    {
        $categories = [
            'Tecnologia',
            'Design',
            'Sviluppo',
            'Tutoriale',
            'Notizie',
            'Altro'
        ];

        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Salva articolo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:posts,title',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string|min:50',
            'category' => 'required|string|max:100',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_published' => 'boolean',
        ]);

        // Gestione immagine
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')
                ->store('posts', 'public');
        }

        // Auto-generazione slug
        $validated['slug'] = Str::slug($validated['title']);

        // Impostazione data pubblicazione
        if ($validated['is_published'] ?? false) {
            $validated['published_at'] = now();
        }

        Post::create($validated);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Articolo creato con successo!');
    }

    /**
     * Form modifica
     */
    public function edit(Post $post)
    {
        $categories = [
            'Tecnologia',
            'Design',
            'Sviluppo',
            'Tutoriale',
            'Notizie',
            'Altro'
        ];

        return view('admin.posts.edit', compact('post', 'categories'));
    }

    /**
     * Aggiorna articolo
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:posts,title,' . $post->id,
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string|min:50',
            'category' => 'required|string|max:100',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')
                ->store('posts', 'public');
        }

        $validated['slug'] = Str::slug($validated['title']);

        if ($validated['is_published'] && !$post->published_at) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Articolo aggiornato con successo!');
    }

    /**
     * Cancella articolo
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Articolo cancellato con successo!');
    }

    /**
     * Pubblica articolo
     */
    public function publish(Post $post)
    {
        $post->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Articolo pubblicato!');
    }

    /**
     * Unpubblica articolo
     */
    public function unpublish(Post $post)
    {
        $post->update([
            'is_published' => false,
            'published_at' => null,
        ]);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Articolo non pubblicato!');
    }
}
