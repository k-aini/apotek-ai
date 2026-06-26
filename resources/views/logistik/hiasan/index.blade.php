@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Pemberian Hiasan / Asesoris ke Pasien RI</h5>
            </div>
            <div class="card-body">
                <form id="form_hiasan" autocomplete="off">
                    @csrf
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">No. Transaksi RI</label>
                                <input type="text" class="form-control" id="no_transaksi" placeholder="Contoh: LRI-...">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">No. RM</label>
                                <input type="text" class="form-control" id="kd_pasien">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Nama Pasien</label>
                                <input type="text" class="form-control" id="nama_pasien">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Kode Kamar</label>
                                <input type="text" class="form-control" id="kd_kamar">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Nama Kamar</label>
                                <input type="text" class="form-control" id="nama_kamar">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Penjamin</label>
                                <select class="form-select" id="penjamin">
                                    <option value="">-- Pilih --</option>
                                    <option value="BPJS">BPJS</option>
                                    <option value="Asuransi">Asuransi</option>
                                    <option value="Umum">Umum</option>
                                    <option value="Perusahaan">Perusahaan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Tanggal Pemberian</label>
                                <input type="text" class="form-control calendar" id="tgl_pemberian" value="{{ date('d-m-Y') }}">
                            </div>
                        </div>
                        <div class="col-sm-9">
                            <div class="form-group mb-3">
                                <label class="form-label">Barang / Paket Hiasan</label>
                                <select id="barang_hiasan" class="form-select"></select>
                                <input type="hidden" id="barang_id">
                                <input type="hidden" id="barang_kode">
                                <input type="hidden" id="barang_nama">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Keterangan</label>
                                <input type="text" class="form-control" id="keterangan" placeholder="Opsional">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="button" class="btn btn-primary btn-sm" id="btn-simpan">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <button type="reset" class="btn btn-light btn-sm" onclick="resetForm()">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 mt-3">
        <div class="card">
            <div class="card-header">
                <h6>Riwayat Pemberian</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tableMain" class="display table table-sm" style="width:100%">
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>No. RM</th>
                                <th>Nama Pasien</th>
                                <th>Kamar</th>
                                <th>Penjamin</th>
                                <th>Barang</th>
                                <th>Tgl Pemberian</th>
                                <th>Perawat</th>
                                <th>Ket</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script>
$(function () {
    $('#tableMain').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: base_url('hiasan-pemberian/tableMain'), type: 'POST', data: { _token: '{{ csrf_token() }}' } },
        columns: [
            { data: 'no_transaksi' },
            { data: 'kd_pasien' },
            { data: 'nama_pasien' },
            { data: 'nama_kamar' },
            { data: 'penjamin' },
            { data: 'barang_nama' },
            { data: 'tgl_fmt' },
            { data: 'perawat' },
            { data: 'keterangan' },
            { data: 'btn', orderable: false, searchable: false },
        ],
        order: [[6, 'desc']],
    });

    $('#barang_hiasan').select2({
        placeholder: 'Cari nama / kode barang hiasan...',
        allowClear: true,
        width: '100%',
        ajax: {
            url: base_url('reference/getBarangHiasan'),
            type: 'GET', dataType: 'json', delay: 400,
            data: params => ({ q: params.term, page: params.page || 1, limit: 15 }),
            processResults: (data, params) => ({
                results: data.results,
                pagination: { more: (params.page * 15) < data.total_count }
            }),
            cache: true,
        },
    });

    $('#barang_hiasan').on('select2:select', function (e) {
        var d = e.params.data;
        $('#barang_id').val(d.id);
        $('#barang_kode').val(d.kode);
        $('#barang_nama').val(d.text);
    });

    $('#btn-simpan').click(function () {
        var payload = {
            _token:        '{{ csrf_token() }}',
            no_transaksi:  $('#no_transaksi').val(),
            kd_pasien:     $('#kd_pasien').val(),
            nama_pasien:   $('#nama_pasien').val(),
            kd_kamar:      $('#kd_kamar').val(),
            nama_kamar:    $('#nama_kamar').val(),
            penjamin:      $('#penjamin').val(),
            barang_id:     $('#barang_id').val(),
            barang_kode:   $('#barang_kode').val(),
            barang_nama:   $('#barang_nama').val(),
            tgl_pemberian: $('#tgl_pemberian').val(),
            keterangan:    $('#keterangan').val(),
        };
        if (!payload.no_transaksi || !payload.kd_pasien || !payload.barang_id) {
            alert('No. Transaksi, No. RM, dan Barang wajib diisi.');
            return;
        }
        $.post(base_url('hiasan-pemberian/store'), payload, function (res) {
            if (res.code == 200) {
                toastr.success(res.message);
                resetForm();
                $('#tableMain').DataTable().ajax.reload();
            } else {
                toastr.error(res.message);
            }
        });
    });
});

function resetForm() {
    $('#form_hiasan')[0].reset();
    $('#barang_hiasan').val(null).trigger('change');
    $('#barang_id, #barang_kode, #barang_nama').val('');
}

function hapusData(id) {
    if (!confirm('Yakin hapus data ini?')) return;
    $.post(base_url('hiasan-pemberian/delete'), { _token: '{{ csrf_token() }}', id: id }, function (res) {
        if (res.code == 200) {
            toastr.success(res.message);
            $('#tableMain').DataTable().ajax.reload();
        } else {
            toastr.error(res.message);
        }
    });
}
</script>
@endpush
