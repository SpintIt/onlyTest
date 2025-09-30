<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Http\FormRequest;

class CarAvailableRequest extends FormRequest
{
    /**
     * @throws AuthorizationException
     */
    public function authorize(): bool
    {
        $userId = $this->input('user_id');

        $employee = User::with('position')->find($userId);

        if (!$employee || !$employee->position) {
            throw new AuthorizationException(__('Человек не имеет должности'));
        }

        return true;
    }

    public function rules(): array
    {
        return [
            'start_time' => ['required', 'date', 'after_or_equal:now'],
            'end_time' => ['required', 'date', 'after:start_time'],

            'car_model_id' => ['nullable', 'exists:car_models,id'],
            'car_comfort_category_id' => ['nullable', 'exists:car_comfort_categories,id'],

            'user_id' => ['required', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'start_time.required' => __('Поле "start_time" обязательно для заполнения.'),
            'end_time.required' => __('Поле "end_time" обязательно для заполнения.'),
            'start_time.after_or_equal' => __('Время начала поездки не может быть в прошлом.'),
            'end_time.after' => __('Время окончания поездки должно быть позже времени начала.'),
            'car_model_id.exists' => __('Выбранная модель автомобиля не существует.'),
            'car_comfort_category_id.exists' => __('Выбранная категория комфорта не существует.'),
            'driver_id.exists' => __('Сотрудник с указанным ID не найден.'),
            'user_id.required' => __('Необходимо указать сотрудника'),
        ];
    }
}
