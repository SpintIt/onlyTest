# Требования
## Для запуска необходимы Composer, Node.js

# Запуск
### Создайте файл .env на основе .env.example
### mpm i
### composer install
### composer run dev
### php artisan key:generate
### php artisan migrate
### php artisan db:seed

## Параметры
### user_id, id пользователя, обязательный, например 1, 2, 3
### start_time, начало поездки, формат Y.m.d H:i:s 
### end_time, конец поездки, формат Y.m.d H:i:s 
### car_model_id, модель автомобиля, например 1, 2, 3
### car_comfort_category_id, категория комфорта, например 1, 2, 3

### Пример запроса `http://localhost:8000/api/v1/cars/available?user_id=2&start_time=2025-09-30 12:00:00&end_time=2025-09-30 14:00:00&car_model_id=2&car_comfort_category_id=`

