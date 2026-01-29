<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comentario;
use App\Models\Usuario;

class ConsultaController extends Controller
{
    public function postsDeUsuario($usuarioId) {
        $posts = Post::where('usuario_id', $usuarioId)->get();
        return $posts;
    }

    public function comentariosDePost($postId) {
        $comentarios = Comentario::where('post_id', $postId)->get();
        return $comentarios;
    }

    public function autorDeComentario($comentarioId) {
        $comentario = Comentario::find($comentarioId);
        return $comentario->usuario;
    }
}