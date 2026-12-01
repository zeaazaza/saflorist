{{-- $order->logs urut terbaru di atas, gaya Shopee --}}
<ol class="fl-tl">
@foreach($order->logs->sortByDesc('created_at')->values() as $i => $log)
  <li style="--i:{{ $i }}">
    <span class="pt"><i class="bi bi-check-lg" aria-hidden="true"></i></span>
    <div class="t">{{ \App\Services\OrderService::meta($log->status)[0] }}</div>
    @if($log->note)<div class="small">{{ $log->note }}</div>@endif
    <small>{{ $log->created_at->translatedFormat('d M Y, H:i') }}</small>
  </li>
@endforeach
</ol>
