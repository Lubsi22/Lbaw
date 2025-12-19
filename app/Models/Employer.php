<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class Employer extends Model {


    use HasFactory, Notifiable;

    protected $table = 'employer';
    protected $primaryKey = 'idemployer';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'idemployer',
        'aboutus',
        'tag',
        'ceo',
        'chro',
        'team',
        'headquarters',
        'revenue',
        'activeJobOffers',
        'id',
        'activejoboffers',
    ];

    protected $casts = [
        'revenue' => 'float',
        'activeJobOffers' => 'int',
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'idemployer', 'id');
    }
    

    public function jobOffers()
    {
        return $this->hasMany(JobOffer::class, 'idemployer', 'idemployer');
    }
}

