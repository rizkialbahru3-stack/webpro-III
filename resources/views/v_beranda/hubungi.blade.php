@extends('v_layouts.app')

@section('content')

<div class="container-fluid">

    <h2>Hubungi Kami</h2>
    <hr>

    <div class="row">

        <div class="col-md-6 mb-4">

            <div class="card">
                <div class="card-header">
                    <h4>Informasi Kontak</h4>
                </div>

                <div class="card-body">

                    <p>
                        Jika ada pertanyaan mengenai produk atau pesanan,
                        silakan hubungi kami melalui informasi berikut:
                    </p>

                    <hr>

                    <h5>📍 Alamat</h5>
                    <p>
                        Jl. Aroma Kita No. 123<br>
                        Kecamatan Pangkah, Kabupaten Tegal
                    </p>

                    <h5>📞 WhatsApp</h5>
                    <p>0812-3456-7890</p>

                    <h5>📧 Email</h5>
                    <p>aromakita@gmail.com</p>

                </div>
            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="card">
                <div class="card-header">
                    <h4>Kirim Pesan</h4>
                </div>

                <div class="card-body">

                    <form>

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control" placeholder="Masukkan Nama">
                        </div>

                        <br>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" placeholder="Masukkan Email">
                        </div>

                        <br>

                        <div class="form-group">
                            <label>Pesan</label>
                            <textarea class="form-control" rows="5" placeholder="Tulis pesan anda"></textarea>
                        </div>

                        <br>

                        <a href="https://wa.me/6282136462328?text=Halo%20Aroma%20Kita,%20saya%20ingin%20bertanya."
                            target="_blank"
                            class="btn btn-success">
                                Kirim Pesan
                        </a>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection