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

    public function application()
    {
        return $this->belongsTo(Application::class, 'idapplication', 'idapplication');
    }


}