<?php

namespace App\Services\CarService;

use App\Models\Car;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Support\Collection;

class OrmCarService implements ICarService
{
    public function getAvailableCars(User $employee, string $startTime, string $endTime, string $modelId = null, string $comfortId = null): Collection
    {
        if (!$employee->position) {
            return collect();
        }

        $allowedComfortIds = $employee->position
            ->allowedCarComfortCategories()
            ->pluck('car_comfort_categories.id')
            ->toArray();

        if (empty($allowedComfortIds)) {
            return collect();
        }

        $busiedCarIds = Trip::query()
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where('start_time', '<', $endTime)
                    ->where('end_time', '>', $startTime);
            })
            ->pluck('car_id');

        $availableCarsQuery = Car::query()
            ->whereNotIn('id', $busiedCarIds)

            ->whereIn('car_comfort_category_id', $allowedComfortIds)

            ->when(isset($modelId) && $modelId, function ($query) use ($modelId) {
                $query->where('car_model_id', $modelId);
            })
            ->when(isset($comfortId) && $comfortId, function ($query) use ($comfortId) {
                $query->where('car_comfort_category_id', $comfortId);
            })

            ->with(['driver', 'carModel', 'carComfortCategory']);

        return $availableCarsQuery->get();
    }
}
