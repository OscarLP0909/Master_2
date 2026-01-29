<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comentario;
use App\Models\Usuario;

class Update_DeleteController extends Controller
{
    //1. Actualizar el título de un post específico
    public function updateTitle($postId) {
        // Primero buscar el post específico

        $post = Post::find($postId);

        if(!$post) {
            return 'Post no encontrado';
        }

        // Ahora actualizamos de la columna titulo y cambiamos el nombre

        $post->titulo = 'Titulo Nuevo';

        // Guardamos el cambio

        $post->save();

        // Usando el método update(), se usa en consultas directas, mientras que save() se usa con objetos individuales
        
        //Post::where('id', $postId)->update(['titulo' => 'Nuevo Titulo']);
    }

    // 2. Eliminar un comentario de un post
    public function deleteComment ($comentarioId) {
        // Usando el método Delete
        $comment = Comentario::find($comentarioId);
        if($comment) {
            $comment -> delete();
        }
    }

    // 3. Eliminar un usuario y todos sus posts y comentarios relacionados
    public function deleteUserOnCascade($userId) {
        //Buscamos el Usuario completo

        $user = Usuario::find($userId);
        
        // Si lo encontramos, buscamos en la tabla post y eliminamos comentario, posteriormente eliminamos el post y ya por ultimo eliminamos el usuario
        if($user) {
            $user -> posts()->each(function($post){
                $post -> comentarios()->delete();
                $post -> delete();
            });
            $user -> delete();
        }
    }
}
