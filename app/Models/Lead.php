<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Lead extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'source_id',
        'status_id',
        'assigned_to',
        'follow_up_date',
        'notes',
    ];

    public function source()
    {
        return $this->belongsTo(Source::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
    
}
