<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job_Seeker extends Model {

    use HasFactory, Notifiable;

    protected $primaryKey = 'idJobSeeker';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'idJobSeeker',
        'birthDate',
        'aboutMe',
        'personalLinks',
        'resume',
        'experience',
        'education',
        'certifications',
        'languages',
    ];

    protected $casts = [
        'birthDate' => 'date',
        'personalLinks' => 'array',
        'certifications' => 'array',
        'languages' => 'array',
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'idJobSeeker', 'id');
    }
}
