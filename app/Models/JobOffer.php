<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model
{
    use HasFactory;

    /**
     * 1. Table Name
     * Explicitly define the table because it is singular ('job_offer'), 
     * not plural ('job_offers').
     */
    protected $table = 'job_offer';

    /**
     * 2. Primary Key
     * Define the custom primary key since it is not 'id'.
     */
    protected $primaryKey = 'idOffer';

    /**
     * 3. Timestamps
     * Set to FALSE because your SQL definition does not have 
     * 'created_at' and 'updated_at' columns.
     */
    public $timestamps = false;

    /**
     * 4. Fillable Attributes
     * List all columns that can be mass-assigned.
     */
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
        'isActive',
        'idEmployer',         // Foreign Key
    ];

    /**
     * 5. Casting
     * Automatically convert SQL types to PHP types.
     * Crucial for PostgreSQL Arrays (TEXT[]) and Dates.
     */
    protected $casts = [
        'listOfRequirements' => 'array', // Converts Postgres TEXT[] to PHP Array
        'listOfContacts' => 'array',     // Converts Postgres TEXT[] to PHP Array
        'startDate' => 'datetime',
        'endDate' => 'datetime',
        'isActive' => 'boolean',
        'salary' => 'float',
    ];

    /**
     * 6. Relationships
     * Link to the Employer model.
     */
    public function employer()
    {
        // belongsTo(RelatedModel, 'foreign_key', 'owner_key')
        return $this->belongsTo(Employer::class, 'idEmployer', 'idEmployer');
    }
}