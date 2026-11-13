<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Sirkulasi Peminjaman & Pengembalian</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded-md text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-700 rounded-md text-sm">{{ session('error') }}</div>
            @endif

            <!-- Form Catat Pinjam -->
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="font-semibold text-gray-900 mb-4">Catat Peminjaman Baru</h3>
                <form action="{{ route('admin.loans.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-gray-700 uppercase">Anggota</label>
                        <select name="user_id" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            <option value="">Pilih Anggota</option>
                            @foreach($members as $m)
                                <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->member_code ?: 'No Code' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 uppercase">Buku Tersedia</label>
                        <select name="book_id" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            <option value="">Pilih Buku</option>
                            @foreach($books as $b)
                                <option value="{{ $b->id }}">{{ $b->title }} (Stok: {{ $b->stock }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                            Proses Peminjaman
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Riwayat Sirkulasi -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pinjam / Batas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Denda</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($loans as $loan)
                            <tr>
                                <td class="px-6 py-4 font-semibold">{{ $loan->user->name }}</td>
                                <td class="px-6 py-4">{{ $loan->book->title }}</td>
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    {{ $loan->loan_date }} s/d <span class="font-semibold text-gray-700">{{ $loan->due_date }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($loan->status === 'dipinjam')
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Dipinjam</span>
                                    @elseif($loan->status === 'dikembalikan')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Dikembalikan</span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Terlambat</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs font-mono">
                                    {{ $loan->fine > 0 ? 'Rp ' . number_format($loan->fine, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($loan->status === 'dipinjam')
                                        <form action="{{ route('admin.loans.return', $loan) }}" method="POST" onsubmit="return confirm('Proses pengembalian buku ini?')">
                                            @csrf @method('PATCH')
                                            <button class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700">Kembalikan</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada catatan transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">{{ $loans->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
