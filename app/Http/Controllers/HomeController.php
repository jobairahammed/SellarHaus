<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
public function index()
{
    $images = \App\Models\Home::all();
    $user = Auth::user();

    $todayReferralSum = $user->todayReferredFirstDepositSum();
    $yesterdayReferralSum = $user->yesterdayReferredFirstDepositSum();

    return view('home', [
        'images' => $images,
        'yesterdayIncome' => \App\Models\PurchasedTask::sumOfYesterdayPurchases(),
        'todayIncome' => \App\Models\PurchasedTask::sumOfTodayPurchases(),
        'yesterdayTeamCommission' => $yesterdayReferralSum,
        'todayTeamCommission' => $todayReferralSum,
    ]);
}

}