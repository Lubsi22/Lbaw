<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $table = 'application';
    protected $primaryKey = 'idapplication';
    public $timestamps = false;

    protected $fillable = [
        'briefdescription',
        'cvimagepath',
        'status',
        'idoffer',
        'idjobseeker',
        'idemployer',
        'timestamp'
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    public function jobOffer()
    {
        return $this->belongsTo(JobOffer::class, 'idoffer', 'idoffer');
    }

    public function jobSeeker()
    {
        return $this->belongsTo(Job_Seeker::class, 'idjobseeker', 'idjobseeker');
    }

    public function employer()
    {
        return $this->belongsTo(Employer::class, 'idemployer', 'idemployer');
    }

    public function scheduledInterview()
    {
        return $this->hasOne(ScheduleInterview::class, 'idapplication', 'idapplication');
    }
}