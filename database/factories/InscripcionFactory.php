<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inscripcion>
 */
class InscripcionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'curso_id' => CursoFactory::inRandomOrder()->first()->id,  
            'persona_id' => PersonaFactory::inRandomOrder()->first()->id,  
            'fecha' => $this->faker->dateTimeBetween('-1 years', 'now'),  
            'monto' => $this->faker->randomFloat(2, 50, 1000),
        ];
    }
}
