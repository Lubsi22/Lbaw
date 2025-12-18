<?php

namespace App\Models;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Admin extends Model 
{
    use HasFactory, Notifiable;
    
    protected $table = 'admin';
    protected $primaryKey = 'idAdmin';
    public $timestamps = false;

    protected $fillable = [
        'username', 
        'email', 
        'password'
    ];
    
    protected $hidden = ['password'];

    public function checkLogin($identifier, $password) {
        $admin = self::where('username', $identifier)
                     ->orWhere('email', $identifier)
                     ->first();

        if ($admin && Hash::check($password, $admin->password)) {
            return $admin;
        }

        return false;
    }

    /**
     * Create a new admin 
     */
    public function createAdmin($username, $email, $password): self
    {
        return self::create([
            'username' => $username,
            'email'    => $email,
            'password' => Hash::make($password),
        ]);
    }
    
    /**
     * Stats for the Admin Dashboard
    */
    public static function getDashboardStats(): array
    {
        return [
            'total_users' => User::where('userstatus', 'Active')->count(),
            'total_admins' => self::count(),
            
            'active_offers' => JobOffer::where('isactive', true)->count(),
            'pending_offers' => JobOffer::where('jobofferstatus', 'Pending')->count(),
            'rejected_offers' => JobOffer::where('jobofferstatus', 'Rejected')->count(),
            'closed_offers' => JobOffer::where('jobofferstatus', 'Closed')->count(),
            
            'pending_reports' => Report::whereNull('idadmin')->count(),
            
            'pending_appeals' => DB::table('appeal_unblock')
            ->where('status', 'pending')
            ->count(),
        ];
    }

    public static function usernameExists(string $username): bool
    {
        return self::where('username', $username)->exists();
    }
    
    public static function getAllAdminEmails(): array
    {
        return self::pluck('email')->toArray();
    }

    public static function blockUser(int $userId) {
        return User::where('id', $userId)->update(['userstatus' => 'Blocked']);
    }

    public static function activateUser(int $userId) {
        return User::where('id', $userId)->update(['userstatus' => 'Active']);
    }

    public static function deleteUser(int $userId) {
        return User::where('id', $userId)->delete();
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'idAdmin');
    }
    
    public static function getAllReports() {
        return Report::with(['user', 'jobOffer'])->orderByDesc('timestamp')->get();
    }
}
