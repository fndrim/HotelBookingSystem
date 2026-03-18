<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отель - Бронирование</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .room-card { border: 1px solid #ccc; padding: 15px; margin-bottom: 10px; }
        .btn { background: #007bff; color: white; padding: 10px; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Добро пожаловать в Отель</h1>
    
    @if(session('success'))
        <div style="color: green">{{ session('success') }}</div>
    @endif

    <h2>Наши номера</h2>
    @foreach($rooms as $room)
        <div class="room-card">
            <h3>{{ $room->title }} ({{ $room->type }})</h3>
            <p>Цена: {{ $room->price }} руб.</p>
            <p>{{ $room->description }}</p>
            <a href="{{ route('booking.create', $room->id) }}" class="btn">Забронировать</a>
        </div>
    @endforeach
</body>
</html>