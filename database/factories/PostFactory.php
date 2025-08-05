<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\models\Employee;
use Faker\Generator as Faker;

$factory->define(employee::class, function (Faker $faker) {
    return [
            'name'=>$this->faker->name,
            'dob' => $this->faker->date($format = 'Y-m-d', $max = 'now'),
            'email'=>$this->faker->unique()->safeEmail()
    ];
});
