
@extends('v_layouts.app')

@section('content')

<div class="col-md-12">
    <div class="order-summary clearfix">

        <div class="section-title">
            <h3 class="title">PILIH PENGIRIMAN</h3>
        </div>

        <form action="{{ route('order.updateongkir') }}" method="POST">
            @csrf

            <input type="hidden" name="total_berat"
                value="{{ $order->orderItems->sum(function($item){
                    return $item->produk->berat * $item->quantity;
                }) }}">

            {{-- Kota Asal --}}
            <div class="form-group">
                <label>Kota Asal :</label>
                <select id="originSelect" style="width:100%"></select>
            </div>

            {{-- Kota Tujuan --}}
            <div class="form-group">
                <label>Kota Tujuan :</label>
                <select id="destinationSelect" style="width:100%"></select>
            </div>

            {{-- Kurir --}}
            <div class="form-group">
                <label>Kurir :</label>
                <select id="courier" class="input">
                    <option value="">Pilih Kurir</option>
                    <option value="jne">JNE</option>
                    <option value="tiki">TIKI</option>
                    <option value="pos">POS Indonesia</option>
                </select>
            </div>

            {{-- Alamat --}}
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat"
                    class="input"
                    rows="3"
                    required></textarea>
            </div>

            {{-- Kode Pos --}}
            <div class="form-group">
                <label>Kode Pos</label>
                <input type="text"
                    name="pos"
                    class="input"
                    required>
            </div>

            {{-- Tombol Cek Ongkir --}}
            <div class="form-group">
                <button type="button"
                    id="checkShipping"
                    class="primary-btn">
                    CEK ONGKIR
                </button>
            </div>

            {{-- Loading --}}
            <div id="loading"
                style="display:none;text-align:center;margin:20px 0;">
                <div class="spinner"></div>
                <p>Mohon tunggu, sedang memuat ongkir...</p>
            </div>

            {{-- Hasil Ongkir --}}
            <div id="ongkirResult"></div>

            {{-- Hidden Input --}}
            <input type="hidden" name="kurir" id="kurir_input">
            <input type="hidden" name="layanan_ongkir" id="layanan_input">
            <input type="hidden" name="biaya_ongkir" id="ongkir_input">
            <input type="hidden" name="estimasi_ongkir" id="estimasi_input">

        </form>

    </div>
</div>

@endsection

@push('styles')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
.select2-container {
    width: 100% !important;
}

.spinner {
    margin: 0 auto;
    width: 40px;
    height: 40px;
    border: 5px solid #ddd;
    border-top: 5px solid #F8694A;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
</style>

@endpush

@push('scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

function initSelect2(id, placeholder) {

    $('#' + id).select2({

        width: '100%',
        placeholder: placeholder,
        minimumInputLength: 2,

        ajax: {

            url: '/ongkir/get-destination',
            dataType: 'json',
            delay: 500,

            data: function(params) {
                return {
                    search: params.term
                };
            },

            processResults: function(data) {

                if (data.data) {

                    return {
                        results: $.map(data.data, function(item) {

                            return {
                                id: item.id,
                                text: item.label
                            };

                        })
                    };

                }

                return {
                    results: []
                };
            }
        }
    });
}


$(document).ready(function() {

    initSelect2(
        'originSelect',
        'Ketik kecamatan/kota asal...'
    );

    initSelect2(
        'destinationSelect',
        'Ketik kecamatan/kota tujuan...'
    );

    $('#checkShipping').click(function() {

        const origin = $('#originSelect').val();
        const destination = $('#destinationSelect').val();
        const weight = $('input[name=total_berat]').val();
        const courier = $('#courier').val();

        if (!origin || !destination || !courier) {

            alert('Mohon lengkapi semua data.');

            return;
        }

        $('#loading').show();

        $.ajax({

            url: '/ongkir/calculate',
            method: 'POST',

            data: {
                _token: '{{ csrf_token() }}',
                origin: origin,
                destination: destination,
                weight: weight,
                courier: courier
            },

            success: function(response) {

                $('#loading').hide();

                let html = '';

                if (response.data) {

                    html += `
                    <table class="shopping-cart-table table">
                        <thead>
                            <tr>
                                <th>LAYANAN</th>
                                <th>BIAYA</th>
                                <th>ESTIMASI</th>
                                <th>TOTAL BERAT</th>
                                <th>TOTAL HARGA</th>
                                <th>BAYAR</th>
                            </tr>
                        </thead>
                        <tbody>
                    `;

                    response.data.forEach(function(service){

                        html += `
                        <tr>
                            <td>${service.service}</td>
                            <td>Rp ${service.cost.toLocaleString()}</td>
                            <td>${service.etd}</td>
                            <td>${weight} Gram</td>
                            <td>
                                Rp {{ number_format($order->total_harga,0,',','.') }}
                            </td>
                            <td>
                                <button type="submit"
                                    class="primary-btn pilihPengiriman"

                                    data-service="${service.service}"
                                    data-cost="${service.cost}"
                                    data-etd="${service.etd}"
                                    data-kurir="${courier}">
                                    PILIH PENGIRIMAN
                                </button>
                            </td>
                        </tr>
                        `;
                    });

                    html += `
                        </tbody>
                    </table>
                    `;

                } else {

                    html =
                        '<div class="alert alert-danger">Data ongkir tidak ditemukan.</div>';
                }

                $('#ongkirResult').html(html);

            },

            error: function() {

                $('#loading').hide();

                $('#ongkirResult').html(
                    '<div class="alert alert-danger">Gagal mengambil data ongkir.</div>'
                );
            }
        });

    });

    $(document).on('click', '.pilihPengiriman', function() {

        $('#layanan_input').val($(this).data('service'));
        $('#ongkir_input').val($(this).data('cost'));
        $('#estimasi_input').val($(this).data('etd'));
        $('#kurir_input').val($(this).data('kurir'));

    });

});

</script>

@endpush

