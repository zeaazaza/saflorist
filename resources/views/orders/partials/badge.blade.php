@php [$label,$icon,$cls] = \App\Services\OrderService::meta($status); @endphp
<span class="fl-badge {{ $cls }}"><i class="bi {{ $icon }}" aria-hidden="true"></i>{{ $label }}</span>
