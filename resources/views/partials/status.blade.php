@php $color = ['menunggu' => 'warning', 'diproses' => 'info', 'dikirim' => 'primary', 'selesai' => 'success', 'dibatalkan' => 'danger'][$order->status]; @endphp
<span class="badge text-bg-{{ $color }}">{{ $order->status_label }}</span>
