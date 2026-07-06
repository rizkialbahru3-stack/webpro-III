@extends('v_layouts.app')

@section('content')

<div class="col-md-9">

    <div class="billing-details">

        <div class="section-title">
            <h3 class="title">UPDATE PROFIL</h3>
        </div>

        <form action="{{ route('customer.update', $customer->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-4 text-center">

                    @if($customer->user->foto)
                        <img src="{{ asset('storage/img-user/'.$customer->user->foto) }}"
                             class="img-thumbnail foto-preview"
                             style="width:100%;">
                    @else
                        <img src="{{ asset('storage/img-user/img-default.jpg') }}"
                             class="img-thumbnail foto-preview"
                             style="width:100%;">
                    @endif

                    <br><br>

                    <input type="file"
                           class="form-control"
                           name="foto"
                           onchange="previewFoto()">

                </div>

                <div class="col-md-8">

                    <div class="form-group">
                        <label>Nama Lengkap</label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="{{ old('nama',$customer->user->nama) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>

                        <input type="email"
                               class="form-control"
                               value="{{ $customer->user->email }}"
                               readonly>
                    </div>

                    <div class="form-group">
                        <label>No HP</label>

                        <input type="text"
                               name="hp"
                               class="form-control"
                               value="{{ old('hp',$customer->user->hp) }}">
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>

                        <textarea name="alamat"
                                  rows="4"
                                  class="form-control">{{ old('alamat',$customer->alamat) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Kode Pos</label>

                        <input type="text"
                               name="pos"
                               class="form-control"
                               value="{{ old('pos',$customer->pos) }}">
                    </div>

                    <div class="form-group">

                        <button type="submit"
                                class="primary-btn">

                            <i class="fa fa-save"></i>
                            SIMPAN PERUBAHAN

                        </button>

                        <a href="{{ route('customer.akun') }}"
                           class="btn btn-default">

                            Batal

                        </a>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection