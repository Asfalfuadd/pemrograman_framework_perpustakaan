<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-900 leading-tight">
            Tambah Kategori Buku
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-5 rounded-lg border border-gray-200">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <x-input-label for="name" :value="__('Nama Kategori')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ old('name') }}" required autofocus />
                            @error('name')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                        <div>
                            <x-input-label for="slug" :value="__('Slug (URL-friendly)')" />
                            <x-text-input id="slug" name="slug" type="text" class="mt-1 block w-full" value="{{ old('slug') }}" />
                            <p class="mt-1 text-xs text-gray-500">Kosongkan untuk otomatis dibuatkan dari nama.</p>
                            @error('slug')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end space-x-2">
                        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-1 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                            Batal
                        </a>
                        <x-primary-button>Simpan Kategori</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
