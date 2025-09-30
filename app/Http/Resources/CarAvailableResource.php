<?php

namespace App\Http\Resources;

use App\Models\CarComfortCategory;
use App\Models\CarModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property CarModel $carModel
 * @property CarComfortCategory $carComfortCategory
 * @property User $driver
 * @property mixed $id
 */
class CarAvailableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'model' => $this->whenLoaded('carModel', fn() => [
                'id' => $this->carModel->id,
                'name' => $this->carModel->name,
            ]),

            'car_comfort_category' => $this->whenLoaded('carComfortCategory', fn() => [
                'id' => $this->carComfortCategory->id,
                'name' => $this->carComfortCategory->name,
            ]),

            'driver' => $this->whenLoaded('driver', fn() => [
                'id' => $this->driver->id,
                'name' => $this->driver->name,
            ]),
        ];
    }
}
