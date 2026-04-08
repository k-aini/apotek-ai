@php
    use App\Models\Rapat;
@endphp

<table class="table table-bordered" border="1" style="width: 100%;border-collapse: collapse;">
    <tr bgcolor='#808080'>
        <td style="width: 3%; text-align: center;">No.</td>
        <td style="width: 50%; padding-left: 6px;">Nama</td>
        <td style="width: 15%; padding-left: 6px;">Jam Masuk</td>
        <td style="width: 15%; padding-left: 6px;">Jam Keluar</td>
        <td style="width: 17%; padding-left: 6px;">Status</td>
    </tr>
    @php
        $no = 1;
    @endphp

    @foreach ($data as $val)
        @php
            $status = '';
            $waktu = Rapat::select('*')
                ->where('id_booking', $val->id_booking)
                ->first();
            // dd($request->id_booking);

            if ($val->izinkan == null) {
                if ($val->absen_masuk == null) {
                    $waktu_now = date('Y-m-d H:i:s', time());
                    if (strtotime($waktu_now) > strtotime($waktu->jam_selesai)) {
                        $status .= 'Tidak Hadir ';
                    } else {
                        $status .= 'Belum Absen ';
                    }
                } else {
                    $jam_masuk = $val->rapat->tgl . ' ' . $val->absen_masuk;
                    if (strtotime($jam_masuk) > strtotime($waktu->tgl . ' ' . $waktu->jam_mulai)) {
                        $status .= 'Telat ';
                    } else {
                        $status .= 'Sudah Absen ';
                    }
                }
            } else {
                if ($val->izinkan == 0) {
                    $status .= 'Izin Pending ';
                } else {
                    $status .= 'Di Izinkan ';
                }
            }
        @endphp

        <tr>
            <td style="text-align: center;">{{ $no }}</td>
            <td style="padding-left: 6px;">{{ $val->nama }}</td>
            <td style="padding-left: 6px;">{{ $val->absen_masuk }}</td>
            <td style="padding-left: 6px;">{{ $val->absen_keluar }}</td>
            <td style="padding-left: 6px;">{{ $status }}</td>
        </tr>
        @php
            $no++;
        @endphp
    @endforeach
</table>
