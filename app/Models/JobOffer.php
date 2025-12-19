<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class JobOffer extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'job_offer';
    protected $primaryKey = 'idoffer';
    public $timestamps = false;

    protected $fillable = [
        'idoffer',
        'tag',
        'title',
        'details',
        'companycontext',
        'description',
        'listofrequirements',
        'listofcontacts',
        'salary',
        'schedule',
        'startdate',
        'enddate',
        'jobofferstatus',
        'isactive',
        'idemployer'
    ];

    protected function casts(): array
    {
        return [
            'salary' => 'float',
            'jobofferstatus' => 'string',
            'isactive' => 'boolean',
            'startdate' => 'datetime',
            'enddate' => 'datetime',
        ];
    }

    public function employer(): BelongsTo
    {
        return $this->belongsTo(Employer::class, 'idemployer', 'idemployer');
    }

    protected function listofrequirements(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->parsePgArray($value),
        );
    }

    protected function listofcontacts(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->parsePgArray($value),
        );
    }

    private function parsePgArray($value): array
    {
        if (is_null($value) || $value === '{}') {
            return [];
        }

        // If it's already an array (e.g. from eager loading or prev cast), return it
        if (is_array($value)) {
            return $value;
        }

        $value = trim($value, '{}');

        if ($value === '') {
            return [];
        }

        // Regex to handle quoted strings inside the array or simple values
        preg_match_all('/"((?:[^"\\\\]|\\\\.)*)"|([^,]+)/', $value, $matches);

        $items = [];
        foreach ($matches[1] as $index => $quoted) {
            if ($quoted !== '') {
                $items[] = stripcslashes($quoted);
            } else {
                $items[] = $matches[2][$index];
            }
        }

        return $items;
    }

    public function favorites()
    {
        return $this->belongsToMany(User::class, 'favorite', 'idoffer', 'idjobseeker');
    }
}