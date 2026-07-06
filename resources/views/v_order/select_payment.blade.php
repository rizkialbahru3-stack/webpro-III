@extends('v_layouts.app')

@section('content')

<div class="col-md-12">
    <div class="order-summary clearfix">

        <div class="section-title">
            <h3 class="title">KERANJANG BELANJA</h3>
        </div>

        <table class="shopping-cart-table table">

            <thead>
                <tr>
                    <th>PRODUK</th>
                    <th class="text-center">HARGA</th>
                    <th class="text-center">QUANTITY</th>
                    <th class="text-center">TOTAL</th>
                </tr>
            </thead>

            <tbody>

                @php
                    $subtotal = 0;
                @endphp

                @foreach($order->orderItems as $item)

                @php
                    $total = $item->harga * $item->quantity;
                    $subtotal += $total;
                @endphp

                <tr>

                    <td>
                        <img width="70"
                            src="{{ asset('storage/img-produk/thumb_sm_'.$item->produk->foto) }}">

                        <strong>
                            {{ $item->produk->nama_produk }}
                        </strong>

                        <br>

                        Berat:
                        {{ $item->produk->berat }} Gram

                        <br>

                        Stok:
                        {{ $item->produk->stok }}
                    </td>

                    <td class="text-center">
                        Rp. {{ number_format($item->harga,0,',','.') }}
                    </td>

                    <td class="text-center">
                        {{ $item->quantity }}
                    </td>

                    <td class="text-center">
                        Rp. {{ number_format($total,0,',','.') }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

        @php
            $ongkir = $order->biaya_ongkir;
            $totalBayar = $subtotal + $ongkir;
        @endphp

        <div class="pull-right" style="width:400px">

            <table class="table table-bordered">

                <tr>
                    <th>SUBTOTAL</th>
                    <td>
                        Rp. {{ number_format($subtotal,0,',','.') }}
                    </td>
                </tr>

                <tr>
                    <th>Ongkos Kirim</th>
                    <td>
                        Rp. {{ number_format($order->biaya_ongkir,0,',','.') }}

                        <br>

                        {{ strtoupper($order->kurir) }}
                        {{ $order->layanan_ongkir }}

                        estimasi
                        {{ $order->estimasi_ongkir }}
                    </td>
                </tr>

                <tr>
                    <th>TOTAL BAYAR</th>
                    <td style="font-size:24px;color:#F8694A">
                        <strong>
                            Rp. {{ number_format($totalBayar,0,',','.') }}
                        </strong>
                    </td>
                </tr>

            </table>

<form action="{{ route('order.bayar') }}" method="POST">
    @csrf

    <button type="submit" class="primary-btn">
        BAYAR SEKARANG
    </button>
</form>

        </div>

    </div>
</div>

@endsection