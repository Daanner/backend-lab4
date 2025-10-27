<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Producto::create([
            'nombre' => 'Televisor',
            'precio' => 499.99, 'categoria_id' => 1]);
      
        Producto::create([
            'nombre' => 'Aspiradora',
            'precio' => 89.99, 'categoria_id' => 3]); 

        Producto::create(['nombre' => 
            'Balón de fútbol', 
            'precio' => 29.99, 'categoria_id' => 2]);
    }
}
