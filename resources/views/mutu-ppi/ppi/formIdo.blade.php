<form name="form_add_kontrol" id="form_add_kontrol" autocomplete="off" method="POST" action="{{ $url }}">
    @csrf
    <input type="hidden" name="id" id="id" value="{{ isset($data['id']) ? $data['id'] : '' }}">
    <input type="hidden" name="idedit" id="idedit">
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">NO Transaksi </label>
                <input type="text" class="form-control" name="no_trans" id="no_trans" value="{{ $id }}" required readonly />
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group mb-3">
                <label class="form-label">NO RM </label>
                <input type="text" class="form-control" name="no_rm" id="no_rm" value="{{ isset($data['kd_pasien']) ? $data['kd_pasien'] : '' }}"  readonly />
            </div>
        </div>
        <div class="col-sm-6">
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
                <th style="width: 90px;text-align: center;">Keterangan</th>
                <th style="width: 200px;text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>ID Sub </th>
                <th>Tanggal</th>
                <th>Nama Sub </th>
                <th>Status</th>
                <th>ID</th>
            </tr> 
        </tfoot>
        <tbody>
        </tbody>
    </table>
</div>
<script src="{{ asset('/js/ppi-ido-kontrol-form.js?v=' . rand(1, 9)) }}"></script>

