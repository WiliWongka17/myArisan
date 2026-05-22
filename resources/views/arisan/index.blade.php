<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Kelompok Arisan') }}
            </h2>
            <a href="{{ route('arisan.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-sm hover:shadow-md">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Arisan
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($arisans as $arisan)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col justify-between transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <h3 class="text-lg font-bold text-gray-800 line-clamp-1">{{ $arisan->nama_arisan }}</h3>
                                @if($arisan->status === 'aktif')
                                    <span class="inline-block text-[10px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-full font-bold border border-emerald-100">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-block text-[10px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full font-bold border border-gray-200">
                                        Selesai
                                    </span>
                                @endif
                            </div>
                            
                            <p class="text-sm text-gray-500 mt-2 line-clamp-2 h-10">{{ $arisan->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                            
                            <div class="mt-6 pt-4 border-t border-gray-100 grid grid-cols-2 gap-4">
                                <div>
                                    <span class="text-[10px] text-gray-400 font-semibold block uppercase tracking-wider">Iuran per Periode</span>
                                    <span class="font-bold text-gray-700 text-sm">Rp. {{ number_format($arisan->nominal_iuran, 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="text-[10px] text-gray-400 font-semibold block uppercase tracking-wider">Mulai</span>
                                    <span class="font-semibold text-gray-700 text-xs">{{ \Carbon\Carbon::parse($arisan->tanggal_mulai)->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100 flex items-center justify-between text-xs">
                            <span class="font-medium text-gray-500">
                                {{ $arisan->pesertas_count }} Peserta Terdaftar
                            </span>
                            <div class="flex space-x-2">
                                <a href="{{ route('arisan.show', $arisan->id) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-bold transition-colors">
                                    Detail
                                </a>
                                <span class="text-gray-300">|</span>
                                <a href="{{ route('arisan.edit', $arisan->id) }}" class="inline-flex items-center text-amber-600 hover:text-amber-800 font-bold transition-colors">
                                    Edit
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center text-gray-400">
                        <svg class="w-16 h-16 mx-auto stroke-current mb-4 text-gray-300" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="text-lg font-bold text-gray-600 mb-1">Belum Ada Arisan</h3>
                        <p class="text-sm">Klik tombol "Tambah Arisan" di atas untuk membuat kelompok arisan pertama Anda.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
