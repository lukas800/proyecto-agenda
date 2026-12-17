<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'date', 'time', 'service'])]
class Appointment extends Model
{
    public const SERVICES = [
        'Corte Clásico',
        'Degradado (Fade)',
        'Corte + Barba',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Horarios de 10:00 a 17:30, cada 30 minutos (último turno antes de las 18:00).
     *
     * @return array<int, string>
     */
    public static function slots(): array
    {
        $slots = [];
        $start = 10 * 60;
        $end = 18 * 60;

        for ($minutes = $start; $minutes < $end; $minutes += 30) {
            $slots[] = sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
        }

        return $slots;
    }

    public function dateLabel(): string
    {
        return ucfirst($this->date->copy()->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY'));
    }

    public function shortDateLabel(): string
    {
        return ucfirst($this->date->copy()->locale('es')->isoFormat('ddd D MMM'));
    }
}
