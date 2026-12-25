{{-- Tombol ubah status, dipakai petani dan admin. $route = nama route --}}
@foreach (\App\Models\Order::NEXT[$order->status] as $next)
    <form method="POST" action="{{ route($route, $order) }}" class="d-inline" @if($next === 'dibatalkan') data-confirm="Batalkan pesanan {{ $order->code }}?" @endif>
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="{{ $next }}">
        <button class="btn btn-sm {{ $next === 'dibatalkan' ? 'btn-outline-danger' : 'btn-agro' }}">
            {{ ['diproses' => 'Proses', 'dikirim' => 'Kirim', 'selesai' => 'Selesaikan', 'dibatalkan' => 'Batalkan'][$next] }}
        </button>
    </form>
@endforeach
