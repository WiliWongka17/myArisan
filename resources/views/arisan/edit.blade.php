<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Kelompok Arisan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-bold text-gray-850">Edit Informasi Kelompok Arisan</h3>
                    <p class="text-xs text-gray-500 mt-1">Ubah data kelompok arisan "{{ $arisan->nama_arisan }}".</p>
                </div>
                
                <form action="{{ route('arisan.update', $arisan->id) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="nama_arisan" :value="__('Nama Arisan')" />
                        <x-text-input id="nama_arisan" name="nama_arisan" type="text" class="mt-1 block w-full" :value="old('nama_arisan', $arisan->nama_arisan)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('nama_arisan')" />
                    </div>

                    <div>
                        <x-input-label for="deskripsi" :value="__('Deskripsi')" />
                        <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('deskripsi', $arisan->deskripsi) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="nominal_iuran" :value="__('Nominal Iuran (Rp.)')" />
                            <x-text-input id="nominal_iuran" name="nominal_iuran" type="number" min="0" class="mt-1 block w-full" :value="old('nominal_iuran', $arisan->nominal_iuran)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nominal_iuran')" />
                        </div>

                        <div>
                            <x-input-label for="tanggal_mulai" :value="__('Tanggal Mulai')" />
                            <x-text-input id="tanggal_mulai" name="tanggal_mulai" type="date" class="mt-1 block w-full" :value="old('tanggal_mulai', $arisan->tanggal_mulai)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tanggal_mulai')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="aktif" {{ old('status', $arisan->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ old('status', $arisan->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status')" />
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <!-- Delete Button (separate form) -->
                        <div>
                            <button type="button" onclick="Swal.fire({
                                title: 'Konfirmasi',
                                text: 'Apakah Anda yakin ingin menghapus kelompok arisan ini? Semua data terkait termasuk pembayaran juga akan terhapus.',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#ef4444',
                                cancelButtonColor: '#6b7280',
                                confirmButtonText: 'Ya, Hapus!',
                                cancelButtonText: 'Batal'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    document.getElementById('delete-arisan-form').submit();
                                }
                            })" class="inline-flex items-center text-xs font-semibold text-red-600 hover:text-red-800 transition-colors uppercase tracking-widest">
                                Hapus Kelompok Arisan
                            </button>
                        </div>

                        <div class="flex space-x-3">
                            <a href="{{ route('arisan.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-xl font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                Batal
                            </a>
                            <x-primary-button>
                                {{ __('Perbarui Arisan') }}
                            </x-primary-button>
                        </div>
                    </div>
                </form>

                <!-- Hidden Delete Form -->
                <form id="delete-arisan-form" action="{{ route('arisan.destroy', $arisan->id) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
