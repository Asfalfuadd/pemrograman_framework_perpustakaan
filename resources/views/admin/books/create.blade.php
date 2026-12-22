<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-900 leading-tight">
            Tambah Koleksi Buku
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-5 rounded-lg border border-gray-200">
                <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <x-input-label for="title" :value="__('Judul Buku')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" value="{{ old('title') }}" required />
                            @error('title')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                        <div>
                            <x-input-label for="category_id" :value="__('Kategori')" />
                            <select name="category_id" id="category_id" required class="mt-1 block w-full rounded-md border border-gray-300 text-sm py-2 px-3 focus:border-teal-500 focus:ring-teal-500">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                        <div>
                            <x-input-label for="isbn" :value="__('ISBN')" />
                            <x-text-input id="isbn" name="isbn" type="text" class="mt-1 block w-full" value="{{ old('isbn') }}" required />
                            @error('isbn')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                        <div>
                            <x-input-label for="author" :value="__('Penulis')" />
                            <x-text-input id="author" name="author" type="text" class="mt-1 block w-full" value="{{ old('author') }}" required />
                            @error('author')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                        <div>
                            <x-input-label for="publisher" :value="__('Penerbit')" />
                            <x-text-input id="publisher" name="publisher" type="text" class="mt-1 block w-full" value="{{ old('publisher') }}" required />
                            @error('publisher')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                        <div>
                            <x-input-label for="year" :value="__('Tahun Terbit')" />
                            <x-text-input id="year" name="year" type="number" class="mt-1 block w-full" value="{{ old('year', date('Y')) }}" min="1900" max="{{ date('Y')+1 }}" required />
                            @error('year')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                        <div>
                            <x-input-label for="stock" :value="__('Jumlah Stok')" />
                            <x-text-input id="stock" name="stock" type="number" class="mt-1 block w-full" value="{{ old('stock', 1) }}" min="0" required />
                            @error('stock')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="cover" :value="__('Cover Buku')" />
                            <input type="file" id="cover" name="cover" accept="image/*" class="mt-1 block w-full text-sm text-gray-500">
                            @error('cover')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="description" :value="__('Deskripsi / Sinopsis')" />
                            <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border border-gray-300 text-sm py-2 px-3 focus:border-teal-500 focus:ring-teal-500">{{ old('description') }}</textarea>
                            @error('description')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end space-x-2">
                        <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-1 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                            Batal
                        </a>
                        <x-primary-button>Simpan Buku</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
