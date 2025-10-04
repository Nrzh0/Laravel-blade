<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="/product/create" class="block mb-2">
                        <x-primary-button>Tambah Produk</x-primary-button>
                    </a>

                    <table class=w-full>
                        <thead class="bg-gray-100">
                            <tr>
                                <td class="p-3">No</td>
                                <td class="p-3">Gambar</td>
                                <td class="p-3">Nama Produk</td>
                                <td class="p-3">Deskripsi</td>
                                <td class="p-3">Harga</td>
                                <td class="p-3">Stok</td>
                                <td class="p-3">Aksi</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $p)
                                <tr class="border-b">
                                    <td class="p-3">{{ $loop->iteration }}</td>
                                    <td class="p-3">
                                        @if($p->image)
                                            <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->name }}" class="w-16 h-16 object-cover rounded">
                                    @endif
                                        </td>

                                    <td class="p-3">{{ $p->name }}</td>
                                    <td class="p-3">{{ $p->description }}</td>
                                    <td class="p-3">{{ $p->price }}</td>
                                    <td class="p-3">{{ $p->stock }}</td>
                                    <td class="p-3">
                                        <a href="{{ route('product.edit', $p->id) }}">
                                        <x-secondary-button>Edit</x-secondary-button>
                                        </a> 
                                        <form method="post" action="{{ route('product.destroy', $p->id) }}" class="inline ml-1">    
                                            @csrf
                                            @method('DELETE')
                                            <x-danger-button onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</x-danger-button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <footer class="bg-white">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-gray-500 text-sm">
                &copy; 2025 Toko Online. All rights reserved.
            </p>
        </div>
</x-app-layout>