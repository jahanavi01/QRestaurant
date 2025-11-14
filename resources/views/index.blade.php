@extends('header')
    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-10">
        <div class=" rounded-xl p-6 m-10 shadow-sm">
            <!-- <h1 class="text-3xl font-semibold text-red-700 mb-6 m-10 text-center">Top Restaurants</h1> -->

            @if(!empty($res['success']) && !empty($res['data']))
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($res['data'] as $restaurant)
                        <div class="bg-white rounded-xl overflow-hidden shadow hover:shadow-lg transition">
                            <!-- Image -->
                            <div class="h-44 w-full overflow-hidden">
                                <img src="{{ $restaurant['image'] }}" 
                                     alt="{{ $restaurant['name'] }}" 
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            </div>

                            <!-- Details -->
                            <div class="p-4">
                                <h2 class="text-lg font-semibold text-gray-800">{{ $restaurant['name'] }}</h2>
                                <p class="text-sm text-gray-500">{{ $restaurant['cuisine'] }} • {{ $restaurant['location'] }}</p>

                                <p class="text-sm text-gray-600 mt-2">
                                    {{ \Illuminate\Support\Str::limit($restaurant['description'], 100) }}
                                </p>

                                <div class="flex justify-between items-center mt-3">
                                    <span class="text-sm text-gray-500">⭐ {{ $restaurant['rating'] }}</span>
                                    <span class="text-sm font-semibold text-red-600">₹{{ $restaurant['priceRange'] }}</span>
                                </div>

                                <div class="mt-4 flex gap-3">
                                    <a href="{{ route('menu', ['id' => $restaurant['id']]) }}" 
                                        class="text-sm bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700 transition">
                                        Order Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10">
                    <p class="text-gray-500">No restaurants available right now.</p>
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

