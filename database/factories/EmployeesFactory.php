<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\employees>
 */
class EmployeesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            "name"=>$this->faker->name,
            "salary"=>$this->faker->numberBetween(10000,20000),
            "department"=>$this->faker->jobTitle(),
            "department_id"=>$this->faker->numberBetween(1,10),
            "image"=>NULL
        ];
    }
}
