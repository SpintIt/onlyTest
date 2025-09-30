<?php

namespace App\Services\CarService;

use App\Models\User;
use Illuminate\Support\Collection;

interface ICarService
{
    public function getAvailableCars(User $employee, string $startTime, string $endTime, string $modelId = null, string $comfortId = null): Collection;
}
