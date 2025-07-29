<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td>Tanggal</td>
        <td>Asal data</td>
        <td>Ido/Tidak</td>
        <td>No RM</td>
        <td>Dokter</td>
        <td>SP</td>
        <td>Diagnosa</td>
        <td>Tindakan</td>
        <td>Kontrol</td> 
    </tr>
    
    @foreach($data as $val)
    @php
        $ido = $val->ido == 0 ? 'TIDAK' : 'IDO';

        if ($val->kontrol && $val->kontrol->isNotEmpty()) {
            $kontrols = $val->kontrol->map(function($kontrol, $index) {
                return 'kontrol-' . ($index + 1) . '=' . implode(', ', [
                    'demam=' . ($kontrol->demam == 1 ? 'iya' : 'tidak'),
                    'luka=' . ($kontrol->luka == 1 ? 'baik' : 'tidak'),
                    'pus=' . ($kontrol->pus == 1 ? 'iya' : 'tidak'),
                    'darah=' . ($kontrol->darah == 1 ? 'iya' : 'tidak'),
                    'bengkak=' . ($kontrol->bengkak == 1 ? 'iya' : 'tidak'),
                    'kemerahan=' . ($kontrol->kemerahan == 1 ? 'iya' : 'tidak'),
                    'jahitan=' . ($kontrol->jahitan == 1 ? 'basah' : 'kering')
                ]);
            });

            $kontrolStrings = $kontrols->implode(' | '); 
        } else {
            $kontrolStrings = 'Tidak ada data kontrol';
        }
    @endphp
    <tr>
        <td>{{ isset($val->tanggal) ? datetime_short_id($val->tanggal) : '' }}</td>
        <td>{{$val->asal_data}}</td>
        <td>{{$ido}}</td>
        <td>{{$val->kd_pasien }}</td>
        <td>{{$val->nama_dokter }}</td>
        <td>{{$val->spesialisasi_nama }}</td>
        <td>{{ $val->diagnosa }}</td>
        <td>{{ $val->tindakan }}</td>
        <td>{{ $kontrolStrings }}</td>
    </tr>
    @endforeach

    {{-- Baris total jumlah data --}}
    <tr bgcolor='#f0f0f0' style="font-weight: bold;">
        <td colspan="7" align="left">Total Data:</td>
        <td>{{ count($data) }}</td>
    </tr>
</table>
