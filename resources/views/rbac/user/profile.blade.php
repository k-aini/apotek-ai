@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="wrapper">
    <div class="container-fluid">
        <!-- Page-Title -->
        
        <div class="row">
            <div class="col-lg-4 col-md-4">
                <div class="card">
                    <div class="card-body">
                    <img src="{{ !empty($image) ? asset('storage/user/' . $image) : asset('storage/user/default.jpg') }}" class="img-thumbnail" style="width: 100%">
                        <!-- <img src="{{ asset('storage/user/' . $pegawai->image) }}" onerror="this.onerror=null; this.src='{{ asset('storage/user/default.jpg') }}'" class="img-thumbnail" style="width: 100%"> -->
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title font-16 mt-0">Update My Profile</h4>
                        <form name="form_edit" id="form_edit" action="{{$url}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md">
                                    <div class="form-group">
                                        <label for="">No Mitra</label>
                                        <input type="hidden" name="kdMitra" id="kdMitra" value="{{ $pegawai->kode}}" class="form-control" readonly>
                                        <input type="hidden" name="id" id="id_user" value="{{ $kode}}">
                                        <input type="text" name="id_mitra" value="{{ $pegawai->id}}" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-group">
                                        <label for="">Nama</label>
                                        <input type="text" name="nama_mitra" value="{{ $pegawai->nama }}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-group">
                                        <label for="">Jenis Mitra</label>
                                        <input type="text" name="jenis_mitra" value="{{ $pegawai->pegawaijenis->nama }}" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-group">
                                        <label for="">Gender</label>
                                        <select name="jenis_kelamin" class="form-control" required>
                                            <?php if ($pegawai->jenis_kelamin == 'P') : ?>
                                                <option value="L">Laki- Laki</option>
                                                <option value="P" selected>Perempuan</option>
                                            <?php else : ?>
                                                <option value="L" selected>Laki- Laki</option>
                                                <option value="P">Perempuan</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md">
                                    <div class="form-group">
                                        <label for="">Tanggal Lahir</label>
                                        <input class="form-control calendar" type="text" name="tgl_lahir" value="{{ $pegawai->tgl_lahir }}" required >
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-group">
                                        <label for="">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" value="{{ $pegawai->tempat_lahir }}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md">
                                    <div class="form-group">
                                        <label for="">Foto</label>
                                        <input type="file" name="foto">
                                        <input type="hidden" name="foto_lama" value="{{ $image }}">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm btn-submit">Submit</button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title font-16 mt-0">Update Password</h4>
                        <form action="{{ $urlPassword }}" id="form_pass" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="">Current Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" name="password" id="password" required>
                                    <button type="button" class="btn btn-light" onclick="togglePasswordVisibility('password')">
                                        <i class="icofont icofont-eye" id="eye-icon-password"></i>
                                    </button>
                                    <input type="hidden" class="form-control" name="old_password" value="{{Auth::user()->password}}" required>
                                    <input type="hidden" name="id" id="id_user" value="{{ $kode}}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">New Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" name="password2" id="password2" required>
                                        <div class="input-group-append">
                                        <button type="button" class="btn btn-light" onclick="togglePasswordVisibility('password2')">
                                            <i class="icofont icofont-eye" id="eye-icon-password2"></i>
                                        </button>
                                        </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm btn-submitPassword">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end container-fluid -->
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/rbac/userEdit.js?v='.rand(1,9)) }}"></script>
@endpush
