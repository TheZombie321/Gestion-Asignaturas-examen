<?php

namespace Database\Seeders;

use App\Models\Asignatura;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AsignaturaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $asignaturas=[
            ['nombre'=>'Arquitectura de software','nivel'=>'4'],
            ['nombre'=>'Backend','nivel'=>'5'],
            ['nombre'=>'Fundamentos de programacion','nivel'=>'1']
        ];
        Asignatura::insert($asignaturas);

    }
}
