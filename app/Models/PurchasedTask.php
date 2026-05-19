<?php

namespace App\Models;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PurchasedTask extends Model
{
    protected $fillable = [
        'user_id',
        'task_id',
        'status',
        'comission',
        'price',
        'task_title',
        'remaining_time'
    ];

    protected $casts = [
        'remaining_time' => 'datetime',
    ];

    public static function totalActiveSpentByUser()
    {
        return self::where('user_id', Auth::id())
                   ->where('remaining_time', '>', Carbon::now())
                   ->sum('price');
    }

public static function totalCommissionEarned()
{
    return self::where('user_id', Auth::id())
               ->where('remaining_time', '<', Carbon::now())
               ->sum('comission');
}

public static function hasReachedTaskLimit()
{
    $user = Auth::user();

    // Define limits based on account_status
    $limits = [
        'VIP1' => 20,
        'VIP2' => 25,
        'VIP3' => 30,
        'VIP4' => 35,
        'VIP5' => 40,
    ];

    $limit = $limits[$user->account_status] ?? 0;

    $activeTaskCount = self::where('user_id', $user->id)
        ->where('remaining_time', '>', Carbon::now())
        ->count();

    return $activeTaskCount >= $limit;
}

public static function taskCounter()
{
    $user = Auth::user();

    // Define limits based on account_status
    $limits = [
        'VIP1' => 20,
        'VIP2' => 25,
        'VIP3' => 30,
        'VIP4' => 35,
        'VIP5' => 40,
    ];

    $limit = $limits[$user->account_status] ?? 0;

    $activeTaskCount = self::where('user_id', $user->id)
        ->where('remaining_time', '<', Carbon::now())
        ->count();

    return $activeTaskCount;
}

public static function sumOfTodayPurchases()
{

    $user = Auth::user();
    $limits = [
        'VIP1' => 0.0026 / 20,
        'VIP2' => 0.0028 / 25,
        'VIP3' => 0.003 / 30,
        'VIP4' => 0.0035 / 35,
        'VIP5' => 0.004 / 40,
    ];

    $limit = $limits[$user->account_status] ?? 0;
    $balance = $user->balance;

    return self::where('user_id', Auth::id())
               ->whereDate('created_at', Carbon::today())
               ->count() * $limit * $balance;
}

public static function todayProducsCount()
{

    $user = Auth::user();
    $limits = [
        'VIP1' => 0.0026 / 20,
        'VIP2' => 0.0028 / 25,
        'VIP3' => 0.003 / 30,
        'VIP4' => 0.0035 / 35,
        'VIP5' => 0.004 / 40,
    ];

    $limit = $limits[$user->account_status] ?? 0;
    $balance = $user->balance;

    return self::where('user_id', Auth::id())
               ->whereDate('created_at', Carbon::today())
               ->count();
}

// Get tasks purchased yesterday
public static function sumOfYesterdayPurchases()
{
        $user = Auth::user();
    $limits = [
        'VIP1' => 0.0026 / 20,
        'VIP2' => 0.0028 / 25,
        'VIP3' => 0.003 / 30,
        'VIP4' => 0.0035 / 35,
        'VIP5' => 0.004 / 40,
    ];

    $limit = $limits[$user->account_status] ?? 0;
    $balance = $user->balance;

    return self::where('user_id', Auth::id())
               ->whereDate('created_at', Carbon::yesterday())
               ->count() * $limit * $balance;
}


}
