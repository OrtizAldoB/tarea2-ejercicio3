<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\Comment;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CommentManager extends Component
{
    public Post $post;
    public $content = '';
    public $comments;

    public function mount(Post $post)
    {
        $this->post = $post;
        $this->loadComments();
    }

    public function loadComments()
    {
        $this->comments = $this->post->comments()->with('user')->latest()->get();
    }

    public function addComment()
    {
        $this->validate([
            'content' => 'required|string|min:1|max:1000',
        ]);

        if (!Auth::check()) {
            $this->addError('content', 'Debes estar autenticado para comentar.');
            return;
        }

        Comment::create([
            'post_id' => $this->post->id,
            'user_id' => Auth::id(),
            'content' => $this->content,
        ]);

        $this->content = '';
        $this->loadComments();
        $this->dispatch('commentAdded');
    }

    public function deleteComment(Comment $comment)
    {
        if (!Auth::check() || $comment->user_id !== Auth::id()) {
            $this->addError('delete', 'No tienes permiso para eliminar este comentario.');
            return;
        }

        $comment->delete();
        $this->loadComments();
        $this->dispatch('commentDeleted');
    }

    public function render()
    {
        return view('livewire.comment-manager', [
            'isAuthenticated' => Auth::check(),
            'currentUserId' => Auth::id(),
        ]);
    }
}
