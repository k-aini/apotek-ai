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
                <button class="btn btn-secondary-gradien" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="gizi-musnah/formAddNota" data-bs-target="#form-modal">
                        Tambah Berita pemusnahan
                    </button>
                    <button class="btn btn-success-gradien" data-bs-toggle="modal" data-title="List Stok Keluar" data-post-id="" data-action-url="gizi-musnah/listGiziStok" data-bs-target="#form-modal">
                        List Berita
                    </button>
                    <button class="btn btn-light btn-refresh">Refresh</button>
                    @if($validasi == 1)
                    <button class="btn btn-success" data-bs-toggle="modal" data-title="Validasi Data" data-post-id="" data-action-url="gizi-musnah/formValidasi" data-bs-target="#form-modal">
                        Validasi Barang
                    </button>
                    @endif
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>No Berita</th>
                                <th>Koor dapur</th>
                                <th>Pj unit</th>
                                <th>Manager penunjang medik</th>
                                <th>Aksi</th>
                                
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>Tanggal</th>
                                <th>No Berita</th>
                                <th>Koor dapur</th>
                                <th>Pj unit</th>
                                <th>Manager penunjang medik</th>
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


@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/gizi-musnah.js') }}"></script>
@endpush