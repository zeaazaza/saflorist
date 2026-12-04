@php
    // Pakai: @include('orders.partials.badge', ['status' => $order->status])
    $s = $status ?? ($order->status ?? '');

    $cls = match ($s) {
        'dibatalkan'                                                    => 'bad',
        'selesai'                                                       => 'done',
        'siap', 'siap_diambil', 'siap_diantar', 'dikirim', 'diantar'    => 'ok',
        'dikonfirmasi', 'diproses', 'dikerjakan'                        => 'info',
        default                                                         => 'warn',
    };

    // Label & ikon diambil dari OrderService::meta() bila tersedia
    $meta  = method_exists(\App\Services\OrderService::class, 'meta') ? \App\Services\OrderService::meta($s) : null;
    $label = is_array($meta) && !empty($meta[0]) ? $meta[0] : \Illuminate\Support\Str::headline((string) $s);
    $icon  = is_array($meta) && !empty($meta[1]) ? $meta[1] : 'bi-dot';
@endphp
<span class="fl-badge {{ $cls }}"><i class="bi {{ $icon }}"></i> {{ $label }}</span>