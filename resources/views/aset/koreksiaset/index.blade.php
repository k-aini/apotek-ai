@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4><center>HATI-HATI JIKA MELAKUKAN KOREKSI DATA. KESALAHAN DATA DISINI TIDAK MENJADI TANGGUNG JAWAB IT</center></h4>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Tanggal Barang</th>
                                <th style="width: 100px;text-align: center;">Merk</th>
                                <th style="width: 100px;text-align: center;">Tipe</th>
                                <th style="width: 100px;text-align: center;">SN</th>
                                <th style="width: 100px;text-align: center;">Harga</th>
                                <th style="width: 150px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Tanggal Barang</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th>SN</th>
                                <th>Harga</th>
                                <th>ID</th>
                            </tr>
                        </tfoot>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form name="form_koreksi" id="form_koreksi" autocomplete="off" method="POST" action="{{$url}}">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Tanggal Barang</label>
                                <input type="hidden" class="form-control" name="brgId" id="brgId" value="-" />
                                <input type="date" class="form-control" name="brgTanggalTerima" id="brgTanggalTerima" value="" />
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Kode Barang</label>
                                <input type="text" readonly class="form-control" name="brgKode" id="brgKode" value="-" />
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" name="brgNama" id="brgNama" value="-" />
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Merk Barang</label>
                                <input type="text" class="form-control" name="brgMerk" id="brgMerk" value="-" />
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Tipe Barang</label>
                                <input type="text" class="form-control" name="brgTipe" id="brgTipe" value="-" />
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">SN Barang</label>
                                <input type="text" class="form-control" name="brgSN" id="brgSN" value="-" onkeyup="addkodebrg(this.value)"/>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Harga Barang</label>
                                <input type="text" class="form-control money" name="brgHarga" id="brgHarga" value="-" />
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Keterangan</label>
                                <input type="text" class="form-control" name="brgKet" id="brgKet" value="-" />
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label class="form-label">Supplier</label>
                                <input type="hidden" class="form-control" name="brgSupp" id="brgSupp" value="" />
                                <select name="brgSupp_show" id="brgSupp_show" class="form-select "></select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <button type="submit" class="btn btn-primary btn-sm btn-submit">
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/koreksiaset.js?v=') . rand(1,99) }}"></script>
@endpush