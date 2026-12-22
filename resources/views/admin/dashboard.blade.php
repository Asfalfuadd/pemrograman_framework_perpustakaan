<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    Dashboard Operasional Perpustakaan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Ringkasan koleksi buku, anggota, dan sirkulasi peminjaman aktif.
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">
                    <svg class="h-4 w-4" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                        <path d="M224,128a8,8,0,0,1-8,8H136v80a8,8,0,0,1-16,0V136H40a8,8,0,0,1,0-16h80V40a8,8,0,0,1,16,0v80h80A8,8,0,0,1,224,128Z"></path>
                    </svg>
                    Tambah Buku
                </a>
                <a href="{{ route('admin.loans.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-white border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">
                    <svg class="h-4 w-4" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                        <path d="M224,48H32a8,8,0,0,0-8,8V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A8,8,0,0,0,224,48ZM128,72a32,32,0,1,1-32,32A32,32,0,0,1,128,72ZM40,192V168.27A48,48,0,0,1,88,128a40.81,40.81,0,0,1,40,40,40.81,40.81,0,0,1,40-40,48,48,0,0,1,48,40.27V192Z"></path>
                    </svg>
                    Catat Pinjaman
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white overflow-hidden rounded-lg border border-gray-200 p-5">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-50">
                            <svg class="h-5 w-5 text-teal-600" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M208,24H72A32,32,0,0,0,40,56V224a8,8,0,0,0,8,8H192a8,8,0,0,0,0-16H56a16,16,0,0,1,16-16H208a8,8,0,0,0,8-8V32A8,8,0,0,0,208,24Zm-8,160H72a31.82,31.82,0,0,0-16,4.29V56A16,16,0,0,1,72,40H200Z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Total Judul Buku</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900">{{ $totalBooks ?? 0 }}</div>
                    <div class="mt-1 text-xs text-gray-500">Kategori: {{ $totalCategories ?? 0 }} bidang</div>
                </div>

                <div class="bg-white overflow-hidden rounded-lg border border-gray-200 p-5">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-50">
                            <svg class="h-5 w-5 text-teal-600" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M230.91,124A8,8,0,0,0,228,118.18L195.14,53.6a16,16,0,0,0-13.72-7.78H74.58a16,16,0,0,0-13.72,7.78L28,118.18A8,8,0,0,0,25.09,124a40,40,0,0,0,16.6,66.19A8,8,0,0,0,48,186.59V224a8,8,0,0,0,8,8H200a8,8,0,0,0,8-8V186.59a8,8,0,0,0,6.31,3.6,40,40,0,0,0,16.6-66.19Z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Stok Eksemplar</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900">{{ $totalStock ?? 0 }}</div>
                    <div class="mt-1 text-xs text-gray-500">Siap dipinjam di rak</div>
                </div>

                <div class="bg-white overflow-hidden rounded-lg border border-gray-200 p-5">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-teal-50">
                            <svg class="h-5 w-5 text-teal-600" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M117.25,157.92a60,60,0,1,0-66.5,0A95.83,95.83,0,0,0,3.53,195.63a8,8,0,1,0,13.4,8.74,80,80,0,0,1,134.14,0,8,8,0,0,0,13.4-8.74A95.83,95.83,0,0,0,117.25,157.92ZM40,108a44,44,0,1,1,44,44A44.05,44.05,0,0,1,40,108Zm210.14,98.7a8,8,0,0,1-11.07-2.33A79.83,79.83,0,0,0,172,168a8,8,0,0,1,0-16,44,44,0,1,0-16.34-84.87,8,8,0,1,1-5.94-14.85,60,60,0,0,1,55.53,105.64,95.83,95.83,0,0,1,47.22,37.71A8,8,0,0,1,250.14,206.7Z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Total Anggota</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900">{{ $totalMembers ?? 0 }}</div>
                    <div class="mt-1 text-xs text-gray-500">Akun terdaftar</div>
                </div>

                <div class="bg-white overflow-hidden rounded-lg border border-gray-200 p-5">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50">
                            <svg class="h-5 w-5 text-amber-600" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm40-88a8,8,0,0,1-8,8H128a8,8,0,0,1-8-8V88a8,8,0,0,1,16,0v32h24A8,8,0,0,1,168,128Z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Sedang Dipinjam</div>
                    <div class="mt-2 text-3xl font-extrabold text-amber-600">{{ $activeLoans ?? 0 }}</div>
                    <div class="mt-1 text-xs text-gray-500">Transaksi berjalan</div>
                </div>

                <div class="bg-white overflow-hidden rounded-lg border border-gray-200 p-5">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-50">
                            <svg class="h-5 w-5 text-red-600" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm-8,56a8,8,0,0,1,16,0v56a8,8,0,0,1-16,0Zm8,104a12,12,0,1,1,12-12A12,12,0,0,1,128,184Z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Melewati Jatuh Tempo</div>
                    <div class="mt-2 text-3xl font-extrabold text-red-600">{{ $overdueLoans ?? 0 }}</div>
                    <div class="mt-1 text-xs text-red-600">Perlu ditagih</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden rounded-lg border border-gray-200 p-6">
                <h3 class="text-base font-bold text-gray-900 mb-4">
                    Akses Cepat Modul Administrasi
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <a href="{{ route('admin.categories.index') }}" class="block p-4 rounded-lg border border-gray-200 hover:bg-gray-50 hover:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 transition group">
                        <div class="flex items-center gap-2 mb-2 text-teal-600 font-semibold text-sm group-hover:text-teal-700 transition">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M224,48H32a8,8,0,0,0-8,8V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A8,8,0,0,0,224,48ZM40,112H80v32H40Zm56,0H216v32H96ZM216,64V96H40V64ZM40,160H80v32H40Zm176,32H96V160H216v32Z"></path>
                            </svg>
                            Kelola Kategori
                        </div>
                        <p class="text-xs text-gray-500">Tambah, ubah, dan hapus klasifikasi buku.</p>
                    </a>
                    <a href="{{ route('admin.books.index') }}" class="block p-4 rounded-lg border border-gray-200 hover:bg-gray-50 hover:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 transition group">
                        <div class="flex items-center gap-2 mb-2 text-teal-600 font-semibold text-sm group-hover:text-teal-700 transition">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M208,24H72A32,32,0,0,0,40,56V224a8,8,0,0,0,8,8H192a8,8,0,0,0,0-16H56a16,16,0,0,1,16-16H208a8,8,0,0,0,8-8V32A8,8,0,0,0,208,24Zm-8,160H72a31.82,31.82,0,0,0-16,4.29V56A16,16,0,0,1,72,40H200Z"></path>
                            </svg>
                            Koleksi Buku
                        </div>
                        <p class="text-xs text-gray-500">Manajemen stok, ISBN, dan sampul buku.</p>
                    </a>
                    <a href="{{ route('admin.loans.index') }}" class="block p-4 rounded-lg border border-gray-200 hover:bg-gray-50 hover:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 transition group">
                        <div class="flex items-center gap-2 mb-2 text-teal-600 font-semibold text-sm group-hover:text-teal-700 transition">
                            <svg class="h-5 w-5" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                                <path d="M224,48H32a8,8,0,0,0-8,8V192a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A8,8,0,0,0,224,48ZM128,72a32,32,0,1,1-32,32A32,32,0,0,1,128,72ZM40,192V168.27A48,48,0,0,1,88,128a40.81,40.81,0,0,1,40,40,40.81,40.81,0,0,1,40-40,48,48,0,0,1,48,40.27V192Z"></path>
                            </svg>
                            Sirkulasi Pinjam
                        </div>
                        <p class="text-xs text-gray-500">Pencatatan peminjaman, pengembalian, denda.</p>
                    </a>
                </div>
            </div>

            <div class="bg-white overflow-hidden rounded-lg border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-gray-900">
                        5 Transaksi Sirkulasi Terbaru
                    </h3>
                    <a href="{{ route('admin.loans.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-600 hover:text-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 rounded">
                        Lihat Semua
                        <svg class="h-4 w-4" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                            <path d="M221.66,133.66l-72,72a8,8,0,0,1-11.32-11.32L196.69,136H40a8,8,0,0,1,0-16H196.69L138.34,61.66a8,8,0,0,1,11.32-11.32l72,72A8,8,0,0,1,221.66,133.66Z"></path>
                        </svg>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Peminjam</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Judul Buku</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Tgl Pinjam</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Jatuh Tempo</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Denda</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($recentLoans ?? [] as $loan)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $loan->user->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $loan->book->title ?? '-' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ optional($loan->loan_date)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ optional($loan->due_date)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3"><x-loan-status :loan="$loan" /></td>
                                    <td class="px-4 py-3 font-semibold text-gray-900">Rp {{ number_format($loan->fine, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data transaksi peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
