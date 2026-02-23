@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <ul class="nav nav-pills" id="pills-icontab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="pills-iconhome-tab" data-bs-toggle="pill" href="#pills-iconhome" role="tab" aria-controls="pills-iconhome" aria-selected="true"><i class="icofont icofont-prescription"></i></i>Pasien</a></li>
                    <li class="nav-item"><a class="nav-link" id="pills-iconprofile-tab" data-bs-toggle="pill" href="#pills-iconprofile" role="tab" aria-controls="pills-iconprofile" aria-selected="false"><i class="icofont icofont-bandage"></i> Referral Code</a></li>
                    <li class="nav-item"><a class="nav-link" id="tipe-referral-tab" data-bs-toggle="pill" href="#pills-iconprotipe" role="tab" aria-controls="pills-iconprotipe" aria-selected="false"><i class="icofont icofont-bird"></i>Tipe Referral</a></li>
                </ul>
                <br/><hr/>
                <div class="tab-content" id="pills-icontabContent">
                    <div class="tab-pane fade show active" id="pills-iconhome" role="tabpanel" aria-labelledby="pills-iconhome-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="pasien/formAdd" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <button class="btn btn-light btn-refresh">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableMain" class="display">
                                <thead>
                                    <tr>
                                        <th style="width: 100px;text-align: center;">No. RM</th>
                                        <th>Nama Pasien</th>
                                        <th style="width: 100px;text-align: center;">Tanggal Lahir</th>
                                        <th style="width: 100px;text-align: center;">No. Telp</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>No. RM</th>
                                        <th>Nama Pasien</th>
                                        <th>Tanggal Lahir</th>
                                        <th>No. Telp</th>
                                        <th>ID</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-iconprofile" role="tabpanel" aria-labelledby="pills-iconprofile-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="pasien/formAddReferral" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <button class="btn btn-light btn-refreshReferral">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableMainReferral" class="display">
                                <thead>
                                    <tr>
                                        <th style="width: 100px;text-align: center;">kode</th>
                                        <th>Perujuk</th>
                                        <th style="width: 100px;text-align: center;">Nama Klinik</th>
                                        <th style="width: 100px;text-align: center;">Tipe</th>
                                        <th style="width: 100px;text-align: center;">Phone</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>kode</th>
                                        <th>Perujuk</th>
                                        <th>Nama Klinik</th>
                                        <th>Tipe</th>
                                        <th>Phone</th>
                                        <th>ID</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-iconprotipe" role="tabpanel" aria-labelledby="tipe-referral-tab">
                        <div class="ml-1 mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-title="Tambah Data" data-post-id="" data-action-url="pasien/formAddReferralTipe" data-bs-target="#form-modal">
                                Tambah
                            </button>
                            <button class="btn btn-light btn-refreshReferralTipe">Refresh</button>
                        </div>
                        <div class="table-responsive">
                            <table id="tableMainReferralTipe" class="display">
                                <thead>
                                    <tr>
                                        <th style="width: 100px;text-align: center;">kode</th>
                                        <th style="width: 100px;text-align: center;">Nama Tipe</th>
                                        <th style="width: 100px;text-align: center;">Bonus</th>
                                         <th style="width: 100px;text-align: center;">%</th>
                                         <th style="width: 100px;text-align: center;">Max</th>
                                        <th style="width: 150px;text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>kode</th>
                                        <th>Nama Klinik</th>
                                        <th>Bonus</th>
                                        <th>%</th>
                                        <th>max</th>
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
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/pasien.js') }}"></script>
@endpush