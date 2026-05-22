<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Kelompok Arisan: {{ $arisan->nama_arisan }}
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('arisan.edit', $arisan->id) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-xl font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Edit Arisan
                </a>
                <a href="{{ route('arisan.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            


            <!-- Main Layout Split -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left: Arisan Info & Enrolment Form -->
                <div class="space-y-8">
                    <!-- Info Card -->
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="font-bold text-gray-800">Informasi Arisan</h3>
                        </div>
                        <div class="p-6 space-y-4 text-sm">
                            <div>
                                <span class="text-xs text-gray-400 font-semibold block uppercase">Nama Kelompok</span>
                                <span class="font-bold text-gray-800 text-base">{{ $arisan->nama_arisan }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-400 font-semibold block uppercase">Deskripsi</span>
                                <p class="text-gray-600 mt-0.5">{{ $arisan->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4 pt-2">
                                <div>
                                    <span class="text-xs text-gray-400 font-semibold block uppercase">Nominal Iuran</span>
                                    <span class="font-bold text-gray-850">Rp. {{ number_format($arisan->nominal_iuran, 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="text-xs text-gray-400 font-semibold block uppercase">Status</span>
                                    @if($arisan->status === 'aktif')
                                        <span class="inline-block text-[10px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-full font-bold border border-emerald-100 mt-0.5">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-block text-[10px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full font-bold border border-gray-200 mt-0.5">
                                            Selesai
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="pt-2">
                                <span class="text-xs text-gray-400 font-semibold block uppercase">Tanggal Mulai</span>
                                <span class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($arisan->tanggal_mulai)->translatedFormat('l, d F Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Enrolment Form -->
                    @if($arisan->status === 'aktif')
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                                <h3 class="font-bold text-gray-800">Daftarkan Anggota Baru</h3>
                                <p class="text-xs text-gray-500 mt-1">Tambahkan peserta terdaftar ke kelompok arisan ini.</p>
                            </div>
                            <form action="{{ route('arisan.peserta.add', $arisan->id) }}" method="POST" class="p-6 space-y-4">
                                @csrf
                                <div>
                                    <x-input-label for="peserta_id" :value="__('Pilih Peserta')" />
                                    <select id="peserta_id" name="peserta_id" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="" disabled selected>-- Pilih Peserta --</option>
                                        @foreach($availablePesertas as $peserta)
                                            <option value="{{ $peserta->id }}">{{ $peserta->nama }} ({{ $peserta->no_telepon ?? 'No Telp Kosong' }})</option>
                                        @endforeach
                                    </select>
                                    <x-input-error class="mt-2" :messages="$errors->get('peserta_id')" />
                                </div>

                                @if($availablePesertas->isEmpty())
                                    <p class="text-xs text-amber-600 font-medium bg-amber-50 border border-amber-100 p-2.5 rounded-lg">
                                        Semua peserta yang terdaftar di sistem sudah menjadi anggota arisan ini. <a href="{{ route('peserta.index') }}" class="underline font-bold text-amber-700 hover:text-amber-800">Tambah peserta baru &rarr;</a>
                                    </p>
                                @endif

                                <x-primary-button class="w-full justify-center" :disabled="$availablePesertas->isEmpty()">
                                    {{ __('Tambahkan ke Arisan') }}
                                </x-primary-button>
                            </form>
                        </div>
                    @endif
                </div>

                <!-- Right: Members List & Payments History -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Members Section -->
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                            <div>
                                <h3 class="font-bold text-gray-800">Peserta Kelompok Arisan</h3>
                                <p class="text-xs text-gray-500 mt-1">Daftar semua peserta yang tergabung di kelompok arisan ini.</p>
                            </div>
                            <span class="text-sm bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full font-semibold border border-indigo-100">
                                {{ $arisan->pesertas->count() }} Anggota
                            </span>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/30 text-gray-400 font-bold text-xs uppercase border-b border-gray-100">
                                        <th class="py-4 px-6">Nama Peserta</th>
                                        <th class="py-4 px-6">No. Telepon</th>
                                        <th class="py-4 px-6">Alamat</th>
                                        @if($arisan->status === 'aktif')
                                            <th class="py-4 px-6 text-right">Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                                    @forelse($arisan->pesertas as $peserta)
                                        <tr class="hover:bg-gray-50/40 transition-colors">
                                            <td class="py-4 px-6 font-bold text-gray-800">{{ $peserta->nama }}</td>
                                            <td class="py-4 px-6 text-gray-500">{{ $peserta->no_telepon ?? '-' }}</td>
                                            <td class="py-4 px-6 text-gray-500 max-w-[200px] truncate">{{ $peserta->alamat ?? '-' }}</td>
                                            @if($arisan->status === 'aktif')
                                                <td class="py-4 px-6 text-right">
                                                    <form action="{{ route('arisan.peserta.remove', [$arisan->id, $peserta->id]) }}" method="POST" class="inline-block confirm-delete" data-confirm="Apakah Anda yakin ingin mengeluarkan peserta ini dari kelompok arisan?" data-confirm-text="Ya, Keluarkan!">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-xs">
                                                            Keluarkan
                                                        </button>
                                                    </form>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-8 text-center text-gray-400">
                                                Belum ada peserta yang didaftarkan ke kelompok arisan ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payments History Section -->
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                            <div>
                                <h3 class="font-bold text-gray-800">Riwayat Pembayaran Kelompok</h3>
                                <p class="text-xs text-gray-500 mt-1">Daftar setoran iuran yang dilakukan oleh anggota kelompok.</p>
                            </div>
                            <span class="text-sm bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full font-semibold border border-emerald-100">
                                Rp. {{ number_format($arisan->pembayarans->sum('jumlah_bayar'), 0, ',', '.') }} Terkumpul
                            </span>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/30 text-gray-400 font-bold text-xs uppercase border-b border-gray-100">
                                        <th class="py-4 px-6">Tanggal</th>
                                        <th class="py-4 px-6">Nama Peserta</th>
                                        <th class="py-4 px-6">Nominal Bayar</th>
                                        <th class="py-4 px-6">Status</th>
                                        <th class="py-4 px-6 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                                    @forelse($arisan->pembayarans as $pembayaran)
                                        <tr class="hover:bg-gray-50/40 transition-colors">
                                            <td class="py-4 px-6 text-gray-500 font-medium">{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->translatedFormat('d M Y') }}</td>
                                            <td class="py-4 px-6 font-bold text-gray-800">{{ $pembayaran->peserta->nama ?? 'N/A' }}</td>
                                            <td class="py-4 px-6 font-bold text-gray-800">Rp. {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                                            <td class="py-4 px-6">
                                                @if($pembayaran->status_pembayaran === 'lunas')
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
                                                <form action="{{ route('pembayaran.destroy', $pembayaran->id) }}" method="POST" class="inline-block confirm-delete" data-confirm="Apakah Anda yakin ingin menghapus catatan pembayaran ini?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold text-xs">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-8 text-center text-gray-400">
                                                Belum ada transaksi pembayaran untuk arisan ini. <a href="{{ route('pembayaran.create') }}" class="underline font-bold text-indigo-600 hover:text-indigo-800">Catat pembayaran &rarr;</a>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
