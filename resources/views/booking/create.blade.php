<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Бронирование номера</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        .room-info { background: #f8f9fa; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Бронирование номера</h1>
    
    <div class="room-info">
        <h2>{{ $room->title }}</h2>
        <p>Цена: {{ $room->price }} руб.</p>
    </div>

    <form action="{{ route('booking.store') }}" method="POST">
        @csrf
        <input type="hidden" name="room_id" value="{{ $room->id }}">
        
        <div class="form-group">
            <label for="guest_name">Ваше имя:</label>
            <input type="text" id="guest_name" name="guest_name" required>
        </div>

        <div class="form-group">
            <label for="guest_phone">Телефон:</label>
            <input type="text" id="guest_phone" name="guest_phone" required>
        </div>

        <div class="form-group">
            <label for="check_in">Дата заезда:</label>
            <input type="date" id="check_in" name="check_in" required>
        </div>

        <div class="form-group">
            <label for="check_out">Дата выезда:</label>
            <input type="date" id="check_out" name="check_out" required>
        </div>

        <button type="submit">Подтвердить бронирование</button>
    </form>

    <p style="margin-top: 20px;"><a href="{{ route('welcome') }}">← Назад к номерам</a></p>
</body>
</html>