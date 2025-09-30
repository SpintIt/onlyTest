<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarAvailableResource;
use App\Http\Requests\CarAvailableRequest;
use App\Models\User;
use App\Services\CarService\ICarService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CarAvailableController extends Controller
{
    protected ICarService $carService;

    public function __construct(ICarService $carService)
    {
        $this->carService = $carService;
    }

    public function index(CarAvailableRequest $request): AnonymousResourceCollection
    {
        $validated = $request->validated();

        $employee = User::query()->find($validated['user_id']);

        $availableCars = $this->carService->getAvailableCars(
            $employee,
            $validated['start_time'],
            $validated['end_time'],
            $validated['car_model_id'] ?? null,
            $validated['car_comfort_category_id'] ?? null,
        );

        return CarAvailableResource::collection($availableCars);
    }
}
