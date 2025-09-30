<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property mixed $id
 * @property mixed $name
 */
class CarComfortCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name'
    ];

    public function positions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class, 'car_comfort_category_position');
    }

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
