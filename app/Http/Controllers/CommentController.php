<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::latest()->paginate(20);
        return view('admin.comments.index', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        $comment->update(['is_approved' => true]);
        return back()->with('success', 'Commento approvato!');
    }

    public function reject(Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Commento eliminato!');
    }

    public function destroy(Comment $comment)
    {
        $post_slug = $comment->post->slug;
        $comment->delete();
        return redirect()->route('posts.show', $post_slug)
            ->with('success', 'Commento eliminato!');
    }
}
