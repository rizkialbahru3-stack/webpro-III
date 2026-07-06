@extends('v_layouts.app')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3>Pembayaran</h3>
                </div>

                <div class="panel-body">

                    <h4>Total Pembayaran</h4>

                    <h2 style="color:#F8694A">
                        Rp. {{ number_format($order->total_harga + $order->biaya_ongkir,0,',','.') }}
                    </h2>

                    <hr>

                    <p>
                        Silakan lakukan pembayaran ke rekening berikut:
                    </p>

                    <ul>
                        <li>Bank BCA : <b>1234567890</b></li>
                        <li>a.n. Ruang Seduh Coffee</li>
                    </ul>

                    <form action="{{ route('order.bayar') }}" method="POST">
                        @csrf

                        <button class="primary-btn">
                            Konfirmasi Pembayaran
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection