<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferalBonus extends Model
{
    protected $table = 'referal_bonus'; 

    protected $fillable = [
        'refered_by',
        'refered_to',
        'referer_level',
        'referee_first_recharge',
        'referer_comission',
    ];



    public static function calculateAndStoreCommission($refererId, $refereeId)
{
    // Fetch the ReferalBonus record
    $bonus = self::where('refered_by', $refererId)
                 ->where('refered_to', $refereeId)
                 ->first();

    // Exit if already exists and has a commission
    if (!$bonus || $bonus->referer_comission > 0) {
        return;
    }

    // Get referer and their level
    $referer = \App\Models\User::find($refererId);
    if (!$referer) return;

    $percentage = match ($referer->account_status) {
        'VIP1' => 0.05,
        'VIP2' => 0.07,
        'VIP3' => 0.09,
        'VIP4' => 0.12,
        'VIP5' => 0.15,
        default => 0,
    };

    // Get the first accepted deposit of the referee
    $firstDeposit = \App\Models\Transaction::where('user_id', $refereeId)
        ->where('type', 'deposit')
        ->where('status', 'accepted')
        ->orderBy('created_at')
        ->first();

    if ($firstDeposit && $percentage > 0) {
        $commission = $firstDeposit->amount * $percentage;

        $bonus->referee_first_recharge = $firstDeposit->amount;
        $bonus->referer_level = $referer->account_status;
        $bonus->referer_comission = $commission;
        $bonus->save();
    }
}




    public static function getReferelComission($referer, $refree)
    {
        $deposit = self::where('refered_by', $referer)
            ->where('refered_to', $refree)
            ->orderBy('created_at')
            ->first();

        return $deposit?->referer_comission ?? 0;
    }
}