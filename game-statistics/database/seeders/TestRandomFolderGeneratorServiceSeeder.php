<?php

namespace Database\Seeders;

use App\Services\RandomFolderGeneratorService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestRandomFolderGeneratorServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $service="";
        $service=new RandomFolderGeneratorService("","",[],[]);
        $service->createSeederLogic();
    }
}
