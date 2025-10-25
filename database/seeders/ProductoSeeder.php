<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Producto::create([
            'nombre' => 'Telefono Samsung',
            'descripcion' => 'Telefono de ultima generacion',
            'precio' => 999.99,
            ]);

        Producto::factory(20)->create();
    }
}
