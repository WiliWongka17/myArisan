<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Riwayat Transaksi Pembayaran Arisan') }}
            </h2>
            <a href="{{ route('pembayaran.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-750 active:bg-emerald-900 focus:outline-none focus:border-emerald-900 focus:ring ring-emerald-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-sm hover:shadow-md">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Catat Setoran Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            


            <!-- Filters & Summary Card -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <!-- Filter Form -->
                <form method="GET" action="{{ route('pembayaran.index') }}" class="flex flex-col sm:flex-row items-end sm:items-center gap-4 w-full md:w-auto">
                    <div class="w-full sm:w-64">
                        <x-input-label for="arisan_id" :value="__('Filter berdasarkan Arisan')" class="mb-1 text-xs" />
                        <select id="arisan_id" name="arisan_id" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="">Semua Kelompok Arisan</option>
                            @foreach($arisans as $arisan)
                                <option value="{{ $arisan->id }}" {{ request('arisan_id') == $arisan->id ? 'selected' : '' }}>
                                    {{ $arisan->nama_arisan }} (Rp. {{ number_format($arisan->nominal_iuran, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 transition-colors shadow-sm">
                            Saring
                        </button>
                        @if(request()->filled('arisan_id'))
                            <a href="{{ route('pembayaran.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-xl font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition-colors shadow-sm">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Small Stat Summary -->
                <div class="bg-emerald-50/50 border border-emerald-100 rounded-2xl p-4 flex items-center space-x-4 min-w-[250px]">
                    <div class="p-3 bg-emerald-500 rounded-xl text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-400 font-bold block uppercase tracking-wider">Total Terkumpul</span>
                        <span class="font-bold text-emerald-800 text-lg">Rp. {{ number_format($pembayarans->sum('jumlah_bayar'), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payments Ledger -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-bold text-gray-800">Catatan Setoran Masuk</h3>
                    <p class="text-xs text-gray-500 mt-1">Daftar riwayat iuran masuk yang sudah divalidasi admin.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/30 text-gray-400 font-bold text-xs uppercase border-b border-gray-100">
                                <th class="py-4 px-6">Tanggal Bayar</th>
                                <th class="py-4 px-6">Nama Peserta</th>
                                <th class="py-4 px-6">Kelompok Arisan</th>
                                <th class="py-4 px-6">Jumlah Bayar</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @forelse($pembayarans as $p)
                                <tr class="hover:bg-gray-50/40 transition-colors">
                                    <td class="py-4 px-6 text-gray-500 font-semibold">
                                        {{ \Carbon\Carbon::parse($p->tanggal_bayar)->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">
                                                {{ strtoupper(substr($p->peserta->nama ?? 'P', 0, 1)) }}
                                            </div>
                                            <span class="font-bold text-gray-800">{{ $p->peserta->nama ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-gray-700">
                                        {{ $p->arisan->nama_arisan ?? 'N/A' }}
                                    </td>
                                    <td class="py-4 px-6 font-bold text-emerald-600">
                                        + Rp. {{ number_format($p->jumlah_bayar, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($p->status_pembayaran === 'lunas')
                                            <span class="inline-block text-[10px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-full font-bold border border-emerald-100">
                                                Lunas
                                            </span>
                                        @else
                                            <span class="inline-block text-[10px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full font-bold border border-amber-100">
                                                Belum Lunas
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <form action="{{ route('pembayaran.destroy', $p->id) }}" method="POST" class="inline-block confirm-delete" data-confirm="Apakah Anda yakin ingin menghapus catatan pembayaran ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-xs transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-gray-400">
                                        <svg class="w-12 h-12 mx-auto stroke-current mb-3 text-gray-300" fill="none" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                        </svg>
                                        Belum ada catatan setoran pembayaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
