@extends('layouts.app')

@section('title', 'Top Up Koin & Riwayat Transaksi — DramaBang')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    {{-- Header Saldo & Bonus Harian --}}
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 rounded-3xl bg-gradient-to-br from-cinema-900 via-cinema-900 to-amber-950/30 border border-amber-500/25 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Dompet Koin Anda</span>
                <div class="flex items-center gap-3">
                    <img src="{{ asset('icons/coin.svg') }}" alt="Koin" class="w-10 h-10">
                    <span class="text-4xl font-black text-white">{{ number_format($wallet->coin_balance) }}</span>
                    <span class="text-lg font-semibold text-amber-300">Koin</span>
                </div>
                <p class="text-sm text-zinc-400">
                    Gunakan koin untuk membuka episode eksklusif dan mendukung karya drama favorit Anda.
                </p>
            </div>

            <div class="shrink-0">
                <form action="{{ route('wallet.claim-daily') }}" method="POST">
                    @csrf
                    <button type="submit"
                        @disabled($claimedToday)
                        class="w-full sm:w-auto px-5 py-3 rounded-xl font-bold text-sm transition {{ $claimedToday ? 'bg-white/10 text-zinc-400 cursor-not-allowed' : 'bg-amber-500 hover:bg-amber-400 text-black shadow-lg shadow-amber-500/25' }}">
                        {{ $claimedToday ? '✓ Bonus Harian Sudah Diklaim' : '🎁 Klaim Bonus Harian (+15 Koin)' }}
                    </button>
                </form>
            </div>
        </div>

        <div class="rounded-3xl bg-cinema-900 border border-white/10 p-6 space-y-2 flex flex-col justify-center">
            <span class="text-xs font-bold uppercase tracking-wider text-rose-400">Promo Aktif</span>
            <h3 class="text-lg font-bold text-white">Kode: <code class="px-2 py-0.5 rounded bg-rose-600/20 text-rose-300">DRAMABARU</code></h3>
            <p class="text-xs text-zinc-400 leading-relaxed">
                Masukkan kode promo <span class="text-white font-semibold">DRAMABARU</span> saat top up paket apa saja untuk mendapatkan tambahan <span class="text-amber-300 font-semibold">+20 Koin Gratis</span>.
            </p>
        </div>
    </section>

    {{-- Form Top Up Paket Koin --}}
    <section class="rounded-3xl bg-cinema-900 border border-white/10 p-6 sm:p-8 space-y-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-white">Pilih Paket Top Up Koin</h1>
            <p class="text-sm text-zinc-400 mt-1">Setiap transaksi tercatat dengan kode unik di database dan dapat diverifikasi otomatis maupun melalui Panel Admin.</p>
        </div>

        <form action="{{ route('wallet.top-up.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse($packages as $idx => $package)
                    <label class="relative cursor-pointer block rounded-2xl border border-white/10 bg-cinema-800/60 p-5 hover:border-amber-500/50 transition has-[:checked]:border-amber-500 has-[:checked]:bg-amber-500/10">
                        <input type="radio" name="coin_package_id" value="{{ $package->id }}" class="sr-only peer" {{ $idx === 0 ? 'checked' : '' }} required>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">{{ $package->title }}</span>
                            @if($package->bonus_amount > 0)
                                <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] font-bold">
                                    +{{ $package->bonus_amount }} Bonus
                                </span>
                            @endif
                        </div>
                        <div class="mt-3 flex items-baseline gap-1.5">
                            <span class="text-3xl font-black text-amber-400">{{ number_format($package->coin_amount) }}</span>
                            <span class="text-sm text-zinc-300 font-semibold">Koin</span>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between">
                            <span class="text-base font-bold text-white">Rp {{ number_format((float) $package->price, 0, ',', '.') }}</span>
                            <span class="text-xs text-amber-400 opacity-0 peer-checked:opacity-100 font-semibold">Dipilih ✓</span>
                        </div>
                    </label>
                @empty
                    <div class="col-span-full text-sm text-zinc-400">Belum ada paket koin aktif.</div>
                @endforelse
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="payment_method" class="block text-xs font-semibold text-zinc-300 mb-1.5">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method" class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                        <option value="QRIS">QRIS (Semua E-Wallet & Bank)</option>
                        <option value="Transfer Bank">Transfer Bank (VA)</option>
                        <option value="E-Wallet">E-Wallet (GoPay / OVO / DANA)</option>
                    </select>
                </div>

                <div>
                    <label for="promo_code" class="block text-xs font-semibold text-zinc-300 mb-1.5">Kode Promo (Opsional)</label>
                    <input id="promo_code" type="text" name="promo_code" value="{{ old('promo_code') }}" placeholder="Contoh: DRAMABARU"
                           class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white uppercase placeholder-zinc-500 focus:outline-none focus:border-rose-500">
                </div>

                <div>
                    <label for="checkout_mode" class="block text-xs font-semibold text-zinc-300 mb-1.5">Alur Pembayaran</label>
                    <select id="checkout_mode" name="checkout_mode" class="w-full rounded-xl bg-cinema-800 border border-white/10 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-rose-500">
                        <option value="instant">Simulasi Bayar Langsung (Otomatis Sukses)</option>
                        <option value="pending">Buat Tagihan Pending (Verifikasi Admin)</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-sm shadow-lg shadow-rose-600/30 transition">
                    Proses Transaksi Top Up
                </button>
            </div>
        </form>
    </section>

    {{-- Riwayat Transaksi Top Up & Pembukaan Episode --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-3xl bg-cinema-900 border border-white/10 p-6 space-y-4">
            <h2 class="text-lg font-bold text-white">Riwayat Top Up Koin</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="border-b border-white/10 text-zinc-400">
                        <tr>
                            <th class="py-2.5 pr-3">Kode</th>
                            <th class="py-2.5 pr-3">Paket</th>
                            <th class="py-2.5 pr-3">Koin</th>
                            <th class="py-2.5 pr-3">Total</th>
                            <th class="py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($topUps as $tx)
                            <tr>
                                <td class="py-3 pr-3 font-mono text-xs text-zinc-300">
                                    {{ $tx->code }}
                                    <div class="text-[11px] text-zinc-500">{{ $tx->payment_method ?? 'QRIS' }}</div>
                                </td>
                                <td class="py-3 pr-3 text-zinc-200">{{ $tx->package?->title ?? '-' }}</td>
                                <td class="py-3 pr-3 font-bold text-amber-400">+{{ $tx->coin_amount }}</td>
                                <td class="py-3 pr-3 text-zinc-300">Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}</td>
                                <td class="py-3">
                                    @php
                                        $badge = match($tx->status) {
                                            'success' => 'bg-emerald-500/15 text-emerald-300',
                                            'pending' => 'bg-amber-500/15 text-amber-300',
                                            default => 'bg-rose-500/15 text-rose-300',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase {{ $badge }}">
                                        {{ $tx->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-zinc-500">Belum ada transaksi top up.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-3xl bg-cinema-900 border border-white/10 p-6 space-y-4">
            <h2 class="text-lg font-bold text-white">Riwayat Pembukaan Episode</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="border-b border-white/10 text-zinc-400">
                        <tr>
                            <th class="py-2.5 pr-3">Series</th>
                            <th class="py-2.5 pr-3">Episode</th>
                            <th class="py-2.5 pr-3">Biaya</th>
                            <th class="py-2.5">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($unlockedHistory as $unlock)
                            @php $ep = $unlock->seriesEpisode; @endphp
                            <tr>
                                <td class="py-3 pr-3 text-zinc-200 font-medium">
                                    @if($ep?->series)
                                        <a href="{{ route('series.watch', [$ep->series, $ep->episode_number]) }}" class="hover:text-rose-400">
                                            {{ $ep->series->title }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3 pr-3 text-zinc-300">Eps {{ $ep?->episode_number ?? '-' }}</td>
                                <td class="py-3 pr-3 text-rose-400 font-semibold">-{{ $ep?->unlock_cost ?? 0 }} Koin</td>
                                <td class="py-3 text-zinc-500 text-xs">{{ $unlock->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-zinc-500">Belum ada episode berbayar yang dibuka.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection
