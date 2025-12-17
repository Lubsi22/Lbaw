<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


Class Notifications extends Model{

    protected $table = 'notification';
    protected $primaryKey = 'idnotification';
    public $timestamps = true;
    const CREATED_AT = 'timestamp';
    const UPDATED_AT = null;


    protected $fillable = [
        'idnotification',
        'content',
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