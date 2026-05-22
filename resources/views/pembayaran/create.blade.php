<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catat Setoran Iuran Arisan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-bold text-gray-850">Formulir Kasir / Pencatatan Iuran</h3>
                    <p class="text-xs text-gray-500 mt-1">Pilih kelompok arisan untuk memuat anggota terdaftarnya secara otomatis.</p>
                </div>
                
                <form action="{{ route('pembayaran.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <!-- Select Arisan -->
                    <div>
                        <x-input-label for="arisan_select" :value="__('Kelompok Arisan')" />
                        <select id="arisan_select" name="arisan_id" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="" disabled selected>-- Pilih Kelompok Arisan --</option>
                            @foreach($arisans as $arisan)
                                <option value="{{ $arisan->id }}" data-nominal="{{ $arisan->nominal_iuran }}">
                                    {{ $arisan->nama_arisan }} (Rp. {{ number_format($arisan->nominal_iuran, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('arisan_id')" />
                    </div>

                    <!-- Select Peserta (Enrolled in selected Arisan) -->
                    <div>
                        <x-input-label for="peserta_select" :value="__('Nama Peserta Setoran')" />
                        <select id="peserta_select" name="peserta_id" required disabled class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm bg-gray-50 text-gray-500 cursor-not-allowed">
                            <option value="" disabled selected>-- Pilih Kelompok Arisan Dahulu --</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('peserta_id')" />
                        <p id="peserta_help_text" class="text-xs text-amber-600 font-medium mt-2 hidden">
                            Grup arisan ini belum memiliki anggota. <a href="" id="arisan_link" class="underline font-bold hover:text-amber-800">Daftarkan peserta ke arisan ini terlebih dahulu &rarr;</a>
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nominal Bayar (Auto pre-filled) -->
                        <div>
                            <x-input-label for="jumlah_bayar" :value="__('Jumlah Setoran (Rp.)')" />
                            <x-text-input id="jumlah_bayar" name="jumlah_bayar" type="number" min="0" required class="mt-1 block w-full" placeholder="0" />
                            <x-input-error class="mt-2" :messages="$errors->get('jumlah_bayar')" />
                        </div>

                        <!-- Tanggal Setoran -->
                        <div>
                            <x-input-label for="tanggal_bayar" :value="__('Tanggal Setoran')" />
                            <x-text-input id="tanggal_bayar" name="tanggal_bayar" type="date" required class="mt-1 block w-full" :value="old('tanggal_bayar', date('Y-m-d'))" />
                            <x-input-error class="mt-2" :messages="$errors->get('tanggal_bayar')" />
                        </div>
                    </div>

                    <!-- Status Pembayaran -->
                    <div>
                        <x-input-label for="status_pembayaran" :value="__('Status Pembayaran')" />
                        <select id="status_pembayaran" name="status_pembayaran" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="lunas" {{ old('status_pembayaran') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="belum_lunas" {{ old('status_pembayaran') === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas (Panjar/Cicilan)</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status_pembayaran')" />
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('pembayaran.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-xl font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                            Batal
                        </a>
                        <x-primary-button id="submit_button">
                            {{ __('Simpan Pembayaran') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Client-side Interactive Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Read serialized data passed from controller
            const arisans = @json($arisans);
            
            const arisanSelect = document.getElementById('arisan_select');
            const pesertaSelect = document.getElementById('peserta_select');
            const jumlahBayar = document.getElementById('jumlah_bayar');
            const helpText = document.getElementById('peserta_help_text');
            const arisanLink = document.getElementById('arisan_link');

            arisanSelect.addEventListener('change', function() {
                const selectedArisanId = parseInt(this.value);
                const selectedOption = this.options[this.selectedIndex];
                
                // Prefill contribution amount
                const nominal = selectedOption.getAttribute('data-nominal');
                jumlahBayar.value = nominal || 0;

                // Find arisan in dataset
                const arisan = arisans.find(a => a.id === selectedArisanId);
                
                // Clear participants select dropdown
                pesertaSelect.innerHTML = '';

                if (arisan && arisan.pesertas && arisan.pesertas.length > 0) {
                    // Enable participants select dropdown
                    pesertaSelect.disabled = false;
                    pesertaSelect.classList.remove('bg-gray-50', 'text-gray-500', 'cursor-not-allowed');
                    pesertaSelect.classList.add('bg-white');
                    helpText.classList.add('hidden');

                    // Add default selection placeholder
                    const defaultOpt = document.createElement('option');
                    defaultOpt.value = '';
                    defaultOpt.disabled = true;
                    defaultOpt.selected = true;
                    defaultOpt.textContent = '-- Pilih Peserta Kelompok --';
                    pesertaSelect.appendChild(defaultOpt);

                    // Append actual participants enrolled
                    arisan.pesertas.forEach(peserta => {
                        const opt = document.createElement('option');
                        opt.value = peserta.id;
                        opt.textContent = `${peserta.nama} (${peserta.no_telepon || 'No Kontak Kosong'})`;
                        pesertaSelect.appendChild(opt);
                    });
                } else {
                    // Disable and show helpful prompt
                    pesertaSelect.disabled = true;
                    pesertaSelect.classList.add('bg-gray-50', 'text-gray-500', 'cursor-not-allowed');
                    pesertaSelect.classList.remove('bg-white');
                    
                    const emptyOpt = document.createElement('option');
                    emptyOpt.value = '';
                    emptyOpt.disabled = true;
                    emptyOpt.selected = true;
                    emptyOpt.textContent = '-- Tidak Ada Peserta Terdaftar --';
                    pesertaSelect.appendChild(emptyOpt);

                    if (selectedArisanId) {
                        helpText.classList.remove('hidden');
                        arisanLink.href = `/arisan/${selectedArisanId}`;
                    } else {
                        helpText.classList.add('hidden');
                    }
                }
            });
        });
    </script>
</x-app-layout>
