<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Teszt;

class TesztSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Teszt::insert([
            [
                'kerdes'=>'Hány ember játszik egy focicsapatban a pályán?',
                'v1'=>'11',
                'v2'=>'12',
                'v3'=>'10',
                'v4'=>'16',
                'helyes'=>'v1',
                'kategoriaId'=>1,
            ],
            [
                'kerdes'=>'Hány ember játszik egy röpicsapatban a pályán?',
                'v1'=>'6',
                'v2'=>'7',
                'v3'=>'8',
                'v4'=>'5',
                'helyes'=>'v1',
                'kategoriaId'=>1,
            ],
            [
                'kerdes'=>'Álltalában hány rózsás a gáztűzhely?',
                'v1'=>'4',
                'v2'=>'3',
                'v3'=>'2',
                'v4'=>'6',
                'helyes'=>'v1',
                'kategoriaId'=>2,
            ],
            [
                'kerdes'=>'Hol tatják a kenyeret a konyhában?',
                'v1'=>'Polcon',
                'v2'=>'Hűtőben',
                'v3'=>'Spejzban',
                'v4'=>'Sütöben',
                'helyes'=>'v1',
                'kategoriaId'=>2,
            ],

        ]);
        

    }
}
