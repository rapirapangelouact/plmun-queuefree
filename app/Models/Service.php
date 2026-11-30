<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'code'];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Tickets being served right now (today only)
    public function servingToday()
    {
        return $this->tickets()->today()->where('status', 'serving')->with('servedBy')->get();
    }

    // Tickets still waiting (today only), oldest first
    public function waitingToday()
    {
        return $this->tickets()->today()->where('status', 'waiting')->orderBy('id')->get();
    }
}
