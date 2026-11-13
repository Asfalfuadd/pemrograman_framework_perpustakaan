<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Koleksi Buku</h2>
            <a href="{{ route('admin.books.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                + Tambah Buku
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md text-sm">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cover</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul / Penulis</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ISBN</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($books as $book)
                            <tr>
                                <td class="px-6 py-4">
                                    @if($book->cover)
                                        <img src="{{ asset('storage/' . $book->cover) }}" class="w-12 h-16 object-cover rounded">
                                    @else
                                        <div class="w-12 h-16 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">No cover</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900">{{ $book->title }}</div>
                                    <div class="text-xs text-gray-500">{{ $book->author }} ({{ $book->year }})</div>
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $book->category->name }}</td>
                                <td class="px-6 py-4 text-xs font-mono text-gray-600">{{ $book->isbn }}</td>
                                <td class="px-6 py-4 text-sm font-semibold {{ $book->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $book->stock }}
                                </td>
                                <td class="px-6 py-4 text-right space-x-2 text-sm">
                                    <a href="{{ route('admin.books.show', $book) }}" class="text-gray-600 hover:underline">Detail</a>
                                    <a href="{{ route('admin.books.edit', $book) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Hapus buku ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada buku.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">{{ $books->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
