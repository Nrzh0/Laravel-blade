<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('product.update', $product->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mt-2">
                            <x-input-label for="name" :value="__('Nama produk')" />
                            <x-text-input id="name" class="block mt-1 w-full p-2" type="name" name="name"
                                :value="$product->name" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="description" :value="__('Deskripsi')" />
                            <x-text-input id="description" class="block mt-1 w-full p-2" type="text" name="description"
                                :value="$product->description" required />
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="price" :value="__('Harga')" />
                            <x-text-input id="price" class="block mt-1 w-full p-2" type="number" name="price"
                                :value="$product->price" required />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="stock" :value="__('Stok')" />
                            <x-text-input id="stock" class="block mt-1 w-full p-2" type="number" name="stock"
                                :value="$product->stock" required />
                            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                        </div>
                        <div class="mb-2">
                            <x-input-label for="image" :value="__('Gambar Produk')" />
                            <input type="file" name="image" id="image" class="block mt-1 w-full" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />

                            @if(!empty($product->image))
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="Image Preview" class="h-32 rounded">
                        </div>
                            @endif
                        </div>
                        <x-primary-button class="mt-4">
                            {{ __('Simpan') }}
                        </x-primary-button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>