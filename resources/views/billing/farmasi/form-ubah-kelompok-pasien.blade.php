<form name="form_ubah_kelompok_pasien" id="form_ubah_kelompok_pasien" autocomplete="off" method="POST"
    action="{{ url('/billing-farmasi/updateKelompokPasien') }}">
    @csrf

    <input type="hidden" name="bukti_id" id="bukti_id" value="{{ $bukti_id }}">

    <div class="row">

        {{-- No. Bukti (readonly) --}}
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">No. Bukti</label>
                <input type="text"
                    class="form-control"
                    value="{{ $bukti_id }}"
                    readonly />
            </div>
        </div>

        {{-- Search Customer --}}
        <div class="col-sm-12">
            <div class="form-group mb-2">
                <label class="form-label">Cari Kelompok Pasien (ID / Nama)</label>
                <input type="text"
                    id="search_customer"
                    class="form-control"
                    placeholder="Ketik ID atau nama kelompok pasien..." />
                <small class="text-muted" id="search_info">Menampilkan semua kelompok pasien</small>
            </div>
        </div>

        {{-- Pilih Kelompok Pasien --}}
        <div class="col-sm-12">
            <div class="form-group mb-3">
                <label class="form-label">Kelompok Pasien <span class="text-danger">*</span></label>
                <select class="form-control" name="kd_jenis_cust" id="kd_jenis_cust" size="7">
                    <option value="">-- Tidak Ada Kelompok --</option>
                    @foreach($customers as $cus)
                        <option value="{{ $cus->CUSID }}"
                            {{ (string)$kd_jenis_cust === (string)$cus->CUSID ? 'selected' : '' }}>
                            {{ $cus->CUSID }} | {{ $cus->NAME }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Kosongkan / pilih "Tidak Ada Kelompok" jika tidak ada kelompok terkait</small>
            </div>
        </div>

        {{-- Kelompok terpilih --}}
        <div class="col-sm-12">
            <div id="selected_customer_info" class="alert alert-info py-2 mb-3" style="display:none;">
                <strong>Terpilih:</strong> <span id="selected_customer_text"></span>
            </div>
        </div>

    </div>

    <hr>
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm btn-submit">
            Simpan
        </button>
        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
            Tutup
        </button>
    </div>
</form>

<script>
$(function () {

    var $search  = $('#search_customer');
    var $select  = $('#kd_jenis_cust');
    var $info    = $('#search_info');
    var $selInfo = $('#selected_customer_info');
    var $selText = $('#selected_customer_text');

    // Simpan semua opsi asli agar bisa di-restore
    var allOptions = $select.find('option').clone();

    // Tampilkan info kelompok yang sudah terpilih saat form dibuka
    updateSelectedInfo();

    // -----------------------------------------------------------------------
    // Filter dropdown saat mengetik
    // -----------------------------------------------------------------------
    $search.on('input', function () {
        var keyword = $(this).val().toLowerCase().trim();
        var $empty  = $select.find('option[value=""]');

        $select.empty().append($empty); // selalu tampilkan opsi kosong

        var matched = 0;
        allOptions.each(function () {
            if ($(this).val() === '') return; // skip opsi kosong, sudah ditambah
            if (keyword === '' || $(this).text().toLowerCase().includes(keyword)) {
                $select.append($(this).clone());
                matched++;
            }
        });

        // Update info jumlah hasil
        if (keyword === '') {
            $info.text('Menampilkan semua kelompok pasien');
        } else {
            $info.text('Ditemukan ' + matched + ' kelompok pasien');
        }
    });

    // -----------------------------------------------------------------------
    // Update info kelompok yang terpilih
    // -----------------------------------------------------------------------
    $select.on('change', function () {
        updateSelectedInfo();
    });

    function updateSelectedInfo() {
        var selectedText = $select.find('option:selected').text().trim();
        var selectedVal  = $select.val();

        if (selectedVal && selectedVal !== '') {
            $selText.text(selectedText);
            $selInfo.show();
        } else {
            $selInfo.hide();
        }
    }

    // Auto-focus search saat form tampil
    setTimeout(function () {
        $search.focus();
    }, 200);

});
</script>

<script src="{{ asset('/js/billing-farmasi-form.js?v=') . rand(1,9) }}"></script>