<form name="form_add" id="form_add" autocomplete="off" method="POST" >
    @csrf
    <div class="row">
        <div class="row">    
            <div class="col-sm-4">
                <div class="mb-3">
                    <label class="form-label">Jenis OK<small>(wajib)</small></label>
                    <select class="form-control" name="jenis_ok_ex" id="jenis_ok_ex">
                        <option value="">-- Pilih Jenis Ok --</option>
                        <option value="OK">Operatie Kamer (OK)</option>
                        <option value="VK">Verlos Kamer (VK)</option>
                        <option value="RJ">Rawat Jalan</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="mb-3">
                    <label class="col-form-label">Bulan</label>
                    <input type="text" id="bulan_tahun_ido_ex" class="datepicker-here form-control digits" data-language="en" data-min-view="months" data-view="months" data-date-format="mm-yyyy" name="bulan_tahun_ido_ex" value="{{ date('m-Y') }}" required>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="mb-3">
                    <label class="col-form-label">Transfer</label>
                    <button type="button" class="btn btn-primary btn-export">Export</button>
                </div>
            </div>
            
        </div>
        <div class="table-responsive">
            <table id="tableExIdo" class="display">
                <thead>
                    <tr>
                        <th>Nama Pasien</th>
                        <th>RM</th>
                        <th>Dokter</th>
                        <th>Tanggal</th>
                        <th>Diagnosa</th>
                        <th>Tindakan</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>ANTIBIOTIK</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Nama Pasien</th>
                        <th>RM</th>
                        <th>Dokter</th>
                        <th>Tanggal</th>
                        <th>Diagnosa</th>
                        <th>Tindakan</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>ANTIBIOTIK</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </tfoot>
                <tbody></tbody>
            </table>
        </div>
    </div>
</form>

<script src="{{  asset('/js/ppi-exIdo.js?v=') . rand(1,9) }}"></script>
