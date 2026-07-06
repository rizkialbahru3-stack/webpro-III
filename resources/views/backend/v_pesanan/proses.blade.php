@extends('backend.v_layouts.app')

@section('content')

<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-body">

                <h4 class="card-title">Daftar Pesanan</h4>

                <div class="table-responsive">

                    <table id="zero_config" class="table table-striped table-bordered">

                        <thead>

                            <tr>
                                <th>No</th>
                                <th>ID Order</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Pelanggan</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                        @foreach($orders as $order)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $order->id }}</td>

                            <td>{{ $order->created_at }}</td>

                            <td>
                                Rp.
                                {{ number_format($order->total_harga + $order->biaya_ongkir,0,',','.') }}
                            </td>

                            <td>

                                <span class="badge badge-warning">

                                    {{ ucfirst($order->status) }}

                                </span>

                            </td>

                            <td>

                                {{ $order->customer->user->email ?? '-' }}

                            </td>

                            <td>

                                <a href="{{ route('order.detail',$order->id) }}"
                                    class="btn btn-info btn-sm">

                                    Detail

                                </a>

                                <a href="{{ route('order.invoice',$order->id) }}"
                                    class="btn btn-secondary btn-sm">

                                    Cetak

                                </a>

                            </td>

                        </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection