<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewChangeRequest extends Model
{
    protected $table = 'interview_change_requests';
    protected $primaryKey = 'id_change_request';
    public $timestamps = true;

    protected $fillable = [
        'id_schedule',
        'requested_date',
        'requested_location',
        'status',
        'id_job_seeker',
    ];

    protected $casts = [
        'requested_date' => 'datetime',
    ];

    public function scheduleInterview()
    {
        return $this->belongsTo(ScheduleInterview::class, 'id_schedule', 'idschedule');
    }

    public function jobSeeker()
    {
        return $this->belongsTo(Job_Seeker::class, 'id_job_seeker', 'idjobseeker');
    }
}
