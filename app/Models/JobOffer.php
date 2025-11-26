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
        'isactive',
        'idemployer'
    ];

    protected function casts(): array
    {
        return [
            'salary' => 'float',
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
            set: fn ($value) => $this->toPgArray($value)
        );
    }

    protected function listofcontacts(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->parsePgArray($value),
            set: fn ($value) => $this->toPgArray($value)
        );
    }

    private function toPgArray($value): string
    {
        if (is_string($value)) return $value; // Already string
        if (empty($value) || !is_array($value)) return '{}';

        $items = array_map(function($item) {
            // Escape backslashes and double quotes
            return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $item) . '"';
        }, $value);

        return '{' . implode(',', $items) . '}';
    }

    private function parsePgArray($value): array
    {
        if (is_null($value) || $value === '{}') {
            return [];
        }
        if (is_array($value)) {
            return $value;
        }

        $value = trim($value, '{}');
        if ($value === '') {
            return [];
        }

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
}