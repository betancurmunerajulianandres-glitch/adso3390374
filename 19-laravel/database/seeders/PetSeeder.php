<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pet;

class PetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pet = new \App\Models\Pet;
        $pet->name = 'Pocho';
        $pet->kind = 'Dog';
        $pet->weight = 10.4;
        $pet->age = 1;
        $pet->breed = 'Corgi';
        $pet->location = 'Manizales';
        $pet->description = 'Lovely & charming pet, very hungry';
        $pet->save();
        
        $pet = new \App\Models\Pet;
        $pet->name = 'michi';
        $pet->kind = 'cat';
        $pet->weight = 4.5;
        $pet->age = 3;
        $pet->breed = 'Maine Coon';
        $pet->location = 'Bogota D.C.';
        $pet->description = 'Big & flurry pet, Chirstmas Danger';
        $pet->save();

        $pet = new \App\Models\Pet;
        $pet->name = 'Pepo';
        $pet->kind = 'Pig';
        $pet->weight = 25.5;
        $pet->age = 5;
        $pet->breed = 'Mini';
        $pet->location = 'Cali';
        $pet->description = 'Big & flurry pet, Chirstmas Danger';
        $pet->save();

        
    }
}
