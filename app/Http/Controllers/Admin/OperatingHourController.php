<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OperatingHour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OperatingHourController extends Controller
{
    private const DAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public function index(): View
    {
        $hours = OperatingHour::query()->get()->keyBy('day_of_week');

        return view('admin.operating-hours', [
            'days' => self::DAYS,
            'hours' => $hours,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [
            'hours' => ['required', 'array', 'size:7'],
        ];

        foreach (array_keys(self::DAYS) as $day) {
            $isClosed = in_array($request->input("hours.$day.is_closed"), [1, '1', true, 'true'], true);
            $rules["hours.$day.is_closed"] = ['required', 'boolean'];
            $rules["hours.$day.open_time"] = $isClosed
                ? ['nullable', 'date_format:H:i']
                : ['required', 'date_format:H:i'];
            $rules["hours.$day.close_time"] = $isClosed
                ? ['nullable', 'date_format:H:i']
                : ['required', 'date_format:H:i'];
        }

        $validated = $request->validate($rules);
        $submittedDays = array_map('intval', array_keys($validated['hours']));
        sort($submittedDays);

        if ($submittedDays !== array_keys(self::DAYS)) {
            throw ValidationException::withMessages([
                'hours' => 'Jadwal harus memuat semua hari dalam seminggu.',
            ]);
        }

        foreach ($validated['hours'] as $day => $schedule) {
            if (! (bool) $schedule['is_closed'] && $schedule['close_time'] <= $schedule['open_time']) {
                throw ValidationException::withMessages([
                    "hours.$day.close_time" => 'Jam tutup harus setelah jam buka.',
                ]);
            }
        }

        DB::transaction(function () use ($validated): void {
            foreach ($validated['hours'] as $day => $schedule) {
                $isClosed = (bool) $schedule['is_closed'];

                OperatingHour::updateOrCreate(
                    ['day_of_week' => (int) $day],
                    [
                        'open_time' => $isClosed ? null : $schedule['open_time'],
                        'close_time' => $isClosed ? null : $schedule['close_time'],
                        'is_closed' => $isClosed,
                    ],
                );
            }
        });

        return back()->with('success', 'Jam operasional berhasil diperbarui.');
    }
}
