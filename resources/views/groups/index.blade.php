<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Hero Header Banner -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 p-8 text-white shadow-lg">
                <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold backdrop-blur-sm">
                            <span class="h-2 w-2 rounded-full bg-emerald-300 animate-pulse"></span>
                            Cloud Split-Bill Platform
                        </span>
                        <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">
                            Halo, {{ Auth::user()->name }}! 👋
                        </h1>
                        <p class="mt-1 text-sm sm:text-base text-indigo-100 max-w-xl">
                            Catat pengeluaran bareng, unggah bukti struk ke Cloud Storage, dan hitung pembagian patungan secara otomatis tanpa ribet.
                        </p>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md px-4 py-3 rounded-xl border border-white/20">
                        <div class="text-right">
                            <div class="text-xs text-indigo-100">Total Grup Aktif</div>
                            <div class="text-2xl font-bold">{{ $groups->count() }} Grup</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifikasi Alert -->
            @if (session('success'))
                <div class="flex items-center gap-3 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-xl shadow-sm">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="flex items-center gap-3 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-r-xl shadow-sm">
                    <svg class="w-5 h-5 text-rose-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span class="font-medium text-sm">{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- 2 Kartu Aksi: Buat Grup & Gabung Grup -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Buat Grup Baru -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 hover:shadow-md transition">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2.5 bg-indigo-100 text-indigo-600 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Buat Grup Patungan Baru</h3>
                            <p class="text-xs text-slate-500">Bikin ruang baru untuk acara, kosan, atau liburan</p>
                        </div>
                    </div>
                    <form action="{{ route('groups.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Nama Grup / Acara</label>
                            <input type="text" name="name" placeholder="Contoh: Panitia Makrab / Kosan Melati" required
                                class="w-full rounded-xl border-slate-300 text-slate-800 focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2.5 px-3.5">
                        </div>
                        <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-sm transition flex items-center justify-center gap-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Buat Grup Sekarang
                        </button>
                    </form>
                </div>

                <!-- Gabung Grup -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 hover:shadow-md transition">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2.5 bg-emerald-100 text-emerald-600 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Gabung Grup via Kode</h3>
                            <p class="text-xs text-slate-500">Masukkan 6 digit kode unik dari teman satu grupmu</p>
                        </div>
                    </div>
                    <form action="{{ route('groups.join') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Kode Undangan (6 Karakter)</label>
                            <input type="text" name="invite_code" maxlength="6" placeholder="Contoh: X9K2LP" required
                                class="w-full rounded-xl border-slate-300 uppercase font-mono tracking-widest text-slate-800 focus:border-emerald-500 focus:ring-emerald-500 text-sm py-2.5 px-3.5">
                        </div>
                        <button type="submit" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl shadow-sm transition flex items-center justify-center gap-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14"/></svg>
                            Gabung ke Grup
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Grup -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-800">Daftar Grup Anda</h3>
                    <span class="text-xs text-slate-500">Klik kartu grup untuk mencatat & melihat hitungan patungan</span>
                </div>

                @if ($groups->isEmpty())
                    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                        <div class="mx-auto w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <h4 class="text-base font-semibold text-slate-700">Belum ada grup patungan</h4>
                        <p class="text-sm text-slate-500 mt-1">Silakan buat grup baru di atas atau masukkan kode undangan dari temanmu.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($groups as $group)
                            <a href="{{ route('groups.show', $group) }}" class="group bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-indigo-300 transition flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="font-bold text-lg text-slate-800 group-hover:text-indigo-600 transition">{{ $group->name }}</h4>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">
                                            {{ $group->members_count }} Anggota
                                        </span>
                                    </div>
                                    <div class="mt-4 flex items-center justify-between bg-slate-50 px-3 py-2 rounded-xl border border-slate-100">
                                        <span class="text-xs text-slate-500">Kode Grup:</span>
                                        <span class="font-mono font-bold text-sm tracking-wider text-slate-800">{{ $group->invite_code }}</span>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-indigo-600">
                                    <span>Buka Dashboard Grup</span>
                                    <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
