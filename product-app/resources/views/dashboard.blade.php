<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            {{-- Logo Bajak Laut SVG --}}
            <img src=""
                 alt="🏴‍☠️" class="h-10 w-auto">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <!-- 🔥 Background gradasi merah ke biru -->
    <div class="py-12 bg-gradient-to-br from-red-100 via-white to-blue-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-lg overflow-hidden">
                <div class="p-6 text-gray-900">
                    <p class="text-lg font-medium text-indigo-700">🛡️ You're logged in as admin.</p>

                    {{-- Produk Terbaru --}}
                    <h3 class="text-2xl font-bold text-gray-800 mt-10 mb-6 border-b pb-2">🔥 Produk Terbaru</h3>

                    @if ($latestProducts->isEmpty())
                        <div class="text-center py-10 text-gray-500">
                            <img src="https://www.svgrepo.com/show/276264/empty-box.svg" class="h-20 mx-auto mb-4 opacity-70">
                            <p>Belum ada produk yang tersedia saat ini.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($latestProducts as $product)
                                <div class="bg-white border rounded-xl shadow-md p-5 hover:shadow-xl transition-all duration-200 flex flex-col items-center text-center">
                                    <img src="{{ $product->image_path ?: 'https://placehold.co/100x100/cccccc/ffffff?text=NoImage' }}"
                                         alt="{{ $product->name }}"
                                         class="w-24 h-24 object-cover rounded-full border-4 border-red-200 shadow mb-3">
                                    <h4 class="text-lg font-bold text-red-600">{{ $product->name }}</h4>
                                    <p class="text-gray-600 text-sm mt-1 mb-2">{{ Str::limit($product->description, 60) }}</p>
                                    <p class="text-indigo-800 font-semibold text-md mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <a href="{{ route('products.show', $product->id) }}" class="text-sm text-white bg-indigo-500 hover:bg-indigo-600 px-4 py-2 rounded-full transition">Lihat Detail</a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Tombol Semua Produk --}}
                    <div class="mt-10 text-center">
                        <a href="{{ route('products.index') }}"
                           class="inline-block bg-black hover:bg-gray-800 text-white text-lg font-semibold py-3 px-6 rounded-lg shadow-md transition">
                            🔍 Lihat Semua Produk
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
