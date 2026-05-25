<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Career;

class CareerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Career::Create(["name" => "Ingeneria en Software"]);
        Career::Create(["name" => "Diseño Gráfico"]);
        Career::Create(["name" => "Administración de Empresas"]);
    }
}
