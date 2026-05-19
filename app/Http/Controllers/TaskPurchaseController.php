<?php

namespace App\Http\Controllers;
use App\Models\PurchasedTask;
use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;


class TaskPurchaseController extends Controller
{
    public function buy(Task $task)
{   
    $user = auth()->user();
    $balance = Auth::user()->balance;
    // Determine commission rate based on user's account_status
    $commissionRates = [
        'VIP1' => 0.0026,
        'VIP2' => 0.0028,
        'VIP3' => 0.0030,
        'VIP4' => 0.0035,
        'VIP5' => 0.0040,
    ];

    $limits = [
        'VIP1' => 20,
        'VIP2' => 25,
        'VIP3' => 30,
        'VIP4' => 35,
        'VIP5' => 40,
    ];

    $rate = $commissionRates[$user->account_status] ?? 0; // Default 0 if no match
    $limit = $limits[$user->account_status] ?? 0; 
    $commission = $balance * ($rate / $limit);

    // Create purchased task record
    PurchasedTask::create([
        'user_id'        => $user->id,
        'task_id'        => $task->id,
        'price'          => $task->price,
        'comission'     => $commission,
        'task_title'     => $task->title,
        'remaining_time' => now()->addMinutes(rand(10, 15)),
        'status' => "Task Completed!"
    ]);
    
    return redirect()->route('users.tasks.index')->with('status', 'Task purchased successfully.');
}


}
