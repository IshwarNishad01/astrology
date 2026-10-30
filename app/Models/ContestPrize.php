<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContestPrize extends Model
{
    protected $fillable = [
        'contest_id',
        'rank',
        'end_rank',
        'prize_amount',
    ];

    protected $casts = [
        'rank' => 'integer',
        'end_rank' => 'integer',
        'prize_amount' => 'decimal:2',
    ];

    protected $appends = [
        'range_label',
        'range_size',
        'total_amount',
    ];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }
    public function assignments()
    {
        return $this->hasMany(ContestPrizeAssignment::class);
    }

    public function getRangeLabelAttribute(): string
    {
        $start = (int) $this->rank;
        $end = (int) ($this->end_rank ?: $this->rank);

        return $start === $end
            ? 'Rank #' . $start
            : 'Rank #' . $start . ' - #' . $end;
    }

    public function getRangeSizeAttribute(): int
    {
        $start = (int) $this->rank;
        $end = (int) ($this->end_rank ?: $this->rank);

        return max(1, $end - $start + 1);
    }

    public function getTotalAmountAttribute(): float
    {
        return (float) $this->prize_amount * $this->range_size;
    }
}
