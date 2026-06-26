<form method="post" action="{{ $url }}" id="form-data-paket">
    @csrf
    <input type="hidden" name="id_paket" value="{{ $data ? $data->id : '' }}">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" class="form-control" name="nama_paket" value="{{ $data ? $data->nama_paket : '' }}" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Status Aktif</label>
                <select class="form-control" name="status" required>
                    <option value="1" {{ ($data && $data->aktif == 1) ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ ($data && $data->aktif == 0) ? 'selected' : '' }}>Non Aktif</option>
                </select>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label>Pilih Barang Logistik</label>
                <select class="form-control" id="barang_logistik_select" style="width: 100%;"></select>
            </div>
            
            <table class="table table-bordered mt-2" id="tablePaketDetail">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th style="width: 150px;">Qty</th>
                        <th style="width: 80px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($details) && count($details) > 0)
                        @foreach($details as $d)
                            @if($d->barang)
                                <tr>
                                    <td>
                                        <input type="hidden" name="barang_id[]" value="{{ $d->barang->brgId }}">
                                        {{ $d->barang->brgNama }}
                                    </td>
                                    <td>
                                        <input type="number" class="form-control form-control-sm" name="qty[]" value="{{ $d->qty }}" min="1" required>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="$(this).closest('tr').remove()"><i class="icofont icofont-trash"></i></button>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal-footer mt-3">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
        <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
</form>

<script>
$(document).ready(function() {
    $('#barang_logistik_select').select2({
        dropdownParent: $('#form-modal'),
        placeholder: 'Ketik untuk mencari barang logistik...',
        allowClear: true,
        ajax: {
            url: "{{ url('/barang-satuan/getBarangLogistik') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term // search term
                };
            },
            processResults: function (data) {
                return {
                    results: data
                };
            },
            cache: true
        }
    });

    $('#barang_logistik_select').on('select2:select', function (e) {
        var data = e.params.data;
        var id = data.id;
        var text = data.text;
        
        // Check if already exists
        var exists = false;
        $('input[name="barang_id[]"]').each(function() {
            if($(this).val() == id) {
                exists = true;
            }
        });
        
        if(!exists) {
            var row = '<tr>' +
                '<td><input type="hidden" name="barang_id[]" value="'+id+'">' + text + '</td>' +
                '<td><input type="number" class="form-control form-control-sm" name="qty[]" value="1" min="1" required></td>' +
                '<td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="$(this).closest(\'tr\').remove()"><i class="icofont icofont-trash"></i></button></td>' +
            '</tr>';
            $('#tablePaketDetail tbody').append(row);
        }
        
        // Reset select2
        $(this).val(null).trigger('change');
    });

    $('#form-data-paket').submit(function(e) {
        e.preventDefault();
        
        if($('input[name="barang_id[]"]').length == 0) {
            toastbs('Pilih minimal 1 barang logistik', 'Kesalahan', 'error');
            return false;
        }

        var form = $(this);
        var url = form.attr('action');
        $.ajax({
            type: "POST",
            url: url,
            data: form.serialize(),
            success: function(response) {
                if (response.metadata.code == 200) {
                    toastbs(response.metadata.message, 'Berhasil', 'success');
                    $('#form-modal').modal('hide');
                    $('#tableMainPaket').DataTable().ajax.reload();
                } else {
                    toastbs(response.metadata.message, 'Kesalahan', 'error');
                }
            },
            error: function(response) {
                toastbs('Terjadi kesalahan sistem', 'Kesalahan', 'error');
            }
        });
    });
});
</script>
