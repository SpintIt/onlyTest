<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property CarComfortCategory $carComfortCategory
 */
class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_model_id',
        'car_comfort_category_id',
        'driver_id',
    ];

    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class);
    }

    public function carComfortCategory(): BelongsTo
    {
        return $this->belongsTo(CarComfortCategory::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
