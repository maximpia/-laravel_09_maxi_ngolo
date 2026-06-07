<?php





namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use App\Models\Contact;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Pagina Home
     */
    public function index()
    {
        $recent_posts = Post::published()
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        $popular_posts = Post::published()
            ->orderBy('views', 'desc')
            ->limit(4)
            ->get();

        $categories = Post::published()
            ->distinct()
            ->pluck('category')
            ->toArray();

        return view('index', compact('recent_posts', 'popular_posts', 'categories'));
    }

    /**
     * Tutti gli articoli
     */
    public function posts()
    {
        $posts = Post::published()
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        $categories = Post::published()
            ->distinct()
            ->pluck('category')
            ->toArray();

        return view('posts.index', compact('posts', 'categories'));
    }

    /**
     * Articoli per categoria
     */
    public function postsByCategory($category)
    {
        $posts = Post::published()
            ->byCategory($category)
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        $categories = Post::published()
            ->distinct()
            ->pluck('category')
            ->toArray();

        return view('posts.index', compact('posts', 'category', 'categories'));
    }

    /**
     * Dettaglio articolo
     */
    public function postShow($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        
        // Incrementare le visualizzazioni
        $post->increment('views');

        $comments = $post->comments()->approved()->latest()->get();
        $related_posts = Post::published()
            ->byCategory($post->category)
            ->where('id', '!=', $post->id)
            ->limit(3)
            ->get();

        return view('posts.show', compact('post', 'comments', 'related_posts'));
    }

    /**
     * Pagina contatti
     */
    public function contact()
    {
        return view('contact.index');
    }

    /**
     * Salva messaggio di contatto
     */
    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:5000',
        ]);

        Contact::create($validated);

        return redirect()->route('contact')
            ->with('success', 'Messaggio inviato con successo! Vi contatteremo presto.');
    }

    /**
     * Ricerca articoli
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        $posts = Post::published()
            ->where('title', 'like', "%{$query}%")
            ->orWhere('excerpt', 'like', "%{$query}%")
            ->orWhere('content', 'like', "%{$query}%")
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('posts.index', compact('posts', 'query'));
    }

    /**
     * Salva commento
     */
    public function commentStore(Request $request, Post $post)
    {
        $validated = $request->validate([
            'author_name' => 'required|string|max:100',
            'author_email' => 'required|email|max:100',
            'content' => 'required|string|min:5|max:1000',
        ]);

        $validated['post_id'] = $post->id;
        Comment::create($validated);

        return redirect()->route('posts.show', $post->slug)
            ->with('success', 'Commento aggiunto! Sarà visibile dopo l\'approvazione.');
    }
}
