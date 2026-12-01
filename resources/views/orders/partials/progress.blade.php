@php
  $svc = \App\Services\OrderService::class; $cur = $svc::stage($order->status);
  $icons = ['bi-bag-heart','bi-check2','bi-wallet2','bi-flower1','bi-box2-heart','bi-stars'];
@endphp
@if($order->status === 'dibatalkan')
  <div class="fl-badge bad mt-3"><i class="bi bi-x-circle"></i> Pesanan dibatalkan</div>
@else
<div class="fl-prog" style="--p:{{ $cur / (count($svc::STAGES) - 1) }}" role="progressbar" aria-valuemin="0" aria-valuemax="5" aria-valuenow="{{ $cur }}">
  <div class="bar"></div>
  @foreach($svc::STAGES as $i => $s)
    <div class="st {{ $i <= $cur ? 'on' : '' }} {{ $i === $cur ? 'now' : '' }}">
      <div class="dot"><i class="bi {{ $icons[$i] }}" aria-hidden="true"></i></div>{{ $s }}
    </div>
  @endforeach
</div>
@endif

<!-- enter konflik -->