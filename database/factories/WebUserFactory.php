<?php

namespace Database\Factories;

use App\Models\WebUser;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class WebUserFactory extends Factory
{
    protected $model = WebUser::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'password' => bcrypt('password'), // or Hash::make()
            'status' => true,
        ];
    }
}
