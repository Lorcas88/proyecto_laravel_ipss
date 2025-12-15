<?php

namespace Database\Factories;

use App\Models\Proyecto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Proyecto>
 */
class ProyectoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Proyecto::class;

    public function definition(): array
    {
        return [
            'nombre' => $this->faker->sentence(3),
            'fecha_inicio' => $this->faker->date(),
            'estado' => $this->faker->numberBetween(0, 2),
            'responsable' => $this->faker->name(),
            'monto' => $this->faker->numberBetween(500000, 5000000),
            'created_by' => 1,
        ];
    }
}
