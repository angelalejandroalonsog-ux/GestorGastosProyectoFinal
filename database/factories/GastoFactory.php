<?php

namespace Database\Factories;

use App\Models\Gasto;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gasto>
 */
class GastoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'fecha' => fake()->date(),
            'descripcion' => fake()->sentence(),
            'forma_pago' => fake()->randomElement([
                'efectivo',
                'credito',
                'debito',
            ]),
            'monto' => fake()->randomFloat(2, 1, 10000),
            'imagen' => null,
        ];
    }
}
