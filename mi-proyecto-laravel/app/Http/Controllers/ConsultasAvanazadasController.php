<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comentario;
use App\Models\Usuario;

class ConsultasAvanazadasController extends Controller
{
    public function withoutPost() {
        $usuarios = Usuario::doesntHave('posts')
        ->get();
        return $usuarios;
    }

    public function moreThan2Comments() {
        $posts = Post::has('comentarios', '>', 2)
        ->get();
        return $posts;
    }

    public function numberOfComments() {
        $posts = Post::withCount('comentarios')
        ->get();
        return $posts;
    }
}
