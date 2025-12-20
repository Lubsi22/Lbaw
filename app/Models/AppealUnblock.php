<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppealUnblock extends Model
{
    use HasFactory;

    protected $table = 'appeal_unblock';
    protected $primaryKey = 'idAppeal';
    public $timestamps = false;

    protected $fillable = [
        'email',
        'message',
        'status',
        'created_at',
        'resolved_at',
        'idAdmin',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }
}