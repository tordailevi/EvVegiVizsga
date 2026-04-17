<?php

namespace Database\Seeders;

use App\Models\Tema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use function Symfony\Component\Clock\now;

class TemaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tema::create(['temanev'=>'színek', 'created_at'=>now(), 'updated_at'=>now()]);
        Tema::create(['temanev'=>'állatok', 'created_at'=>now(), 'updated_at'=>now()]);
        Tema::create(['temanev'=>'számok', 'created_at'=>now(), 'updated_at'=>now()]);
    }
}
