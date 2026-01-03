<style>
    .content-area {
        /* Coba gunakan 16px atau 18px untuk ukuran sedang yang terbaca */
        font-size: 11px !important; 
        width: 100%;
    }
    .hasil-pemeriksaan {
        display: block; /* Pastikan ini bukan table-cell */
        width: 100%;
        white-space: pre-wrap; 
        text-align: justify;
        /* Tambahkan margin agar tidak menempel header */
        margin-top: 10px; 
    }

    .ttd-container {
        page-break-inside: avoid;
        margin-top: 50px;
    }
    
    /* Teknik Widow/Orphan: Memaksa pindah halaman jika sisa ruang terlalu sedikit */
    .force-break {
        page-break-before: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        page-break-inside: auto;
    }
</style>

<div class="content-area">
    <div class="hasil-pemeriksaan">
        {!! nl2br(e($data[0]->GDTHASIL)) !!}
    </div>

    <div class="ttd-container">
        <table width="100%">
            <tr>
                <td width="60%"></td>
                <td width="40%" align="center" style="font-size: 10pt;"> {{-- Mengatur font area TTD secara umum --}}
                    Semarang, {{ \Carbon\Carbon::parse($data[0]->KPTGL_PERIKSA)->format('d F Y') }}<br>
                    Dokter Pemeriksa,<br>
                    
                    @if(isset($ttd) && file_exists($ttd))
                        <img src="{{ $ttd }}" width="70" style="margin: 5px 0;">
                    @else
                        <div style="height: 70px;"></div>
                    @endif
                    
                    <br>
                    <strong style="font-size: 10pt;">( {{ $data[0]->FMDDOKTERN }} )</strong>
                </td>
            </tr>
        </table>
    </div>
</div>