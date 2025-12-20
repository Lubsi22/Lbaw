<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class ScheduleInterview extends Model{

    protected $table = 'scheduled_interview';
    protected $primaryKey = 'idschedule';
    public $timestamps = false;
    protected $fillable = [
        'date',
        'locationurl',
        'idapplication'
    ];

    // Map the database column name to the model attribute
    protected $casts = [
        'date' => 'datetime',
    ];

    // Accessor for locationURL to handle case sensitivity
    public function getLocationURLAttribute()
    {
        return $this->attributes['locationurl'] ?? null;
    }

    public function application()
    {
        return $this->belongsTo(Application::class, 'idapplication', 'idapplication');
    }

    public function changeRequests()
    {
        return $this->hasMany(InterviewChangeRequest::class, 'id_schedule', 'idschedule');
    }


}