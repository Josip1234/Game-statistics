<?php

namespace Database\Seeders;

use App\Models\RandomFolderNumber;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RandomFolderNumberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //seeder with factory without check
        try {
          $generator_size=500;
        RandomFolderNumber::factory($generator_size)->create();
        } catch (\Throwable $th) {
            //throw $th;
        }

    }
}
