<?php

namespace App\Policies;

use App\Models\Car;
use App\Models\User;

class CarPolicy
{
    public function reserve(User $user, Car $car): bool
    {
        if (!$user->position) {
            return false;
        }

        $allowedComfortIds = $user->position
            ->allowedCarComfortCategories()
            ->pluck('car_comfort_categories.id')
            ->toArray();

        return in_array($car->carComfortCategory->id, $allowedComfortIds);
    }
}
