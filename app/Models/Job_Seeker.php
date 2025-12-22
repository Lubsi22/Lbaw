<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Job_Seeker extends Model {

    use HasFactory, Notifiable;

    protected $table = 'job_seeker';
    protected $primaryKey = 'idjobseeker';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'idjobseeker',
        'birthdate',
        'aboutme',
        'personallinks',
        'resume',
        'experience',
        'education',
        'certifications',
        'languages',
    ];

    protected function casts(): array {
        return [
            'birthdate' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'idjobseeker', 'id');
    }

    public function __get($key)
    {
        $value = $this->getAttributes()[$key] ?? parent::__get($key);

        if (is_string($value) && str_starts_with($value, '{') && str_ends_with($value, '}')) {
            return $this->parsePgArray($value);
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

    public function getCvUrlAttribute() {
        $path = $this->attributes['cvpath'] ?? null;

        if ($path && \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return \Illuminate\Support\Facades\Storage::url($path);
        }

        return null;
    }
    

     public function applications()
    {
        return $this->hasMany(Application::class, 'idjobseeker'); 
    }
    

}   