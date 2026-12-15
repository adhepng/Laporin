<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['department_id', 'user_id', 'title', 'detail', 'priority', 'status'])]
class Ticket extends Model
{
    use HasFactory;

    public const PRIORITIES = ['rendah', 'sedang', 'tinggi'];

    public const STATUSES = ['baru', 'diproses', 'selesai'];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTicketNumberAttribute(): string
    {
        $name = $this->department?->name ?? 'Tiket';
        $words = preg_split('/\s+/', trim($name)) ?: [];
        $firstWord = $words[0] ?? 'TK';

        if (preg_match('/^\p{Lu}{2,4}$/u', $firstWord)) {
            $initials = $firstWord;
        } else {
            $initials = collect($words)
                ->take(2)
                ->map(fn (string $word) => Str::upper(Str::substr($word, 0, 1)))
                ->implode('');

            if (Str::length($initials) < 2) {
                $initials = Str::upper(Str::substr($name, 0, 2));
            }
        }

        return $initials.'-'.str_pad((string) $this->getKey(), 3, '0', STR_PAD_LEFT);
    }

    public function getPriorityLabelAttribute(): string
    {
        return ucfirst($this->priority);
    }

    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->status);
    }
}
