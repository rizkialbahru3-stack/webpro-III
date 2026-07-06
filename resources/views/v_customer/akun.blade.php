@extends('v_layouts.app')

@section('content')

<div class="col-md-9">

    <div class="billing-details">

        <div class="section-title">
            <h3 class="title">PROFIL CUSTOMER</h3>
        </div>

        <div class="row">

            <div class="col-md-4 text-center">

                <img src="{{ asset('image/profil.jpg') }}"
                     class="img-thumbnail"
                     style="width:100%; max-width:250px;">

            </div>

            <div class="col-md-8">

                <table class="table table-bordered">

                    <tr>
                        <th width="30%">Nama</th>
                        <td>Rizqi Albahru</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>rizkialbahru3@gmail.com</td>
                    </tr>

                    <tr>
                        <th>No HP</th>
                        <td>081234567890</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>
                            Jl. kenanga No. 10,<br>
                            tegal, Jawa tengah
                        </td>
                    </tr>

                    <tr>
                        <th>Kode Pos</th>
                        <td>43351</td>
                    </tr>

                </table>

                <a href="#" class="primary-btn">
                    <i class="fa fa-pencil"></i>
                    Edit Profil
                </a>

            </div>

        </div>

    </div>

</div>

@endsection