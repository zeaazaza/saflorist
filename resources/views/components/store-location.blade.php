@php
    $storeName    = $settings['store_name'] ?? 'Saflorist';
    $storeAddress = trim($settings['store_address'] ?? '');
    $openHours    = trim($settings['open_hours'] ?? '');
    $mapQuery     = $storeAddress !== '' ? $storeAddress : 'Kediri, Jawa Timur';
    $mapEmbedUrl  = 'https://www.google.com/maps?q=' . urlencode($mapQuery) . '&output=embed';
    $mapLinkUrl   = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery);
@endphp

<section class="mt-10 rounded-2xl border border-pink-100 bg-white p-5 shadow-sm sm:p-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Lokasi {{ $storeName }}</h2>

            @if ($storeAddress !== '')
                <p class="mt-1 text-sm text-gray-600">{{ $storeAddress }}</p>
            @else
                <p class="mt-1 text-sm text-amber-700">
                    Alamat toko belum diatur pada menu Pengaturan Admin.
                </p>
            @endif

            @if ($openHours !== '')
                <p class="mt-1 text-xs text-gray-500">Jam operasional: {{ $openHours }}</p>
            @endif
        </div>

        <a
            href="{{ $mapLinkUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex shrink-0 items-center justify-center rounded-xl border border-pink-200 bg-pink-50 px-3.5 py-2 text-xs font-medium text-pink-700 transition hover:bg-pink-100"
        >
            Buka di Google Maps
        </a>
    </div>

    <div class="mt-4 overflow-hidden rounded-xl border border-gray-100 bg-gray-50">
        <iframe
            src="{{ $mapEmbedUrl }}"
            title="Lokasi {{ $storeName }}"
            class="h-64 w-full border-0 sm:h-72"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
        ></iframe>
    </div>
</section>