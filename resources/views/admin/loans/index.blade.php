<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-900 leading-tight">
            Sirkulasi Peminjaman & Pengembalian
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm font-medium flex items-center gap-2">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.714a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Form Catat Pinjam -->
            <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
                <h3 class="font-semibold text-gray-900 mb-4">Catat Peminjaman Baru</h3>
                <form action="{{ route('admin.loans.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf
                    <div>
                        <x-input-label for="user_id" :value="__('Anggota')" />
                        <select name="user_id" id="user_id" required class="mt-1 block w-full rounded-lg border border-gray-300 text-sm py-2 px-3 focus:border-teal-600 focus:ring-2 focus:ring-teal-600 focus:ring-offset-1">
                            <option value="">Pilih Anggota</option>
                            @foreach($members as $m)
                                <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->member_code ?: 'No Code' }})</option>
                            @endforeach
                        </select>
                        @error('user_id')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                    </div>
                    <div>
                        <x-input-label for="book_id" :value="__('Buku Tersedia')" />
                        <select name="book_id" id="book_id" required class="mt-1 block w-full rounded-lg border border-gray-300 text-sm py-2 px-3 focus:border-teal-600 focus:ring-2 focus:ring-teal-600 focus:ring-offset-1">
                            <option value="">Pilih Buku</option>
                            @foreach($books as $b)
                                <option value="{{ $b->id }}">{{ $b->title }} (Stok: {{ $b->stock }})</option>
                            @endforeach
                        </select>
                        @error('book_id')<x-input-error :messages="[$message]" class="mt-1" />@enderror
                    </div>
                    <div class="flex items-end">
                        <x-primary-button>Proses Peminjaman</x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Tabel Riwayat Sirkulasi -->
            <div class="bg-white overflow-hidden rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam / Batas</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Denda</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($loans as $loan)
                            <tr>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $loan->user->name }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $loan->book->title }}</td>
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ $loan->loan_date }} s/d <span class="font-semibold text-gray-700">{{ $loan->due_date }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <x-loan-status :loan="$loan" />
                                </td>
                                <td class="px-6 py-4 text-xs font-mono text-right">
                                    {{ $loan->fine > 0 ? 'Rp ' . number_format($loan->fine, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($loan->status === 'dipinjam')
                                        <form action="{{ route('admin.loans.return', $loan) }}" method="POST" onsubmit="return confirm('Proses pengembalian buku ini?')">
                                            @csrf @method('PATCH')
                                            <button class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                                                Kembalikan
                                                <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M5.5 5.5A.75.75 0 015 4v4a.75.75 0 011.5 0 .75.75 0 010 1.5.75.75 0 01-1.5 0V7a.75.75 0 01-.75-.25zm7 0a.75.75 0 01-.75.4v3.254a.75.75 0 01-1.5 0V5.9a.75.75 0 01-.25-.4 10 10 0 00-.25-.278V4.25a.75.75 0 01.75-.75h2.5a.75.75 0 01.5 1.487l-.5 4.5a.75.75 0 01-1.5 0l-.5-4.5a.75.75 0 01-.25-.568v-.01zm-.529 8.744c.58-1.72 2.27-2.951 4.279-2.951 2.01 0 3.7 1.231 4.28 2.951l.5 4.5a.75.75 0 01-.75.855H6.5a.75.75 0 01-.75-.855l.5-4.5zM5.47 8.477l.5-4.5A.75.75 0 015.987 4H10l.012 0c.735 0 1.44.235 2.03.678l-.499 4.492c-.213-.01-.427-.017-.641-.017-2.01 0-3.7 1.231-4.28 2.951l-.5-4.5a.75.75 0 01-.75-.855z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada catatan transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-gray-200">{{ $loans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
