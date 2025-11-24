<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model
{
    use HasFactory;

    protected $table = 'job_offer';

    protected $primaryKey = 'idOffer';

    public $timestamps = false;

    protected $fillable = [
        'tag',
        'title',
        'details',
        'companyContext',
        'description',
        'listOfRequirements', // Postgres Array
        'listOfContacts',     // Postgres Array
        'salary',
        'schedule',           // Custom Enum Type
        'startDate',
        'endDate',
        'isactive',
        'idemployer',         // Foreign Key
    ];

    protected $casts = [
        'listOfRequirements' => 'array', // Converts Postgres TEXT[] to PHP Array
        'listOfContacts' => 'array',     // Converts Postgres TEXT[] to PHP Array
        'startDate' => 'datetime',
        'endDate' => 'datetime',
        'isactive' => 'boolean',
        'salary' => 'float',
    ];
    
    public function employer()
    {
        // belongsTo(RelatedModel, 'foreign_key', 'owner_key')
        return $this->belongsTo(Employer::class, 'idemployer', 'idemployer');
    }
}