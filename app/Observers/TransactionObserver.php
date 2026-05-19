<?php
namespace App\Observers;

use App\Models\Transaction;
use App\Models\User;
use App\Models\ReferalBonus;

class TransactionObserver
{
    public function saved(Transaction $transaction)
    {
        // Only trigger for accepted transactions
        if ($transaction->status !== 'accepted') {
            return;
        }

        $user = $transaction->user;

        // Recalculate balance
        $balance = $user->balance;

        // Generate refer_code if not present
        if ($balance >= 30.00 && is_null($user->refer_code)) {
            do {
                $code = strtolower(str_replace(' ', '', $user->name)) . rand(1000, 9999);
            } while (User::where('refer_code', $code)->exists());

            $user->refer_code = $code;
        }

        $user->save();
    }

    public function updated(Transaction $transaction)
    {
        // Check only if deposit was accepted and status changed
        if (
            $transaction->wasChanged('status') &&
            $transaction->status === 'accepted' &&
            $transaction->type === 'deposit'
        ) {
            // Get the user's first accepted deposit
            $first = Transaction::where('user_id', $transaction->user_id)
                ->where('type', 'deposit')
                ->where('status', 'accepted')
                ->orderBy('created_at')
                ->first();

            if ($first && $first->id === $transaction->id) {
                $referee = User::find($transaction->user_id);

                if ($referee && $referee->refered_by) {
                    $referer = User::where('refer_code', $referee->refered_by)->first();

                    if ($referer) {
                        // Calculate percentage based on VIP level
                        $percentage = match ($referer->account_status) {
                            'VIP1' => 0.05,
                            'VIP2' => 0.07,
                            'VIP3' => 0.09,
                            'VIP4' => 0.12,
                            'VIP5' => 0.15,
                            default => 0,
                        };

                        $commission = $transaction->amount * $percentage;

                        // Create only if not already exists
                        ReferalBonus::firstOrCreate(
                            [
                                'refered_by' => $referer->id,
                                'refered_to' => $referee->id,
                            ],
                            [
                                'referer_level' => $referer->account_status,
                                'referee_first_recharge' => $transaction->amount,
                                'referer_comission' => $commission,
                            ]
                        );
                    }
                }
            }
        }
    }

}
