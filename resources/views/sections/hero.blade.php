@php
    // Status slot Pre-Order (US-10). Nanti dibaca dari Google Sheets; default dipakai bila config belum diisi.
    $po = array_merge([
        'status' => 'available', // available | limited | full
        'title'  => 'Open PO — jadwal akan diumumkan',
        'note'   => 'Pesanan diproses maksimal 2 hari setelah konfirmasi.',
    ], $cfg['po'] ?? []);
    $poStyle = [
        'available' => ['Available',    'bg-leaf/10 text-leaf',      'bg-leaf'],
        'limited'   => ['Limited Slot', 'bg-amber-100 text-amber-800', 'bg-amber-500'],
        'full'      => ['Fully Booked', 'bg-red-100 text-red-700',     'bg-red-500'],
    ][$po['status']] ?? ['Available', 'bg-leaf/10 text-leaf', 'bg-leaf'];
@endphp

<section class="bg-gradient-to-b from-sand/70 to-white">
    <div class="mx-auto grid max-w-5xl items-center gap-10 px-5 py-10 md:grid-cols-2 md:py-14">
        <div>
            <span class="inline-block rounded-full border border-brand/15 bg-white px-3 py-1 text-[11px]">🍃 Signature Roasted Milk Tea</span>
            <h1 class="mt-5 font-serif text-4xl font-bold leading-tight md:text-5xl">Authentic Bold Aroma of Signature <em class="text-brand">Roasted Milk Tea</em></h1>
            <p class="mt-4 max-w-sm text-sm text-brand-dark/80">Seduhan teh panggang autentik. Pesan mudah, diproses maksimal 2 hari.</p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="#menu" class="btn btn-primary">Pesan Sekarang →</a>
                <a href="#locations" class="btn btn-ghost">Cek Event Terdekat</a>
            </div>
            <p class="mt-4 flex gap-3 text-[11px] underline"><a href="#how">How to Order</a><span>•</span><a href="#locations">Stores &amp; Bazaar</a></p>

            @if (!empty($cfg['usp']))
                <div class="mt-8 grid grid-cols-1 gap-5 border-t border-brand/15 pt-5 sm:grid-cols-3">
                    @foreach ($cfg['usp'] as $usp)
                        <div>
                            <h2 class="font-semibold text-brand-dark md:text-sm">{{ $usp['title'] }}</h2>
                            <p class="mt-1 text-xs leading-relaxed text-brand-dark/70">{{ $usp['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="relative mx-auto w-full max-w-xl">
    <img
        src="{{ asset('images/hero.jpg') }}"
        alt="Botol Chamujie Roasted Milk Tea"
        width="599"
        height="900"
        fetchpriority="high"
        class="h-[31rem] w-full rounded-3xl object-cover shadow-xl"
    >

    @if (!empty($cfg['products'][0]))
        <div class="absolute -bottom-5 left-5 right-5 max-w-sm rounded-2xl border border-brand/10 bg-white p-4 shadow-xl">
            <div class="flex items-center justify-between gap-3">
                <span class="rounded-full bg-leaf/10 px-3 py-1 text-[10px] font-medium text-leaf">
                    Featured Product
                </span>

                <span class="text-xs font-semibold text-brand">
                    From Rp {{ number_format($cfg['products'][0]['prices']['250ml'], 0, ',', '.') }}
                </span>
            </div>

            <b class="mt-3 block font-serif text-sm">
                {{ $cfg['products'][0]['name'] }}
            </b>
        </div>
    @endif
</div>

    </div>

</section>
