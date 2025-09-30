<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarComfortCategory;
use App\Models\CarModel;
use App\Models\Position;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StartSeeder extends Seeder
{
    public function run(): void
    {
        $comfortCategories = [
            'Basic' => CarComfortCategory::query()->create(['name' => 'Basic']),
            'Business' => CarComfortCategory::query()->create(['name' => 'Business']),
            'Premium' => CarComfortCategory::query()->create(['name' => 'Premium']),
        ];

        $positions = [
            'Developer' => Position::query()->create(['name' => 'Developer']),
            'Manager' => Position::query()->create(['name' => 'Manager']),
            'CEO' => Position::query()->create(['name' => 'CEO']),
            'Driver' => Position::query()->create(['name' => 'Driver']),
        ];

        $positions['Developer']
            ->allowedCarComfortCategories()
            ->attach($comfortCategories['Basic']);
        $positions['Manager']
            ->allowedCarComfortCategories()
            ->attach([
                $comfortCategories['Basic']->id,
                $comfortCategories['Business']->id
            ]);
        $positions['CEO']
            ->allowedCarComfortCategories()
            ->attach(array_column($comfortCategories, 'id'));

        $employeeDev = User::query()->create([
            'name' => 'Ivan Developer',
            'email' => 'ivan.dev@mail.ru',
            'password' => Hash::make('password'),
            'position_id' => $positions['Developer']->id,
        ]);

        $employeeManager = User::query()->create([
            'name' => 'Maria Manager',
            'email' => 'maria.manager@mail.ru',
            'password' => Hash::make('password'),
            'position_id' => $positions['Manager']->id,
        ]);

        $seoManager = User::query()->create([
            'name' => 'Oleg SEO',
            'email' => 'oleg.seo@mail.ru',
            'password' => Hash::make('password'),
            'position_id' => $positions['CEO']->id,
        ]);

        $driver1 = User::query()->create([
            'name' => 'Petr Driver',
            'email' => 'petr.driver@mail.ru',
            'password' => Hash::make('password'),
            'position_id' => $positions['Driver']->id,
        ]);

        $driver2 = User::query()->create([
            'name' => 'Igor Driver',
            'email' => 'igor.driver@mail.ru',
            'password' => Hash::make('password'),
            'position_id' => $positions['Driver']->id,
        ]);

        $model1 = CarModel::query()->create(['name' => 'Ваз Веста (стандарт)']);
        $model2 = CarModel::query()->create(['name' => 'Toyota Camry (бизнес)']);
        $model3 = CarModel::query()->create(['name' => 'Mercedes S-Class (премиум)']);

        $comfortIdBasic = $comfortCategories['Basic']->id;
        $comfortIdBusiness = $comfortCategories['Business']->id;
        $comfortIdPremium = $comfortCategories['Premium']->id;

        $carBasic = Car::query()->create([
            'car_model_id' => $model1->id,
            'car_comfort_category_id' => $comfortIdBasic,
            'driver_id' => $driver1->id,
        ]);

        $carBusinessOccupied = Car::query()->create([
            'car_model_id' => $model2->id,
            'car_comfort_category_id' => $comfortIdBusiness,
            'driver_id' => $driver1->id,
        ]);

        Car::query()->create([
            'car_model_id' => $model2->id,
            'car_comfort_category_id' => $comfortIdBusiness,
            'driver_id' => $driver2->id,
        ]);

        Car::query()->create([
            'car_model_id' => $model3->id,
            'car_comfort_category_id' => $comfortIdPremium,
            'driver_id' => $driver1->id,
        ]);

        Trip::query()->create([
            'car_id' => $carBusinessOccupied->id,
            'user_id' => $employeeManager->id,
            'start_time' => now()->addHour(1)->format('Y-m-d H:i:s'),
            'end_time' => now()->addHours(3)->format('Y-m-d H:i:s'),
        ]);
        Trip::query()->create([
            'car_id' => $carBusinessOccupied->id,
            'user_id' => $employeeManager->id,
            'start_time' => now()->addHour(4)->format('Y-m-d H:i:s'),
            'end_time' => now()->addHours(8)->format('Y-m-d H:i:s'),
        ]);
        Trip::query()->create([
            'car_id' => $carBasic->id,
            'user_id' => $employeeDev->id,
            'start_time' => now()->addHour(8)->format('Y-m-d H:i:s'),
            'end_time' => now()->addHours(20)->format('Y-m-d H:i:s'),
        ]);
    }
}
