<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-stone-900 leading-tight">Kartu Rencana Studi (KRS)</h2>
            <a href="{{ route('mahasiswa.krs.pdf') }}" class="inline-flex items-center gap-2 bg-rose-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-rose-700 shadow-md shadow-rose-600/15 transition-all transform hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export PDF
            </a>
        </div>
    </x-slot>

    <div class="py-6 space-y-6">
        <!-- Kartu Informasi Mahasiswa -->
        @php
            $mhsInfo = auth()->user()->mahasiswa;
            $dosenNama = $mhsInfo && $mhsInfo->dosenWali ? $mhsInfo->dosenWali->nama : 'Belum ditentukan';
            $kelas = $mhsInfo ? $mhsInfo->kelas : '-';
            $angkatan = $mhsInfo ? $mhsInfo->angkatan : '-';
            $sksLimit = 24;
            $percentage = min(100, ($totalSks / $sksLimit) * 100);
        @endphp

        <div class="bg-white rounded-2xl border border-stone-150 p-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <!-- Data Diri -->
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-amber-500 flex items-center justify-center text-stone-950 text-2xl font-bold shadow-md shadow-amber-500/10">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-stone-900">{{ auth()->user()->name }}</h3>
                        <p class="text-sm font-semibold text-amber-600 mt-0.5">NPM: {{ auth()->user()->npm }}</p>
                        <div class="flex items-center gap-3 mt-1.5 text-xs text-stone-500">
                            <span class="bg-stone-100 px-2.5 py-1 rounded-full font-medium">Kelas: {{ $kelas }}</span>
                            <span class="bg-stone-100 px-2.5 py-1 rounded-full font-medium">Angkatan: {{ $angkatan }}</span>
                        </div>
                    </div>
                </div>

                <!-- Pembatas di Mobile -->
                <div class="block lg:hidden border-t border-stone-100"></div>

                <!-- Akademik & SKS -->
                <div class="flex-1 max-w-md lg:ml-auto">
                    <div class="flex justify-between items-center mb-1 text-xs text-stone-500">
                        <span class="font-medium">Dosen Wali: <strong class="text-stone-800">{{ $dosenNama }}</strong></span>
                        <span class="font-semibold text-stone-700">{{ $totalSks }} / {{ $sksLimit }} SKS</span>
                    </div>
                    <!-- Progress Bar -->
                    <div class="w-full bg-stone-100 rounded-full h-3.5 overflow-hidden border border-stone-200/50">
                        <div class="bg-gradient-to-r from-amber-400 to-amber-500 h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                    </div>
                    <p class="text-[10px] text-stone-400 mt-1.5 text-right">Batas maksimal pengambilan: 24 SKS</p>
                </div>
            </div>
        </div>

        <!-- Layout Grid Asimetris -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <!-- Kolom Kiri: Form Ambil Mata Kuliah -->
            <div class="bg-white rounded-2xl border border-stone-150 p-6 shadow-sm space-y-4 lg:col-span-1">
                <div>
                    <h3 class="font-bold text-stone-900 text-lg">Ambil Mata Kuliah</h3>
                    <p class="text-xs text-stone-400 mt-0.5">Pilih mata kuliah yang ingin Anda daftarkan ke KRS.</p>
                </div>

                @if(session("error"))
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3.5 rounded-xl flex gap-2">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session("error") }}</span>
                    </div>
                @endif
                @if(session("success"))
                    <div class="bg-green-50 border border-green-200 text-green-700 text-sm p-3.5 rounded-xl flex gap-2">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session("success") }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('mahasiswa.krs.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-2">Mata Kuliah Tersedia</label>
                        <select name="kode_matakuliah" class="block w-full rounded-xl border-stone-200 bg-stone-50/50 shadow-sm focus:border-amber-500 focus:ring-amber-500 transition-all duration-200 text-sm py-2.5" required>
                            <option value="">Pilih Mata Kuliah...</option>
                            @foreach($matakuliahs as $mk)
                                @if(!in_array($mk->kode_matakuliah, $taken))
                                    <option value="{{ $mk->kode_matakuliah }}">
                                        {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-amber-500 hover:bg-amber-600 text-stone-950 font-bold px-4 py-3 rounded-xl transition-all shadow-md shadow-amber-500/10 text-sm transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Tambah ke KRS
                    </button>
                </form>
            </div>
            
            <!-- Kolom Kanan: Daftar KRS Diambil (Lebih Lebar) -->
            <div class="bg-white rounded-2xl border border-stone-150 shadow-sm overflow-hidden lg:col-span-2">
                <div class="p-6 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-stone-900 text-lg">Mata Kuliah Diambil</h3>
                        <p class="text-xs text-stone-400 mt-0.5">Daftar mata kuliah yang telah disetujui dalam rencana studi Anda.</p>
                    </div>
                    <span class="bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $krs->count() }} Mata Kuliah
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-stone-50 border-b border-stone-150">
                                <th class="px-6 py-4 text-stone-500 font-semibold text-xs uppercase tracking-wider text-center w-28">Kode MK</th>
                                <th class="px-6 py-4 text-stone-500 font-semibold text-xs uppercase tracking-wider">Nama Mata Kuliah</th>
                                <th class="px-6 py-4 text-stone-500 font-semibold text-xs uppercase tracking-wider text-center w-24">SKS</th>
                                <th class="px-6 py-4 text-stone-500 font-semibold text-xs uppercase tracking-wider text-center w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse($krs as $k)
                                <tr class="hover:bg-stone-50/50 transition-colors">
                                    <td class="px-6 py-4 text-center font-semibold text-stone-600 text-sm">{{ $k->matakuliah->kode_matakuliah }}</td>
                                    <td class="px-6 py-4 text-stone-900 font-medium text-sm">{{ $k->matakuliah->nama_matakuliah }}</td>
                                    <td class="px-6 py-4 text-center text-stone-700 font-semibold text-sm">{{ $k->matakuliah->sks }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <form action="{{ route('mahasiswa.krs.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan mata kuliah {{ $k->matakuliah->nama_matakuliah }}?');">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1.5 text-xs text-rose-600 font-bold hover:text-rose-800 transition-colors bg-rose-50 hover:bg-rose-100/70 px-3 py-1.5 rounded-lg border border-rose-100">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Drop
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center text-stone-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 text-stone-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            <p class="text-sm font-semibold text-stone-700">KRS Kosong</p>
                                            <p class="text-xs text-stone-400 mt-0.5">Anda belum mendaftarkan mata kuliah apa pun.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($krs->isNotEmpty())
                            <tfoot>
                                <tr class="bg-stone-50/70 border-t border-stone-150 font-bold">
                                    <td colspan="2" class="px-6 py-4 text-right text-stone-500 text-xs uppercase tracking-wider">Total Beban SKS:</td>
                                    <td class="px-6 py-4 text-center text-stone-900 text-base">{{ $totalSks }} SKS</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
