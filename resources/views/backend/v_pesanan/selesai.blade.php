@extends('backend.v_layouts.app')

@section('content')

<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-body">

                <h4 class="card-title">

                    Daftar Pesanan Selesai

                </h4>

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

<tr>
    <td>1</td>
    <td>101</td>
    <td>05-07-2026 10:30</td>
    <td>Rp. 120.000</td>
    <td>
        <span class="badge badge-success">Selesai</span>
    </td>
    <td>rizkialbahru3@gmail.com</td>
    <td>
        <button class="btn btn-info btn-sm">Detail</button>
        <button class="btn btn-secondary btn-sm">Cetak</button>
    </td>
</tr>



<tr>
    <td>3</td>
    <td>103</td>
    <td>05-07-2026 12:05</td>
    <td>Rp. 150.000</td>
    <td>
        <span class="badge badge-success">Selesai</span>
    </td>
    <td>rismaelisr@gmail.com</td>
    <td>
        <button class="btn btn-info btn-sm">Detail</button>
        <button class="btn btn-secondary btn-sm">Cetak</button>
    </td>
</tr>

</tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection