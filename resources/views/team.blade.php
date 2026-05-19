<x-app-layout>
<div class="flex justify-center my-[1%]">
    <!--Referred Members-->
        @php
        $referrals = Auth::user()->referredUsers();
        @endphp
        <div class="mt-6 bg-white shadow rounded p-4">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">👤➡️👥 Referred Members</h3>
        <div class = "overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left font-semibold text-gray-600">#</th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-600">User ID Number</th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-600">User Name</th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Comission ($)</th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-600">Activity Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach($referrals as $index => $refer)
                    <tr>
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2">{{ $refer->uid }}</td>
                        <td class="px-4 py-2">{{ $refer->name }}</td>
                        <td class="px-4 py-2">{{ \App\Models\ReferalBonus::getReferelComission(Auth::user()->id , $refer->id) }}</td>
                        @if($refer->account_status == 'inactive')
                        <td class="px-4 py-2">Inactive</td>
                        @else
                        <td class="px-4 py-2">Active</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        </div>
</div>
</x-app-layout>