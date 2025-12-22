<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable {
    use HasFactory, Notifiable;

    public $timestamps  = false;

    /**
     * The attributes that are mass assignable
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
    public function jobSeeker(): HasOne {
        return $this->hasOne(Job_Seeker::class, 'idjobseeker', 'id');
    }

    public function employer(): HasOne {
        return $this->hasOne(Employer::class, 'idemployer', 'id');
    }

    public function favorites() {
        return $this->belongsToMany(
            JobOffer::class,
            'favorite',
            'idjobseeker',
            'idoffer'
        );
    }

    public static function blockUser(int $userId) {
        return User::where('id', $userId)
            ->update(['userstatus' => 'Blocked']);
    }

    public static function activateUser(int $userId) {
        return User::where('id', $userId)
            ->update(['userstatus' => 'Active']);
    }

    public static function deleteUser(int $userId) {
        return User::where('id', $userId)->delete();
    }

    public function getAvatarAttribute() {
        $path = trim($this->profilepicturepath);

        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::url($path);
        }

        $userType = strtolower(trim($this->attributes['usertype'] ?? $this->usertype ?? ''));

        if ($userType === 'employer') {
            return asset('images/defaultCompany.png');
        }

        return asset('images/Profile_Icon.svg');
    }

}
