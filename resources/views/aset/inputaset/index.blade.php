@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="ml-1 mb-4">
                    @if($akses == 1)
                        <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="inputaset/formAdd" data-bs-target="#form-modal">
                            Tambah
                        </button>
                        <button class="btn btn-light btn-refresh">Refresh</button>
                        @if($validasi == 1)
                            <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="inputaset/formValidasi" data-bs-target="#form-modal">
                                Validasi Barang
                            </button>
                            <button class="btn btn-secondary" data-bs-toggle="modal" data-title="Lacak Data" data-post-id="" data-action-url="inputaset/formLacak" data-bs-target="#form-modal">
                                Track Data
                            </button>
                        @endif
                        <button class="btn btn-info" data-bs-toggle="modal" data-title="Lacak Data" data-post-id="" data-action-url="inputaset/formNotMutasi" data-bs-target="#form-modal">
                            Cek Data Belum Mutasi
                        </button>
                    @else
                        <button class="btn btn-secondary" data-bs-toggle="modal" data-title="Lacak Data" data-post-id="" data-action-url="inputaset/formLacak" data-bs-target="#form-modal">
                            Track Data
                        </button>
                    @endif
                </div>

                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th style="width: 100px;text-align: center;">Merk</th>
                                <th style="width: 100px;text-align: center;">Tipe</th>
                                <th style="width: 100px;text-align: center;">SN</th>
                                <th style="width: 100px;text-align: center;">Harga</th>
                                <th style="width: 50px;text-align: center;">Garansi (Tahun)</th>
                                <th style="width: 100px;text-align: center;">Gambar</th>
                                <th style="width: 100px;text-align: center;">Supplier</th>
                                <th style="width: 50px;text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Jenis</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th>SN</th>
                                <th>Harga</th>
                                <th>Garansi (Tahun)</th>
                                <th>Gambar</th>
                                <th>Supplier</th>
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
</div>

<!-- Form Modal Start -->
<div class="modal fade" id="form-gambar" role="dialog" data-backdrop="static" aria-labelledby="form-gambar" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content animated fadeInLeft">
            <div class="modal-header">
                <h4 class="modal-title" style="font-size: 18px;">PREVIEW GAMBAR</h4>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <center><img id="modalgambar" src="" /></center>
            </div>
        </div>
    </div>
</div>
<!-- Form Modal End -->
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/inputaset.js?v=') . rand(1,9) }}"></script>
@endpush