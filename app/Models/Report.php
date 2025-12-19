<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model {
    protected $table = 'report';
    protected $primaryKey = 'idreport';
    public $timestamps = false;

    protected $fillable = ['title', 'comment', 'timestamp', 'idoffer', 'id', 'idadmin'];

    public function user() {
        return $this->belongsTo(User::class, 'id', 'id');
    }

    public function jobOffer() {
        return $this->belongsTo(JobOffer::class, 'idoffer', 'idoffer');
    }

    public function admin() {
        return $this->belongsTo(Admin::class, 'idadmin', 'idadmin');
    }
}