<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'contact',
        'refer_code',
        'password',
        'role',
        'dob',
        'gender',
        'country',
        'division',
        'district',
        'city',
        'road',
        'address_note',
        'profile_image',
        'account_status',
        'verification',
        'ver_doc', 
        'refered_by',
        'referer_level',
        'withdraw_address',
        'withdrawal_password',
        'uid'
        
    ];

   
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    
    public function getBalanceAttribute()
    {
        return $this->transactions()
            ->where('status', 'accepted')
            ->selectRaw("
                SUM(CASE WHEN type = 'deposit' THEN amount ELSE 0 END) - 
                SUM(CASE WHEN type = 'withdrawal' THEN amount ELSE 0 END) as balance
            ")
            ->value('balance') + \App\Models\Transaction::referralBonusEarned() + \App\Models\PurchasedTask::totalCommissionEarned() ?? 0;
    }


    public function purchasedTasks()
    {
    return $this->hasMany(PurchasedTask::class);
    }

    public function referredUsersCount()
    {
        return self::where('refered_by', $this->refer_code)
                    ->whereNotNull('refered_by')
                    ->count();
    }

    public function activeReferredUsersCount()
{
    return self::where('refered_by', $this->refer_code)
        ->whereNotNull('refered_by')
        ->whereNotNull('account_status')
        ->where('account_status', '!=', 'inactive')
        ->count();
}

public function todayReferredFirstDepositSum()
{
    // Determine the percentage based on the referer's VIP level
    $percentage = match ($this->account_status) {
        'VIP1' => 0.05,
        'VIP2' => 0.07,
        'VIP3' => 0.09,
        'VIP4' => 0.12,
        'VIP5' => 0.15,
        default => 0,
    };

    // Get users referred today
    $referredUsers = self::where('refered_by', $this->refer_code)
        ->whereDate('created_at', \Carbon\Carbon::today())
        ->whereNotNull('refered_by')
        ->get();

    // Sum up the first deposit amount with commission
    return $referredUsers->sum(function ($user) use ($percentage) {
        $firstDeposit = \App\Models\Transaction::where('user_id', $user->id)
            ->where('type', 'deposit')
            ->where('status', 'accepted')
            ->orderBy('date', 'asc')
            ->limit(1)
            ->value('amount');

        return ($firstDeposit ?? 0) * $percentage;
    });
}



public function yesterdayReferredFirstDepositSum()
{
    // Determine the commission percentage based on referer's VIP level
    $percentage = match ($this->account_status) {
        'VIP1' => 0.05,
        'VIP2' => 0.07,
        'VIP3' => 0.09,
        'VIP4' => 0.12,
        'VIP5' => 0.15,
        default => 0,
    };

    // Get users referred yesterday
    $referredUsers = self::where('refered_by', $this->refer_code)
        ->whereDate('created_at', \Carbon\Carbon::yesterday())
        ->whereNotNull('refered_by')
        ->get();

    // Calculate and return total commission based on first deposit
    return $referredUsers->sum(function ($user) use ($percentage) {
        $firstDeposit = \App\Models\Transaction::where('user_id', $user->id)
            ->where('type', 'deposit')
            ->where('status', 'accepted')
            ->orderBy('date', 'asc')
            ->limit(1)
            ->value('amount');

        return ($firstDeposit ?? 0) * $percentage;
    });
}


public function referredUsers()
{
    return self::whereNotNull('refered_by')
               ->where('refered_by', $this->refer_code)
               ->get();
}


public function generateReferralDetails($referedByCode)
{
    // Set referer_level using the refer_code of the referer
    $referer = self::where('refer_code', $referedByCode)->first();
    
    if ($referer) {
        $this->referer_level = $referer->account_status;
        $this->save();
    }
}



protected static function booted()
{
    static::created(function ($user) {
        // Generate UID only if it's null
        if (is_null($user->uid)) {
            $idPart = str_pad(substr($user->id, -2), 2, '0', STR_PAD_LEFT);

            $nameParts = explode(' ', $user->name);
            $initials = '';
            foreach ($nameParts as $part) {
                $initials .= strtoupper($part[0]);
                if (strlen($initials) >= 2) break;
            }
            $initials = str_pad($initials, 2, 'X');

            $randomDigits = rand(10, 99);
            $randomLetter = chr(rand(97, 122));

            $user->uid = $idPart . $initials . $randomDigits . $randomLetter;

            if (!empty($user->refered_by)) {
            $referer = self::where('refer_code', $user->refered_by)->first();
            if ($referer) {
                $user->referer_level = $referer->account_status;
            }
        }

            $user->save();
        }
    });
}

}
