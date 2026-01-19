<div class="comments-section">
    <style>
        .comments-section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .comments-title { font-size: 20px; font-weight: bold; margin-bottom: 20px; }
        .comment-form { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit; min-height: 100px; resize: vertical; }
        .form-group textarea:focus { outline: none; border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.25); }
        .btn-submit { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-submit:hover { background: #218838; }
        .btn-delete { background: #dc3545; color: white; padding: 6px 12px; border: none; border-radius: 3px; cursor: pointer; font-size: 12px; }
        .btn-delete:hover { background: #c82333; }
        .error { color: #dc3545; font-size: 14px; margin-top: 5px; }
        .alert { padding: 12px; margin-bottom: 15px; border-radius: 5px; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .comments-list { margin-top: 20px; }
        .comment { background: #f8f9fa; padding: 15px; margin-bottom: 15px; border-radius: 5px; border-left: 3px solid #007bff; }
        .comment-author { font-weight: bold; color: #007bff; font-size: 14px; }
        .comment-date { color: #666; font-size: 12px; margin-bottom: 10px; }
        .comment-content { color: #333; line-height: 1.5; margin-bottom: 10px; }
        .comment-actions { text-align: right; }
        .no-comments { color: #666; font-style: italic; text-align: center; padding: 20px; }
        .auth-required { background: #fff3cd; border: 1px solid #ffc107; padding: 15px; border-radius: 5px; margin-bottom: 20px; color: #856404; }
    </style>

    <div class="comments-title">Comentarios</div>

    @if(Auth::check())
        <div class="comment-form">
            <form wire:submit="addComment">
                <div class="form-group">
                    <label for="content">Añade tu comentario</label>
                    <textarea 
                        id="content" 
                        wire:model="content" 
                        placeholder="Escribe tu comentario aquí..."></textarea>
                    @error('content')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn-submit">Comentar</button>
            </form>
        </div>
    @else
        <div class="auth-required">
            <strong>Debes estar autenticado</strong> para agregar comentarios. Por favor, inicia sesión.
        </div>
    @endif

    @if($errors->has('delete'))
        <div class="alert alert-danger">{{ $errors->first('delete') }}</div>
    @endif

    <div class="comments-list">
        @forelse($comments as $comment)
            <div class="comment">
                <div class="comment-author">{{ $comment->user->name }}</div>
                <div class="comment-date">{{ $comment->created_at->format('d/m/Y H:i') }}</div>
                <div class="comment-content">{{ $comment->content }}</div>
                <div class="comment-actions">
                    @if(Auth::check() && Auth::id() === $comment->user_id)
                        <button 
                            wire:click="deleteComment({{ $comment->id }})" 
                            class="btn-delete"
                            onclick="return confirm('¿Estás seguro de que deseas eliminar este comentario?')">
                            Eliminar
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="no-comments">No hay comentarios aún. ¡Sé el primero en comentar!</div>
        @endforelse
    </div>
</div>
