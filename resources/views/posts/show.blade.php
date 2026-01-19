<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
    @livewireStyles
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .post { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .post-title { font-size: 32px; font-weight: bold; margin-bottom: 10px; }
        .post-meta { color: #666; font-size: 14px; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        .post-content { font-size: 16px; line-height: 1.6; color: #333; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #007bff; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('posts.index') }}" class="back-link">← Volver a publicaciones</a>

        <div class="post">
            <div class="post-title">{{ $post->title }}</div>
            <div class="post-meta">Por {{ $post->user->name }} • {{ $post->created_at->format('d/m/Y H:i') }}</div>
            <div class="post-content">{{ $post->content }}</div>
        </div>

        @livewire('comment-manager', ['post' => $post])
    </div>

    @livewireScripts
</body>
</html>
