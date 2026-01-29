<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    public function post() {
        return $this -> belongsTo(Post::class);
    }

    public function usuario() {
        return $this -> belongsTo(Usuario::class);
    }
}
