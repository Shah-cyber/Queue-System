<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'queue_number',
        'service_date',
        'status',
        'counter',
        'counter_id',
        'called_at',
        'done_at',
    ];

    protected $casts = [
        'service_date' => 'date',
        'called_at' => 'datetime',
        'done_at' => 'datetime',
    ];

    public function scopeToday($query)
    {
        return $query->whereDate('service_date', now()->toDateString());
    }

    public function serviceCounter()
    {
        return $this->belongsTo(Counter::class, 'counter_id');
    }

    public function getCounterLabelAttribute(): string
    {
        if ($this->relationLoaded('serviceCounter') && $this->serviceCounter) {
            return (string) $this->serviceCounter->name;
        }
        if (array_key_exists('counter', $this->attributes) && $this->attributes['counter']) { // legacy int column
            return 'Counter '.(string) $this->attributes['counter'];
        }
        return 'Counter';
    }

    public function getFormattedNumberAttribute(): string
    {
        $num = (int) ($this->queue_number ?? 0);
        return str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }
}



