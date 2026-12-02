@php $svc = \App\Services\OrderService::class; $cur = $svc::stage($order->status); @endphp
@if($order->status === 'dibatalkan')
  <div class="fl-badge bad mt-3"><i class="bi bi-x-circle"></i> Pesanan dibatalkan</div>
@else
<div class="fl-seg {{ ($light ?? false) ? 'lt' : '' }}" role="progressbar" aria-valuemin="0" aria-valuemax="{{ count($svc::STAGES) - 1 }}" aria-valuenow="{{ $cur }}">
  @foreach($svc::STAGES as $i => $s)
    <div class="sg {{ $i <= $cur ? 'on' : '' }} {{ $i === $cur ? 'now' : '' }}" style="--i:{{ $i }}"><i></i><span>{{ $s }}</span></div>
  @endforeach
</div>
@endif
