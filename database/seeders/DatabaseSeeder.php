<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear 3 usuarios de prueba
        $users = User::factory(3)->create();

        // Crear usuario específico para pruebas
        $user = User::factory()->create([
            'name' => 'Usuario Prueba',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Agregar este usuario a la colección
        $users->push($user);

        // Crear posts para cada usuario
        foreach ($users as $user) {
            $posts = Post::factory(2)->create(['user_id' => $user->id]);

            // Crear comentarios para cada post
            foreach ($posts as $post) {
                Comment::factory(3)->create(['post_id' => $post->id]);
            }
        }
    }
}
