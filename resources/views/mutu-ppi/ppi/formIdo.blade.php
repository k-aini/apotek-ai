<form name="form_add_kontrol" enctype="multipart/form-data" id="form_add_kontrol" autocomplete="off" method="POST" action="{{ $url }}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <input type="hidden" name="idedit" id="idedit">
    <div class="row">
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">NO Transaksi </label>
                <input type="text" class="form-control" name="no_trans" id="no_trans" value="{{ $id }}" required readonly />
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">NO RM </label>
                <input type="text" class="form-control" name="no_rm" id="no_rm" value="{{ isset($data['kd_pasien']) ? $data['kd_pasien'] : '' }}"  readonly />
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group mb-3">
                <label class="form-label">Sumber operasi </label>
                <input type="text" class="form-control" name="sumber" id="sumber" value="{{ isset($data['asal_data']) ? $data['asal_data'] : '' }}"  readonly />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Dokter</label>
                <input type="text" class="form-control" name="dokter" id="dokter" value="{{ isset($data['nama_dokter']) ? $data['nama_dokter'] : '' }}"  readonly />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">Tanggal Kontrol</label>
                <input type="text" class="form-control calendar" name="tgl" id="tgl" value="{{ isset($data['tanggal']) ? $data['tanggal'] : date('d-m-Y') }}" required />
            </div>
        </div>

        <div class="mb-12">
            <label for="image" class="form-label">Foto <small style="color: red;">*jika ada</small></label>
            <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image[]" multiple onchange="previewImages(this)">
            @error('image')
                <div class="invalid-feedback"></div>
            @enderror
        </div>
        <div class="col-sm-12">
            <div id="image-preview" style="display: flex; flex-wrap: wrap; gap: 10px;"></div>
        </div>
        <div class="col-sm-12">
            <div class="form-group mb-12">
                <label class="form-label">Kondisi Pasien</label>
                <table class="table table-bordered">
                    <thead>
                        <tr> 
                            <th>Parameter</th>
                            <th>Jawaban</th>
                            <th>Parameter</th>
                            <th>Jawaban</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Demam</td>
                            <td>
                                <div class="btn-group" data-bs-toggle="buttons">
                                    <div class="btn btn-primary">
                                        <div class="radio radio-secondary">
                                            <input id="demam1" type="radio" name="demam" value="1">
                                            <label for="demam1">Iya</label>
                                        </div>
                                    </div>
                                    <div class="btn btn-primary active">
                                        <div class="radio radio-secondary">
                                            <input id="demam2" type="radio" name="demam" value="0" checked="">
                                            <label for="demam2">Tidak</label>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>Luka</td>
                            <td>
                                <div class="btn-group" data-bs-toggle="buttons">
                                    <div class="btn btn-primary">
                                        <div class="radio radio-secondary">
                                            <input id="luka1" type="radio" name="luka" value="1">
                                            <label for="luka1">Baik</label>
                                        </div>
                                    </div>
                                    <div class="btn btn-primary active">
                                        <div class="radio radio-secondary">
                                            <input id="luka2" type="radio" name="luka" value="0" checked="">
                                            <label for="luka2">Tidak</label>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Pus</td>
                            <td>
                                <div class="btn-group" data-bs-toggle="buttons">
                                    <div class="btn btn-primary">
                                        <div class="radio radio-secondary">
                                            <input id="pus1" type="radio" name="pus" value="1">
                                            <label for="pus1">Iya</label>
                                        </div>
                                    </div>
                                    <div class="btn btn-primary active">
                                        <div class="radio radio-secondary">
                                            <input id="pus2" type="radio" name="pus" value="0" checked="">
                                            <label for="pus2">Tidak</label>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>Darah</td>
                            <td>
                                <div class="btn-group" data-bs-toggle="buttons">
                                    <div class="btn btn-primary">
                                        <div class="radio radio-secondary">
                                            <input id="darah1" type="radio" name="darah" value="1">
                                            <label for="darah1">Iya</label>
                                        </div>
                                    </div>
                                    <div class="btn btn-primary active">
                                        <div class="radio radio-secondary">
                                            <input id="darah2" type="radio" name="darah" value="0" checked="">
                                            <label for="darah2">Tidak</label>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Bengkak</td>
                            <td>
                                <div class="btn-group" data-bs-toggle="buttons">
                                    <div class="btn btn-primary">
                                        <div class="radio radio-secondary">
                                            <input id="bengkak1" type="radio" name="bengkak" value="1">
                                            <label for="bengkak1">Iya</label>
                                        </div>
                                    </div>
                                    <div class="btn btn-primary active">
                                        <div class="radio radio-secondary">
                                            <input id="bengkak2" type="radio" name="bengkak" value="0" checked="">
                                            <label for="bengkak2">Tidak</label>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>Kemerahan</td>
                            <td>
                                <div class="btn-group" data-bs-toggle="buttons">
                                    <div class="btn btn-primary">
                                        <div class="radio radio-secondary">
                                            <input id="kemerahan1" type="radio" name="kemerahan" value="1">
                                            <label for="kemerahan1">Iya</label>
                                        </div>
                                    </div>
                                    <div class="btn btn-primary active">
                                        <div class="radio radio-secondary">
                                            <input id="kemerahan2" type="radio" name="kemerahan" value="0" checked="">
                                            <label for="kemerahan2">Tidak</label>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Jahitan</td>
                            <td>
                                <div class="btn-group" data-bs-toggle="buttons">
                                    <div class="btn btn-primary">
                                        <div class="radio radio-secondary">
                                            <input id="jahitan1" type="radio" name="jahitan" value="1">
                                            <label for="jahitan1">Kering</label>
                                        </div>
                                    </div>
                                    <div class="btn btn-primary active">
                                        <div class="radio radio-secondary">
                                            <input id="jahitan2" type="radio" name="jahitan" value="0" checked="">
                                            <label for="jahitan2">Tidak</label>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
</div>

        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Keterangan</label>
                <textarea rows="3" class="form-control" name="keterangan" id="keterangan">{{ isset($data['keterangan']) ? $data['keterangan'] : '' }}</textarea>
            </div>
        </div>
        
    </div>
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">Simpan</button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">Tutup</button>
    </div>
</form>

<div class="table-responsive mt-3">
    <table id="tableDetailKontrol" class="display">
        <thead>
            <tr>
                <th style="width: 90px;text-align: center;">ID</th>
                <th style="width: 90px;text-align: center;">Tanggal</th>
                <th style="text-align: center;">Kontrol ke </th>
                <th>kondisi</th>
                <th style="width: 90px;text-align: center;">Keterangan</th>
                <th >Gambar</th>
                <th style="width: 200px;text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>ID Sub </th>
                <th>Tanggal</th>
                <th>Nama Sub </th>
                <th>kondisi</th>
                <th>Status</th>
                <th >Gambar</th>
                <th>ID</th>
            </tr> 
        </tfoot>
        <tbody>
        </tbody>
    </table>
</div>
<script src="{{ asset('/js/ppi-ido-kontrol-form.js?v=' . rand(1, 9)) }}"></script>

