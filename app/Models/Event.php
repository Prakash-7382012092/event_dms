<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Trait\CommonQueryScopes;

class Event extends Model
{
    use HasFactory, CommonQueryScopes;
    protected $table = 'events';

    protected $fillable = [
        'title',
        'location',
        'event_date',
        'description',
        'user_id',   // organizer
    ];


    protected $casts = [
        'event_date' => 'date',
    ];


    public function organizer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

}
