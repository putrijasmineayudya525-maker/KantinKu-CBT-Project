<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\OperatingHourFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OperatingHour extends Model
{
    /** @use HasFactory<OperatingHourFactory> */
    use HasFactory;

    protected $fillable = [
        'day_of_week',
        'open_time',
        'close_time',
        'is_closed',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_closed' => 'boolean',
        ];
    }

    public function isOpenAt(CarbonInterface $dateTime): bool
    {
        if ($this->is_closed || $this->open_time === null || $this->close_time === null) {
            return false;
        }

        if ((int) $dateTime->format('N') !== $this->day_of_week) {
            return false;
        }

        $currentTime = $dateTime->format('H:i:s');

        return $currentTime >= $this->open_time && $currentTime < $this->close_time;
    }
}
