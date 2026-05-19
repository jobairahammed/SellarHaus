<x-app-layout>
@if(Auth::check() && Auth::user()->role === 'admin')
    <div class="max-w-7xl mx-auto px-6 py-8 text-lg">
        <div class="w-full flex justify-end items-center p-4 shadow">
            <a href="{{ route('dashboard') }}" class="text-3xl">
                📊
            </a>
        </div>
        <h2 class="text-2xl font-bold text-black mb-6">🏠 Home Management</h2> 
    </div>
        {{-- Image Gallery --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mb-10">
            @foreach($images as $image)
                <div class="relative group overflow-hidden rounded shadow border">
                    <img src="{{ asset('storage/home_images/' . $image->display_images) }}" 
                         alt="carousel" 
                         class="w-full h-48 object-cover" />

                    {{-- Delete button on hover --}}
                    <form action="{{ route('admin.home-images.destroy', $image->id) }}" method="POST"
                          class="absolute top-2 right-2 hidden group-hover:block bg-red-600 text-white px-2 py-1 rounded text-sm z-10">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this image?')">Delete</button>
                    </form>
                </div>
            @endforeach

            {{-- Add New Image --}}
            <div class="flex items-center justify-center border-dashed border-2 border-gray-400 rounded h-48">
                <form action="{{ route('admin.home-images.store') }}" method="POST" enctype="multipart/form-data" class="text-center">
                    @csrf
                    <input type="file" name="display_images" class="mb-2 block mx-auto text-sm">
                    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm">
                        ➕ Add Image
                    </button>
                </form>
            </div>
        </div>
    </div>

    @else
    <?php abort(403, 'Unauthorized access – Admins only.'); ?>
    @endif
</x-app-layout>
