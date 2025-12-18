<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable {
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Disable default created_at and updated_at timestamps for this model.
    public $timestamps  = false;

    /**
     * The attributes that are mass assignable.
     *
     * Only these fields may be filled using methods like create() or update().
     * This protects against mass-assignment vulnerabilities.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'usertype',
        'phonenumber',
        'profilepicturepath',
        'location',
        'userstatus',
    ];

    /**
     * The attributes that should be hidden when serializing the model
     * (e.g., to arrays or JSON).
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to a specific type.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the cards owned by this user.
     *
     * Defines a one-to-many relationship:
     * a user can have multiple cards.
     */
    public function jobSeeker(): HasOne
    {
        return $this->hasOne(Job_Seeker::class, 'idjobseeker', 'id');
    }

    public function employer(): HasOne
    {
        return $this->hasOne(Employer::class, 'idemployer', 'id');
    }

    public function favorites()
    {
        return $this->belongsToMany(
            JobOffer::class, 
            'favorite',      
            'idjobseeker',   
            'idoffer'       
        );
    }

    public static function blockUser(int $userId)
    {
        return User::where('id', $userId)
            ->update(['userstatus' => 'Blocked']);
    }

    public static function activateUser(int $userId)
    {
        return User::where('id', $userId)
            ->update(['userstatus' => 'Active']);
    }

    public static function deleteUser(int $userId)
    {
        return User::where('id', $userId)->delete();
    }
}
