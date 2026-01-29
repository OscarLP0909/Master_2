<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('usuarios')->insert([
            [
            'nombre'=>'Ejemplo Ejemplo',
            'email'=>'ejemplo@ejemplo.com',
            'password'=>bcrypt('123456'),
            'created_at'=> now(),
            'updated_at' => now()
        ],
        [
            'nombre' => 'Jhon Doe',
            'email' => 'jhondoe@example.com',
            'password'=> bcrypt('456789'),
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'nombre' => 'Alice Doe',
            'email' => 'alicedoe@example.com',
            'password'=> bcrypt('1098667'),
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'nombre' => 'Jessica Doe',
            'email' => 'jessicadoe@example.com',
            'password'=> bcrypt('342342343'),
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'nombre' => 'Paca Doe',
            'email' => 'pacadoe@example.com',
            'password'=> bcrypt('76875865'),
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
    }
}
