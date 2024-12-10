<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <thead>
        <tr bgcolor='#808080'>
            <td>Tanggal</td>
            <td>Tindakan</td>
            <td>Nama Petugas</td>
            <td>Unit</td>
            <td>Standart</td>
            <td>Keterangan</td>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $val)
            @php
                $patuh = $val->rata_rata == 100 ? 'PATUH' : 'TIDAK';

                if($val->rata_rata != 100){
                    $details = DB::select(
                                    "SELECT 
                                        STUFF((
                                            SELECT ', ' + dbo.ppiJenisSub.jenis_nama_sub
                                            FROM dbo.ppiJenisSub
                                            INNER JOIN dbo.ppiTrnNilaiDetail ON dbo.ppiJenisSub.id = dbo.ppiTrnNilaiDetail.jenis_sub_id
                                            WHERE dbo.ppiTrnNilaiDetail.tindakan_id = :tindakan_id
                                            AND dbo.ppiTrnNilaiDetail.unit_id = :unit_id
                                            AND CAST(dbo.ppiTrnNilaiDetail.tanggal AS DATE) = :tanggal
                                            AND dbo.ppiTrnNilaiDetail.nilai = 0 
                                            AND dbo.ppiTrnNilaiDetail.jenis_id = 1
                                            FOR XML PATH('')
                                        ), 1, 2, '') AS jenis_nama_sub",
                                    [
                                        ''
                                        'tindakan_id' => $val->tindakan_id,
                                        'unit_id' => $val->unit_id,
                                        'tanggal' => $val->tanggal
                                    ]
                                );

                                // Memastikan hasil query ada dan mengakses hasilnya
                                $ket = !empty($details) ? $details[0]->jenis_nama_sub : '';

                } else {
                    $ket = ''; // Tidak ada keterangan jika rata_rata 100
                }
            @endphp

            <tr style="{{ $patuh == 'TIDAK' ? 'background-color: yellow;' : '' }}">
                <td>{{ isset($val->tanggal) ? datetime_short_id($val->tanggal) : '' }}</td>
                <td>{{ $val->pegawai->nama }}</td>
                <td>{{ $val->tindakan_nama }}</td>
                <td>{{ $val->unit->nama }}</td>
                <td>{{ $patuh }}</td>
                <td> {{$ket}}</td>
            </tr>
        @endforeach

    </tbody>
</table>
