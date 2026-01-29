<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ComentariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuariosId = DB::table('usuarios')->pluck('id');
        $postsId = DB::table('posts')->pluck('id');

        DB::table('comentarios')->insert([
            [
                'contenido' => 'Ejemplo',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_1',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_2',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_3',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_4',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_5',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_6',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_7',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_8',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_9',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_10',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_11',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_12',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_13',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'contenido' => 'Ejemplo_14',
                'post_id' => $postsId->random(),
                'usuario_id' => $usuariosId->random(),
                'created_at' => now(),
                'updated_at' => now()
            ]
            ]);
    }
}
