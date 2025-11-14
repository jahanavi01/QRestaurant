@extends('header')

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto m-10 p-10 px-4 py-10">
        <div class=" rounded-xl p-6 shadow-sm">
            <!-- <h1 class="text-3xl font-semibold text-red-700 mb-6 text-center">Our Menu</h1> -->

            @if(!empty($menu['success']) && !empty($menu['data']))
                <div class="grid grid-cols-1 sm:grid-cols-2 p-2 lg:grid-cols-3 gap-6">
                    @foreach($menu['data'] as $item)
                        <div class="bg-white rounded-xl overflow-hidden shadow hover:shadow-lg transition">
                            <div class="h-40 w-full overflow-hidden">
                                <img src="{{ $item['image'] ?? 'https://via.placeholder.com/300x200' }}" 
                                     alt="{{ $item['name'] }}" 
                                     class="w-full h-full object-cover">
                            </div>
                            <div class="p-4">
                                <h2 class="text-lg font-semibold text-gray-800">{{ $item['name'] }}</h2>
                                <p class="text-sm text-gray-600 mt-2">{{ $item['description'] ?? 'No description available.' }}</p>
                                <div class="flex justify-between items-center mt-3">
                                    <span class="text-sm font-semibold text-red-600">₹{{ $item['price'] ?? 'N/A' }}</span>
                                    <button class="text-sm bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700 transition">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10">
                    <p class="text-gray-500">No menu items available for this restaurant.</p>
                </div>
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-red-600 text-white py-4 mt-10">
        <div class="max-w-6xl mx-auto px-4 text-center text-sm">
            © {{ date('Y') }} Restaurant Finder • All rights reserved.
        </div>
    </footer>

</body>
</html>
