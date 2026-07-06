@extends('v_layouts.app')

@section('content')

<div class="col-md-12">

    <div class="section-title">
        
        <h3 class="title">HISTORY PESANAN</h3>
    </div>

    <table class="shopping-cart-table table">

        <thead>
            <tr>
                <th>ID PESANAN</th>
                <th>TANGGAL</th>
                <th>TOTAL BAYAR</th>
                <th>STATUS</th>
                <th>DETAIL</th>
            </tr>
        </thead>

        <tbody>

            @forelse($orders as $order)

            <tr>

                <td>{{ $order->id }}</td>

                <td>
                    {{ $order->created_at->format('d M Y H:i') }}
                </td>

                <td>
                    Rp.
                    {{ number_format($order->total_harga + $order->biaya_ongkir,0,',','.') }}
                </td>

                <td>
                    {{ ucfirst($order->status) }}
                </td>

                <td>

                    <a href="{{ route('order.detail',$order->id) }}"
                        class="primary-btn">
                        LIHAT DETAIL
                    </a>

                    <a href="{{ route('order.invoice',$order->id) }}"
                        class="primary-btn">
                        INVOICE
                    </a>

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="5" class="text-center">
                    Belum ada pesanan.
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection