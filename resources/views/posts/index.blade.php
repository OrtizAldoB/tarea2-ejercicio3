<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicaciones</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; display: inline-block; }
        .btn:hover { background: #0056b3; }
        .post { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .post-title { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
        .post-meta { color: #666; font-size: 14px; margin-bottom: 10px; }
        .post-content { color: #333; margin-bottom: 15px; line-height: 1.6; }
        .post-actions { margin-top: 10px; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #5a6268; }
        .alert { padding: 12px 20px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .pagination { text-align: center; margin-top: 20px; }
        .pagination a, .pagination span { padding: 8px 12px; margin: 0 2px; background: white; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #007bff; }
        .pagination .active { background: #007bff; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sistema de Comentarios</h1>
            <div>
                @if(auth()->check())
                    <span style="margin-right: 10px; color: #666;">{{ auth()->user()->name }}</span>
                    <a href="{{ route('posts.create') }}" class="btn">Crear Publicación</a>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn" style="background: #dc3545; margin-left: 10px;">Cerrar Sesión</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn" style="background: #6c757d; margin-right: 10px;">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="btn" style="background: #28a745;">Registrarse</a>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @forelse($posts as $post)
            <div class="post">
                <div class="post-title">{{ $post->title }}</div>
                <div class="post-meta">Por {{ $post->user->name }} • {{ $post->created_at->format('d/m/Y H:i') }}</div>
                <div class="post-content">{{ $post->content }}</div>
                <div class="post-actions">
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary">Ver Comentarios ({{ $post->comments->count() }})</a>
                </div>
            </div>
        @empty
            <div class="post">
                <p>No hay publicaciones aún. 
                @if(auth()->check())
                    <a href="{{ route('posts.create') }}">Crea una!</a>
                @else
                    Inicia sesión para crear una.
                @endif
                </p>
            </div>
        @endforelse

        {{ $posts->links() }}
    </div>
</body>
</html>
