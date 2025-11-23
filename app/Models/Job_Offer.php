<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Job_Offer extends Model{

    use HasFactory, Notifiable;

    protected $table = 'job_offer';
    protected $primaryKey = 'idoffer';
    public $timestamps = false;
    public $incrementing = true;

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
        'isactive',
        'idemployer'
    ];

    protected function casts(): array {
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

    public function __get($key)
    {
        if (in_array($key, ['listofrequirements', 'listofcontacts'])) {
            $value = $this->getAttributes()[$key] ?? null;

            if ($value === null) {
                return [];
            }

            if (is_string($value) && str_starts_with($value, '{') && str_ends_with($value, '}')) {
                return $this->parsePgArray($value);
            }
        }

        return parent::__get($key);
    }

    private function parsePgArray(string $value): array
    {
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