@php
    use Carbon\Carbon;
    $status = Auth::user()->account_status;
    $now = Carbon::now();
    $hasMatchingTask = false;
@endphp

<x-app-layout>

        <!-- Button to show purchased tasks -->

    <div class="max-w-7xl mx-auto p-2" style="background-image: url('images/bgImg.jpeg'); background-size: cover; background-attachment: fixed; background-repeat: no-repeat;">
<div class="text-center mt-6">
    <button onclick="showPurchasedTasks()" class="w-auto bg-[#9bc8cc] mt-2 text-black border-2 border-[#0d3a59] hover:bg-[#0d3a59] hover:text-white hover:border-white border-2 border-transparent font-semibold py-2 px-4 rounded-md transition duration-200">
        📦 My Purchased Tasks
    </button>
    <a href="{{ route('user.profile') }}">
    <button class="w-auto bg-[#9bc8cc] mt-2 text-black border-2 border-[#0d3a59] hover:bg-[#0d3a59] hover:text-white hover:border-white border-2 border-transparent font-semibold py-2 px-4 rounded-md transition duration-200">
        🆙 Update Level
    </button>
    </a>
</div>
    <div class="p-2 max-w-lg mx-auto bg-white rounded-2xl shadow-lg border border-gray-200 mt-8 opacity-75">
    <h1 class="text-2xl font-bold text-black mb-4">Tasks Overview</h1>
    <div class="bg-blue-50 p-2 rounded-lg mb-4">
        <p class="text-gray-600 font-medium"><span class="text-blue-600 font-bold">{{ Auth::user()->account_status }}</span> Tasks Overview</p>
    </div>
    <div class="space-y-4">
        <div class="flex justify-between items-center">
            <span class="text-black font-medium">Today's Commission:</span>
            <span class="text-green-600 font-bold">{{ number_format(\App\Models\PurchasedTask::totalCommissionEarned(), 4) }} Ustd</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-black font-medium">Today's Team Commission:</span>
            <span class="text-green-600 font-bold">{{ number_format(Auth::user()->todayReferredFirstDepositSum(), 4) }} Ustd</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-black font-medium">Tasks Completed Today:</span>
            <span class="text-blue-600 font-bold">{{ number_format(\App\Models\PurchasedTask::todayProducsCount(), 4) }}</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-black font-medium">Current Purchased Tasks:</span>
            <span class="text-blue-600 font-bold">{{ number_format(\App\Models\PurchasedTask::taskCounter(), 4) }}</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-black font-medium">Total Pending Amount:</span>
            <span class="text-red-600 font-bold">{{ number_format(\App\Models\PurchasedTask::totalActiveSpentByUser(), 4) }} Ustd</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-black font-medium">Current Balance:</span>
            <span class="text-green-600 font-bold">{{ number_format(auth()->user()->balance - \App\Models\PurchasedTask::totalActiveSpentByUser(), 4) }} Ustd</span>
        </div>
    </div>
</div>



<!-- Purchased Tasks Panel -->
<div id="purchasedTasksSection" class="mt-6 bg-white shadow rounded p-4 hidden relative opacity-75">
    <button onclick="hidePurchasedTasks()" class="absolute top-2 right-4 text-gray-600 hover:text-red-600 text-lg font-bold">
        ❌
    </button>

    <h3 class="text-xl font-semibold text-gray-800 mb-4">📦 Purchased Tasks</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left font-semibold text-black hidden">Task ID</th>
                    <th class="px-4 py-2 text-left font-semibold text-black">Task Title</th>
                    <th class="px-4 py-2 text-left font-semibold text-black">Price (Usdt)</th>
                    <th class="px-4 py-2 text-left font-semibold text-black">Comission (Usdt)</th>
                    <th class="px-4 py-2 text-left font-semibold text-black">Status</th>
                    <th class="px-4 py-2 text-left font-semibold text-black">Remaining Time</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach(auth()->user()->purchasedTasks as $purchase)
                    <tr>
                        <td class="px-4 py-2 hidden">{{ $purchase->task_id }}</td>
                        <td class="px-4 py-2">{{ $purchase->task_title }}</td>
                        <td class="px-4 py-2">{{ $purchase->price }}</td>
                        <td class="px-4 py-2">{{ $purchase->comission }}</td>
                        <td class="px-4 py-2">
                            @if(Carbon::parse($purchase->remaining_time)->lt($now))    
                                {{ $purchase->status }}
                            @else
                                Task Completing
                            @endif
                        </td>
                        <td class="px-4 py-2 countdown" data-expiry='{{ $purchase->remaining_time->toIso8601String() }}'>Calculating...</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="fixed bottom-4 right-4 z-50">
    <a href="https://web.telegram.org/k/#@Zoeelizabeth8" target="_blank" class="flex items-center text-black px-4 py-2 rounded ">
        <img src="{{ asset('cc.png') }}" alt="Telegram Logo" class="h-20 w-20 mr-2" />
    </a>
</div>

        <div class="rounded-lg shadow p-6 mt-[2%] opacity-75">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">📋 Product List</h2>

            @if($tasks->isEmpty())
                <marquee><p class="text-red-600 text-3xl">Coming Soon!!!</p></marquee>
            @else
                @if ($status === 'Inactive')
                    <marquee><p class="text-red-600 text-3xl">You have to be at least VIP1 to view the tasks!</p></marquee>
                @elseif(\App\Models\PurchasedTask::hasReachedTaskLimit())
                    <marquee><p class="text-red-600 text-3xl">❌ You’ve reached your task limit for your current account level ({{ $status }}).</p></marquee>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($tasks as $task)
                            @if($task->category === $status && Carbon::parse($task->expires_at)->gt($now))
                                @php $hasMatchingTask = true; @endphp
                                <div class="max-w-2xl mx-auto mt-10">
    <!-- Single Task Card -->
    <div class="flex gap-3 bg-white border border-gray-300 rounded-xl overflow-hidden items-start justify-start p-4 shadow-sm hover:shadow-md transition-shadow duration-200">
        <!-- Image Section -->
        <div class="relative w-24 h-24 flex-shrink-0">
    <img class="absolute left-0 top-0 w-full h-full object-cover object-center rounded" 
         loading="lazy" 
         src="{{ asset('storage/' . $task->image) }}" 
         alt="{{ $task->title }}">
</div>

        <!-- Content Section -->
        <div class="flex flex-col gap-2">
            <!-- Title -->
            <p class="text-xl font-bold text-black ">
                {{ $task->title }}
            </p>

            <!-- Description -->
            <p class="text-sm text-black ">
                {{ $task->description }}
            </p>

            <!-- Features -->
            <ul class="text-sm text-black">
                <li>💰 Price: ${{ number_format($task->price, 2) }}</li>
                <li>🔰 Category: {{ $task->category }}</li>
                <li>⏰ Expires: <span class="countdown font-semibold" data-expiry="{{ $task->expires_at->toIso8601String() }}">Loading...</span></li>
            </ul>

            <!-- Buttons Section -->
            <div class="flex space-x-2 mt-2">
                @if(!$task->purchases->where('user_id', auth()->id())->count())
                   
                    <form method="POST" action="{{ route('tasks.buy', $task->id) }}">
                        @csrf
                        <button class="px-2 py-1 text-[12px]  font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">
                            🛍️ Purchase
                        </button>
                    </form>
                @else
                    <button class="px-2 py-1 text-[12px] font-medium text-white bg-green-600 rounded-lg cursor-not-allowed opacity-50">
                        💳 Purchased
                    </button>
                @endif
            </div>

        </div>
    </div>
</div>

                            @endif
                        @endforeach
                    </div>

                    @if (!$hasMatchingTask)
                        <p class="text-red-500 text-lg mt-6">No tasks available for your current status ({{ $status }})</p>
                    @endif
                @endif
            @endif
        </div>
    </div>

    <script>
        function updateCountdowns() {
            document.querySelectorAll('.countdown').forEach(el => {
                const expiry = new Date(el.getAttribute('data-expiry'));
                const now = new Date();
                const diff = expiry - now;

                if (diff <= 0) {
                    el.textContent = "Expired";
                    return;
                }

                const hours = Math.floor(diff / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                el.textContent = `${hours}h ${minutes}m ${seconds}s`;
            });
        }

        setInterval(updateCountdowns, 1000);
        updateCountdowns();
    </script>

        <script>
    function showPurchasedTasks() {
        document.getElementById('purchasedTasksSection').classList.remove('hidden');
    }

    function hidePurchasedTasks() {
        document.getElementById('purchasedTasksSection').classList.add('hidden');
    }
</script>



</x-app-layout>
