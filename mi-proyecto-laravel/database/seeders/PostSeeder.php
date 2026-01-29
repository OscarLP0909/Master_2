<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuariosIds = DB::table('usuarios')->pluck('id');

        DB::table('posts')->insert([
            [
                'titulo'=> 'Ejemplo',
                'contenido' => 'Ejemplo_Contenido',
                'usuario_id' => $usuariosIds->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo'=> 'Ejemplo_1',
                'contenido' => 'Ejemplo_Contenido_1',
                'usuario_id' => $usuariosIds->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo'=> 'Ejemplo_2',
                'contenido' => 'Ejemplo_Contenido_2',
                'usuario_id' => $usuariosIds->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo'=> 'Ejemplo_3',
                'contenido' => 'Ejemplo_Contenido_3',
                'usuario_id' => $usuariosIds->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo'=> 'Ejemplo_4',
                'contenido' => 'Ejemplo_Contenido_4',
                'usuario_id' => $usuariosIds->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo'=> 'Ejemplo_5',
                'contenido' => 'Ejemplo_Contenido_5',
                'usuario_id' => $usuariosIds->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo'=> 'Ejemplo_6',
                'contenido' => 'Ejemplo_Contenido_6',
                'usuario_id' => $usuariosIds->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo'=> 'Ejemplo_7',
                'contenido' => 'Ejemplo_Contenido_7',
                'usuario_id' => $usuariosIds->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo'=> 'Ejemplo_8',
                'contenido' => 'Ejemplo_Contenido_8',
                'usuario_id' => $usuariosIds->random(),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'titulo'=> 'Ejemplo_9',
                'contenido' => 'Ejemplo_Contenido_9',
                'usuario_id' => $usuariosIds->random(),
                'created_at' => now(),
                'updated_at' => now()
            ]
            ]);
    }
}
