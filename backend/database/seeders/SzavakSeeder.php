<?php

namespace Database\Seeders;

use App\Models\Szavak;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use function Symfony\Component\Clock\now;

class SzavakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Szavak::create(['angol' => 'Black', 'magyar' => 'Fekete', 'temaId' => 1, 'created_at' => now(), 'updated_at' => now()]);
        Szavak::create(['angol' => 'Red', 'magyar' => 'Piros', 'temaId' => 1, 'created_at' => now(), 'updated_at' => now()]);

        Szavak::create(['angol' => 'Cat', 'magyar' => 'Macska', 'temaId' => 2, 'created_at' => now(), 'updated_at' => now()]);
        Szavak::create(['angol' => 'Dog', 'magyar' => 'Kutya', 'temaId' => 2, 'created_at' => now(), 'updated_at' => now()]);

        Szavak::create(['angol' => 'One', 'magyar' => 'Egy', 'temaId' => 3, 'created_at' => now(), 'updated_at' => now()]);
        Szavak::create(['angol' => 'Two', 'magyar' => 'Kettő', 'temaId' => 3, 'created_at' => now(), 'updated_at' => now()]);
        Szavak::create(['angol' => 'Three', 'magyar' => 'Három', 'temaId' => 3, 'created_at' => now(), 'updated_at' => now()]);
        Szavak::create(['angol' => 'Four', 'magyar' => 'Négy', 'temaId' => 3, 'created_at' => now(), 'updated_at' => now()]);
        Szavak::create(['angol' => 'Five', 'magyar' => 'Öt', 'temaId' => 3, 'created_at' => now(), 'updated_at' => now()]);
    }
}
