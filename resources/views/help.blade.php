<x-app-layout>
<div class="max-w-7xl mx-auto p-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">

            <a href="{{ route('about.index') }}" class="block bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-gray-700"> 📝  About Us</h3>
            </a>

            <a href="{{ route('team.index') }}" class="block bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-gray-700">👥 Teams</h3>
            </a>

            <a href="{{ route('help.index') }}" class="block bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-semibold text-gray-700">📣 Download App</h3>
            </a>

        </div>
    </div>
    <div class="fixed bottom-4 right-4 z-50">
    <a href="https://web.telegram.org/k/#@Zoeelizabeth8" target="_blank" class="flex items-center text-black px-4 py-2 rounded ">
        <img src="{{ asset('cc.png') }}" alt="Telegram Logo" class="h-20 w-20 mr-2" />
    </a>
</div>
</x-app-layout>