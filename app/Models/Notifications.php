<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


Class Notifications extends Model{

    protected $table = 'notification';
    protected $primaryKey = 'idnotification';
    public $timestamps = false;


    protected $fillable = [
        'idnotification',
        'content',
        'timestamp',
        'isread',
        'id',
    ];



    protected function casts(): array {
        return [
            'timestamp' => 'datetime',
            'isread' => 'boolean'
        ];
    }


    public function user(){
        return $this->belongsTo(User::class, 'id', 'id');
    }

}