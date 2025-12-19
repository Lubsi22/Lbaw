<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\DB;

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

    public function userEmployer() {
        return $this->belongsTo(User::class, 'idemployer', 'id');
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

    /**
     * Delete a Job Offer (Moderation action)
     */
    public static function deleteJobOffer(int $jobOfferId)
    {
        return DB::transaction(function () use ($jobOfferId) {
            DB::table('favorite')->where('idoffer', $jobOfferId)->delete();
            DB::table('report')->where('idoffer', $jobOfferId)->delete();
            return self::where('idoffer', $jobOfferId)->delete();
        });
    }

    /**
     * Approve a Job Posting
     */
    public static function approveJobPosting(int $jobOfferId)
    {
        return self::where('idoffer', $jobOfferId)->update([
            'jobofferstatus' => 'Approved',
            'isactive' => true
        ]);
    }

    /**
     * Reject a Job Posting
    */
    public static function rejectJobPosting(int $jobOfferId)
    {
        return self::where('idoffer', $jobOfferId)
            ->update(['jobofferstatus' => 'Rejected'
        ]);
    }

}