<?php

namespace Database\Factories;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class AdminFactory extends Factory
{
    protected $model = Admin::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'admin_id' => $this->faker->unique()->bothify('ADM-####'),
            'email' => $this->faker->unique()->userName().'@gmail.com',
            'password' => Hash::make('password'),
            'phone' => '08'.$this->faker->numerify('##########'),
        ];
    }
}
