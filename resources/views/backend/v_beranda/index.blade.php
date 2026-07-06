@extends('backend.v_layouts.app')
@section('content')
<!-- contentAwal -->

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body border-top">
                <h5 class="card-title"> {{$judul}}</h5>
                <div class="alert alert-success" role="alert">
                    <div class="row">

    <div class="col-md-8">

        <div class="card">
            <div class="card-body">

                <h3>Site Analysis</h3>
                <h5 class="text-muted">Overview of Latest Month</h5>

                <canvas id="myChart" height="120"></canvas>

            </div>
        </div>

    </div>

    <div class="col-md-4">

        <div class="row">

            <div class="col-md-6 mb-3">
                <div class="card bg-dark text-white text-center">
                    <div class="card-body">
                        <h3><i class="mdi mdi-account"></i></h3>
                        <h3>{{ $totalUser ?? 255 }}</h3>
                        <small>Total Users</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card bg-dark text-white text-center">
                    <div class="card-body">
                        <h3><i class="mdi mdi-plus"></i></h3>
                        <h3>{{ $newUser ?? 57 }}</h3>
                        <small>New Users</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card bg-dark text-white text-center">
                    <div class="card-body">
                        <h3><i class="mdi mdi-cart"></i></h3>
                        <h3>{{ $totalProduk ?? 77 }}</h3>
                        <small>Total Produk</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card bg-dark text-white text-center">
                    <div class="card-body">
                        <h3><i class="mdi mdi-tag"></i></h3>
                        <h3>{{ $totalOrder ?? 213721 }}</h3>
                        <small>Total Order</small>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
                    <h4 class="alert-heading"> Selamat Datang, {{ Auth::user()->nama }}</h4>
                    Aplikasi Toko Online dengan hak akses yang anda miliki sebagai
                    <b>
                        @if (Auth::user()->role ==1)
                        Super Admin
                        @elseif(Auth::user()->role ==0)
                        Admin
                        @endif
                    </b>
                    ini adalah halaman utama dari aplikasi Web Programming. Studi Kasus Toko Online.
                    <hr>
                    <p class="mb-0">Kuliah..? BSI Aja !!!</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: [1,2,3,4,5,6,7,8,9,10,11,12],
        datasets: [{
            label: 'sin(x)',
            data: [0,1,0,-1,0,1,0,-1,0,1,0,-1]
        },{
            label: 'cos(x)',
            data: [1,0,-1,0,1,0,-1,0,1,0,-1,0]
        }]
    }
});
</script>
<!-- contentAkhir -->
@endsection