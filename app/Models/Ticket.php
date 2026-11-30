<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number', 'service_id', 'student_name', 'student_number',
        'purpose', 'status', 'served_by', 'called_at', 'finished_at',
    ];

    protected $casts = [
        'called_at'   => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function servedBy()
    {
        return $this->belongsTo(User::class, 'served_by');
    }

    // Use like: Ticket::today()->get()
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }
}
