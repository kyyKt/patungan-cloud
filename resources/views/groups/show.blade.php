<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Top Navigation & Group Banner -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <a href="{{ route('groups.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800 mb-2">
                        &larr; Kembali ke Daftar Grup
                    </a>
                    <h1 class="text-2xl font-extrabold text-slate-800">{{ $group->name }}</h1>
                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <span class="text-xs text-slate-500">Anggota:</span>
                        @foreach ($group->members as $m)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                <span class="w-4 h-4 rounded-full bg-indigo-600 text-white text-[10px] flex items-center justify-center font-bold">
                                    {{ strtoupper(substr($m->name, 0, 1)) }}
                                </span>
                                {{ $m->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
                <div class="bg-indigo-50 border border-indigo-100 px-4 py-3 rounded-xl text-center sm:text-right">
                    <div class="text-[11px] uppercase tracking-wider font-semibold text-indigo-500">Kode Undangan</div>
                    <div class="font-mono text-xl font-extrabold tracking-widest text-indigo-700">{{ $group->invite_code }}</div>
                </div>
            </div>

            @if (session('success'))
                <div class="flex items-center gap-3 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-xl shadow-sm">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <!-- 3 Kartu Statistik Utama -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center gap-4">
                    <div class="p-3 bg-blue-100 text-blue-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500">Total Pengeluaran</div>
                        <div class="text-xl font-extrabold text-slate-800">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center gap-4">
                    <div class="p-3 bg-purple-100 text-purple-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500">Jumlah Anggota</div>
                        <div class="text-xl font-extrabold text-slate-800">{{ $group->members->count() }} Orang</div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center gap-4">
                    <div class="p-3 bg-emerald-100 text-emerald-600 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-slate-500">Beban Rata-rata / Orang</div>
                        <div class="text-xl font-extrabold text-emerald-600">Rp {{ number_format($averageShare, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form Tambah Pengeluaran -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 h-fit">
                    <h3 class="text-lg font-bold text-slate-800 mb-1">Catat Pengeluaran</h3>
                    <p class="text-xs text-slate-500 mb-4">Pengeluaran dicatat atas nama <strong class="text-slate-700">{{ Auth::user()->name }}</strong></p>

                    <form action="{{ route('groups.expenses.store', $group) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Keperluan / Item</label>
                            <input type="text" name="title" placeholder="Contoh: Beli Konsumsi & Galon" required
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Nominal (Rp)</label>
                            <input type="number" name="amount" min="100" placeholder="50000" required
                                class="w-full rounded-xl border-slate-300 text-sm font-semibold focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Tanggal</label>
                            <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Bukti Struk (Cloud Storage)</label>
                            <input type="file" name="receipt" accept="image/*"
                                class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                        <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-sm transition text-sm">
                            + Simpan Pengeluaran
                        </button>
                    </form>
                </div>

                <!-- Kolom Kanan: Settlement & Riwayat -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Settlement Box -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">Hasil Hitungan Patungan</h3>
                                <p class="text-xs text-slate-500">Rekomendasi transfer paling efisien antar anggota</p>
                            </div>
                        </div>

                        @if (empty($settlements))
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 text-center text-sm text-slate-500">
                                Semua saldo anggota sudah seimbang (Lunas) atau belum ada transaksi.
                            </div>
                        @else
                            <div class="space-y-2.5">
                                @foreach ($settlements as $item)
                                    <div class="p-3.5 bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200/80 rounded-xl flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2 text-sm">
                                            <span class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 font-bold">{{ $item['from'] }}</span>
                                            <span class="text-slate-500 font-medium">transfer ke</span>
                                            <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700 font-bold">{{ $item['to'] }}</span>
                                        </div>
                                        <div class="text-base font-extrabold text-slate-900">
                                            Rp {{ number_format($item['amount'], 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Ringkasan Talangan -->
                        <div class="mt-5 pt-4 border-t border-slate-100">
                            <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Total Talangan Per Anggota</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach ($balances as $b)
                                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 flex items-center justify-between text-sm">
                                        <span class="font-medium text-slate-700">{{ $b['user']->name }}</span>
                                        <span class="font-bold text-slate-900">Rp {{ number_format($b['paid'], 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Riwayat Pengeluaran -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Riwayat Pengeluaran & Struk Cloud</h3>
                        @if ($group->expenses->isEmpty())
                            <p class="text-slate-500 text-sm text-center py-6">Belum ada transaksi tercatat di grup ini.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-sm">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-400">
                                            <th class="py-3 px-2">Tanggal</th>
                                            <th class="py-3 px-2">Keperluan</th>
                                            <th class="py-3 px-2">Ditalangi</th>
                                            <th class="py-3 px-2">Nominal</th>
                                            <th class="py-3 px-2 text-right">Struk</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($group->expenses as $expense)
                                            <tr class="hover:bg-slate-50/80">
                                                <td class="py-3 px-2 text-slate-500 whitespace-nowrap">{{ $expense->expense_date }}</td>
                                                <td class="py-3 px-2 font-semibold text-slate-800">{{ $expense->title }}</td>
                                                <td class="py-3 px-2">
                                                    <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-xs font-medium">
                                                        {{ $expense->payer->name }}
                                                    </span>
                                                </td>
                                                <td class="py-3 px-2 font-bold text-slate-900 whitespace-nowrap">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                                                <td class="py-3 px-2 text-right whitespace-nowrap">
                                                    @if ($expense->receipt_path)
                                                        <a href="{{ Storage::url($expense->receipt_path) }}" target="_blank"
                                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-cyan-50 text-cyan-700 hover:bg-cyan-100 text-xs font-semibold transition">
                                                            Lihat Struk
                                                        </a>
                                                    @else
                                                        <span class="text-xs text-slate-400">Tanpa struk</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
