<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Бронирование подтверждено</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        .checkmark {
            width: 60px;
            height: 60px;
            background: #48BB78;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: white;
        }
        
        h1 {
            color: #2d3748;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #718096;
            font-size: 14px;
            margin-bottom: 25px;
            line-height: 1.5;
        }
        
        .booking-number {
            background: #ebf8ff;
            color: #3182ce;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 25px;
        }
        
        .info-box {
            background: #f7fafc;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: left;
        }
        
        .info-box h2 {
            color: #4a5568;
            font-size: 14px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #718096;
        }
        
        .info-value {
            color: #2d3748;
            font-weight: 500;
        }
        
        .btn {
            display: inline-block;
            background: #4299e1;
            color: white;
            padding: 12px 30px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            margin: 10px 5px;
            transition: background 0.2s;
        }
        
        .btn:hover {
            background: #3182ce;
        }
        
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }
        
        .btn-secondary:hover {
            background: #cbd5e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="checkmark">✓</div>
        
        <h1>Бронирование подтверждено!</h1>
        
        <p class="subtitle">
            Спасибо за выбор нашего отеля. Ваша заявка успешно оформлена.
        </p>
        
        <div class="booking-number">
            № {{ $booking->id ?? 'N/A' }}
        </div>
        
        @if(isset($booking))
        <div class="info-box">
            <h2>Детали бронирования</h2>
            
            <div class="info-row">
                <span class="info-label">Номер:</span>
                <span class="info-value">{{ $booking->room->title ?? 'Не указано' }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Тип:</span>
                <span class="info-value">{{ $booking->room->type ?? 'Не указано' }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Гость:</span>
                <span class="info-value">{{ $booking->guest_name ?? 'Не указано' }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Заезд:</span>
                <span class="info-value">{{ $booking->check_in ? \Carbon\Carbon::parse($booking->check_in)->format('d.m.Y') : 'Не указано' }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Выезд:</span>
                <span class="info-value">{{ $booking->check_out ? \Carbon\Carbon::parse($booking->check_out)->format('d.m.Y') : 'Не указано' }}</span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Статус:</span>
                <span class="info-value" style="color: #48bb78;">Новая</span>
            </div>
        </div>
        @endif
        
        <div>
            <a href="{{ route('welcome') }}" class="btn">На главную</a>
            <a href="{{ route('booking.create', $booking->room_id ?? 1) }}" class="btn btn-secondary">Новое бронирование</a>
        </div>
    </div>
</body>
</html>