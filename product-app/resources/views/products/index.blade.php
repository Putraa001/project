{{-- resources/views/products/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Produk') }}
        </h2>
    </x-slot>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div id="flashSuccess" class="container mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg transition-opacity duration-500" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="container mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg" role="alert">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Main Content --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Daftar Produk</h2>

                    {{-- Search --}}
                    <div class="mb-4 flex items-center justify-between gap-4">
                        <input type="text" id="searchInput" placeholder="Cari produk..." class="w-full sm:w-1/2 input-field focus:ring-indigo-500">
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto rounded-lg shadow">
                        <table class="min-w-full bg-white border-collapse">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase">ID Produk</th>
                                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase">Nama Produk</th>
                                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase">Deskripsi</th>
                                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase">Harga</th>
                                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase">Stok</th>
                                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase">Gambar</th>
                                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-700 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="productTableBody" class="divide-y divide-gray-200">
                                @forelse ($products as $product)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4">{{ $product->id }}</td>
                                        <td class="py-3 px-4">{{ $product->name }}</td>
                                        <td class="py-3 px-4">{{ Str::limit($product->description, 50) }}</td>
                                        <td class="py-3 px-4">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                        <td class="py-3 px-4">{{ $product->stock }}</td>
                                        <td class="py-3 px-4">
                                            <img src="{{ $product->image_path ?: 'https://placehold.co/50x50/cccccc/ffffff?text=NoImage' }}" class="w-12 h-12 object-cover rounded-md">
                                        </td>
                                        <td class="py-3 px-4 flex flex-col md:flex-row gap-2">
                                            <button class="btn-primary text-sm edit-btn" data-id="{{ $product->id }}">Edit</button>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn-danger text-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-10 text-gray-500">
                                            <img src="https://www.svgrepo.com/show/276264/empty-box.svg" class="h-20 mx-auto opacity-60 mb-2">
                                            <p class="text-lg font-semibold">Belum ada produk</p>
                                            <p class="text-sm text-gray-400">Klik tombol "+" untuk menambahkan produk.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Floating Add Button --}}
    <button id="addProductBtn" class="fixed bottom-8 right-8 bg-red-600 hover:bg-red-700 text-white p-4 rounded-full shadow-xl focus:outline-none transition">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>


    {{-- Modal --}}
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h3 id="modalTitle" class="text-xl font-semibold text-gray-800 mb-4 text-center">Tambah Produk Baru</h3>
            <form id="productForm" class="space-y-5" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="formMethodField" value="POST">

                <div>
                    <label for="productName">Nama Produk</label>
                    <input type="text" id="productName" name="name" class="input-field" required>
                    <p id="productNameError" class="text-red-500 text-xs mt-1 hidden">Nama produk tidak boleh kosong.</p>
                </div>

                <div>
                    <label for="productDescription">Deskripsi</label>
                    <textarea id="productDescription" name="description" rows="3" class="input-field"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="productPrice">Harga (Rp)</label>
                        <input type="number" id="productPrice" name="price" class="input-field" required>
                        <p id="productPriceError" class="text-red-500 text-xs mt-1 hidden">Harga harus angka positif.</p>
                    </div>
                    <div>
                        <label for="productStock">Stok</label>
                        <input type="number" id="productStock" name="stock" class="input-field" required>
                        <p id="productStockError" class="text-red-500 text-xs mt-1 hidden">Stok harus angka positif.</p>
                    </div>
                </div>

                <div>
                    <label for="productImage">Gambar Produk</label>
                    <input type="file" id="productImage" name="image" class="input-field" accept="image/*">
                    <p id="productImageError" class="text-red-500 text-xs mt-1 hidden">Wajib upload gambar.</p>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t">
                    <button type="button" id="cancelFormBtn" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary relative">
                        <span id="submitSpinner" class="hidden absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Styles & Script --}}
    <style>
        .btn-primary, .btn-secondary, .btn-danger {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
        }
        .btn-primary { background-color: #4f46e5; color: white; }
        .btn-secondary { background-color: #6b7280; color: white; }
        .btn-danger { background-color: #ef4444; color: white; }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #fff;
            padding: 2rem;
            border-radius: 0.75rem;
            width: 90%;
            max-width: 600px;
            animation: fadeIn 0.3s ease-out;
            position: relative;
        }

        .close-button {
            position: absolute;
            top: 1rem;
            right: 1.25rem;
            font-size: 1.5rem;
            color: #888;
            cursor: pointer;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
        const productModal = document.getElementById('productModal');
        const productForm = document.getElementById('productForm');
        const productImageInput = document.getElementById('productImage');
        const submitSpinner = document.getElementById('submitSpinner');
        let currentProductId = null;

        document.getElementById('addProductBtn').addEventListener('click', () => {
            productForm.reset();
            currentProductId = null;
            productForm.action = `/products`;
            document.getElementById('formMethodField').value = 'POST';
            document.getElementById('modalTitle').textContent = 'Tambah Produk Baru';
            productImageInput.required = true;
            productModal.style.display = 'flex';
        });

        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = e.target.dataset.id;
                const row = e.target.closest('tr');
                const cells = row.children;

                productForm.action = `/products/${id}`;
                document.getElementById('formMethodField').value = 'PUT';
                document.getElementById('modalTitle').textContent = 'Edit Produk';

                productForm.name.value = cells[1].textContent;
                productForm.description.value = cells[2].textContent;
                productForm.price.value = cells[3].textContent.replace(/[^\d]/g, '');
                productForm.stock.value = cells[4].textContent;
                productImageInput.required = false;

                currentProductId = id;
                productModal.style.display = 'flex';
            });
        });

        document.querySelector('.close-button').addEventListener('click', () => productModal.style.display = 'none');
        document.getElementById('cancelFormBtn').addEventListener('click', () => productModal.style.display = 'none');
        window.addEventListener('click', e => { if (e.target === productModal) productModal.style.display = 'none'; });

        productForm.addEventListener('submit', (e) => {
            submitSpinner.classList.remove('hidden');
        });

        // Auto-dismiss flash success
        setTimeout(() => {
            const flash = document.getElementById('flashSuccess');
            if (flash) flash.classList.add('opacity-0');
        }, 4000);

        // Debounced search
        let debounceTimeout;
        const searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimeout);
            debounceTimeout = setTimeout(() => {
                const term = searchInput.value.trim();
                window.location.href = `/products?search=${encodeURIComponent(term)}`;
            }, 500);
        });
    </script>
</x-app-layout>
