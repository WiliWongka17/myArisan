<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Ringkasan') }}
            </h2>
            <span class="text-sm bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-full font-medium border border-indigo-100 shadow-sm">
                Hari ini: {{ now()->translatedFormat('d F Y') }}
            </span>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card Total Arisan -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex items-center space-x-5 transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                    <div class="p-4 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl text-white shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Total Arisan</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalArisan }}</h3>
                    </div>
                </div>

                <!-- Card Total Peserta -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex items-center space-x-5 transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                    <div class="p-4 bg-gradient-to-br from-emerald-400 to-teal-600 rounded-xl text-white shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Total Peserta</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalPeserta }}</h3>
                    </div>
                </div>

                <!-- Card Total Dana -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex items-center space-x-5 transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                    <div class="p-4 bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl text-white shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Total Dana Terkumpul</p>
                        <h3 class="text-2xl font-bold text-gray-800">Rp. {{ number_format($totalDanaKumpul, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

            <!-- Dashboard Split Sections -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Active Arisan List -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <h3 class="font-bold text-gray-800">Arisan Aktif Terbaru</h3>
                        <a href="{{ route('arisan.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition-colors">
                            Lihat Semua &rarr;
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($activeArisans as $arisan)
                            <div class="p-6 flex items-center justify-between hover:bg-gray-50/40 transition-colors">
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ $arisan->nama_arisan }}</h4>
                                    <p class="text-xs text-gray-500 mt-1">Mulai: {{ \Carbon\Carbon::parse($arisan->tanggal_mulai)->translatedFormat('d M Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block text-xs bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-full font-medium border border-indigo-100">
                                        {{ $arisan->pesertas_count }} Peserta
                                    </span>
                                    <p class="text-sm font-bold text-gray-700 mt-1">Rp. {{ number_format($arisan->nominal_iuran, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-400">
                                <svg class="w-12 h-12 mx-auto stroke-current mb-3 text-gray-300" fill="none" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Belum ada arisan aktif.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Payments -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <h3 class="font-bold text-gray-800">Riwayat Pembayaran Terbaru</h3>
                        <a href="{{ route('pembayaran.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition-colors">
                            Lihat Semua &rarr;
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($recentPembayarans as $pembayaran)
                            <div class="p-6 flex items-center justify-between hover:bg-gray-50/40 transition-colors">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($pembayaran->peserta->nama ?? 'P', 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 text-sm">{{ $pembayaran->peserta->nama ?? 'N/A' }}</h4>
                                        <p class="text-xs text-gray-500 mt-0.5">Arisan: {{ $pembayaran->arisan->nama_arisan ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-emerald-600">+ Rp. {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-400">
                                <svg class="w-12 h-12 mx-auto stroke-current mb-3 text-gray-300" fill="none" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Belum ada riwayat pembayaran.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
