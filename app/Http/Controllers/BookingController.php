<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Показать форму бронирования
     */
    public function create($roomId)
    {
        // Находим номер или выдаем ошибку 404
        $room = Room::findOrFail($roomId);
        
        // Возвращаем представление формы
        return view('booking.create', compact('room'));
    }

    /**
     * Обработать отправку формы и сохранить бронь
     */
    public function store(Request $request)
    {
        // 1. Валидация данных
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'guest_name' => 'required|string|max:255',
            'guest_phone' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ], [
            'check_in.after_or_equal' => 'Дата заезда должна быть сегодня или позже',
            'check_out.after' => 'Дата выезда должна быть позже даты заезда',
        ]);

        // 2. Добавляем статус по умолчанию
        $validated['status'] = 'new';

        // 3. Создаем бронь в базе данных
        $booking = Booking::create($validated);

        // 4. Перенаправляем на страницу успеха
        return redirect()->route('booking.success', $booking->id)
                         ->with('success', 'Бронирование успешно оформлено!');
    }

    /**
     * Показать страницу подтверждения
     */
    public function success($bookingId)
    {
        // Находим бронь и загружаем данные о номере
        $booking = Booking::with('room')->findOrFail($bookingId);
        
        // Возвращаем представление успеха
        return view('booking.success', compact('booking'));
    }
}