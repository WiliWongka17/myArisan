<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Direktori Peserta Arisan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            


            <!-- Split Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Column: Add Participant Form -->
                <div>
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden sticky top-6">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="font-bold text-gray-800">Tambah Peserta Baru</h3>
                            <p class="text-xs text-gray-500 mt-1">Masukkan data diri peserta yang baru.</p>
                        </div>
                        
                        <form action="{{ route('peserta.store') }}" method="POST" class="p-6 space-y-4">
                            @csrf

                            <div>
                                <x-input-label for="nama" :value="__('Nama Lengkap')" />
                                <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama')" required placeholder="Contoh: Budi Santoso" />
                                <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                            </div>

                            <div>
                                <x-input-label for="no_telepon" :value="__('No. Telepon / WhatsApp')" />
                                <x-text-input id="no_telepon" name="no_telepon" type="text" class="mt-1 block w-full" :value="old('no_telepon')" placeholder="Contoh: 08123456789" />
                                <x-input-error class="mt-2" :messages="$errors->get('no_telepon')" />
                            </div>

                            <div>
                                <x-input-label for="alamat" :value="__('Alamat Tempat Tinggal')" />
                                <textarea id="alamat" name="alamat" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Contoh: Jl. Merdeka No. 12, RT 01/RW 02">{{ old('alamat') }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
                            </div>

                            <x-primary-button class="w-full justify-center">
                                {{ __('Daftarkan Peserta') }}
                            </x-primary-button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Participants Directory -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                            <div>
                                <h3 class="font-bold text-gray-800">Daftar Anggota</h3>
                                <p class="text-xs text-gray-500 mt-1 font-medium">Total terdaftar di sistem: {{ $pesertas->count() }} orang.</p>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/30 text-gray-400 font-bold text-xs uppercase border-b border-gray-100">
                                        <th class="py-4 px-6">Nama Peserta</th>
                                        <th class="py-4 px-6">Kontak</th>
                                        <th class="py-4 px-6">Alamat</th>
                                        <th class="py-4 px-6 text-center">Grup Arisan</th>
                                        <th class="py-4 px-6 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                                    @forelse($pesertas as $p)
                                        <tr class="hover:bg-gray-50/40 transition-colors">
                                            <td class="py-4 px-6">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">
                                                        {{ strtoupper(substr($p->nama, 0, 1)) }}
                                                    </div>
                                                    <span class="font-bold text-gray-800">{{ $p->nama }}</span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6 text-gray-500 font-medium">
                                                {{ $p->no_telepon ?? '-' }}
                                            </td>
                                            <td class="py-4 px-6 text-gray-500 max-w-[200px] truncate" title="{{ $p->alamat }}">
                                                {{ $p->alamat ?? '-' }}
                                            </td>
                                            <td class="py-4 px-6 text-center">
                                                <span class="inline-block text-xs bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full font-bold border border-indigo-100">
                                                    {{ $p->arisans_count }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-6 text-right space-x-2">
                                                <a href="{{ route('peserta.edit', $p->id) }}" class="text-amber-500 hover:text-amber-700 font-bold text-xs transition-colors">
                                                    Edit
                                                </a>
                                                <span class="text-gray-300">|</span>
                                                <form action="{{ route('peserta.destroy', $p->id) }}" method="POST" class="inline-block confirm-delete" data-confirm="Apakah Anda yakin ingin menghapus peserta ini? Semua data pembayarannya juga akan dihapus.">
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
                                            <td colspan="5" class="py-12 text-center text-gray-400">
                                                <svg class="w-12 h-12 mx-auto stroke-current mb-3 text-gray-300" fill="none" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                                Belum ada peserta yang didaftarkan.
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
