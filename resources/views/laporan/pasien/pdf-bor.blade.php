@php
    $rows        = $data['rows']   ?? [];
    $totals      = $data['totals'] ?? [];
    $kamar_label = $kamar_label ?? 'ALL';
    $tgl_mulai   = $request->tgl_mulai_bor  ?? '-';
    $tgl_selesai = $request->tgl_selesai_bor ?? '-';

    // Kumpulkan nama bulan unik untuk header group
    $months = collect($rows)->pluck('bulan')->unique()->values();
@endphp

<style>
    .tbl-sensus { width:100%; border-collapse:collapse; font-size:11px; font-family:Arial,sans-serif; }
    .tbl-sensus th, .tbl-sensus td { border:1px solid #000; padding:3px 4px; }
    .bg-header  { background-color:#FFFF00; font-weight:bold; text-align:center; }
    .bg-group   { background-color:#FFFF00; font-weight:bold; }
    .bg-data    { background-color:#FFB6C1; }
    .bg-total   { background-color:#FFFF00; font-weight:bold; }
    .txt-red    { color:#CC0000; font-weight:bold; text-align:center; }
    .txt-center { text-align:center; }
    .border-left-thick { border-left:3px solid #008000 !important; }
</style>

<table class="tbl-sensus">

    {{-- Baris nama bulan (group header) --}}
    @foreach($months as $bln)
    <tr>
        <td colspan="10" class="bg-group" style="padding:3px 6px;">{{ $bln }}</td>
    </tr>
    @endforeach

    {{-- Header baris 1 --}}
    <tr class="bg-header">
        <th rowspan="3" style="vertical-align:middle; width:6%;">TANGGAL</th>
        <th rowspan="3" style="vertical-align:middle; width:9%;">BULAN</th>
        <th rowspan="3" style="vertical-align:middle; width:9%;">Kamar</th>
        <th rowspan="3" style="vertical-align:middle; width:9%;">PASIEN AWAL</th>
        <th rowspan="3" style="vertical-align:middle; width:9%;">PASIEN MASUK</th>
        <th colspan="3">PASIEN KELUAR</th>
        <th rowspan="3" class="border-left-thick" style="vertical-align:middle; width:11%;">TOTAL PASIEN KELUAR (H+M)</th>
        <th rowspan="3" style="vertical-align:middle; width:9%;">PASIEN SISA</th>
    </tr>

    {{-- Header baris 2 --}}
    <tr class="bg-header">
        <th rowspan="2" style="vertical-align:middle; width:8%;">HIDUP</th>
        <th colspan="2">MATI</th>
    </tr>

    {{-- Header baris 3 --}}
    <tr class="bg-header">
        <th style="width:9%;">&le; 48 JAM</th>
        <th style="width:9%;">&ge; 48 JAM</th>
    </tr>

    {{-- Baris data --}}
    @forelse($rows as $row)
    <tr class="bg-data">
        <td class="txt-center">{{ $row['tanggal'] }}</td>
        <td class="txt-red">{{ $row['bulan'] }}</td>
        <td class="txt-red">{{ $kamar_label }}</td>
        <td class="txt-center">{{ $row['pasien_awal'] }}</td>
        <td class="txt-center">{{ $row['pasien_masuk'] }}</td>
        <td class="txt-center">{{ $row['keluar_hidup'] }}</td>
        <td class="txt-center">{{ $row['mati_le48'] }}</td>
        <td class="txt-center">{{ $row['mati_gt48'] }}</td>
        <td class="txt-center border-left-thick">{{ $row['total_keluar'] }}</td>
        <td class="txt-center">{{ $row['pasien_sisa'] }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="10" style="text-align:center; color:#999; padding:8px;">Tidak ada data</td>
    </tr>
    @endforelse

    {{-- Baris total --}}
    <tr class="bg-total">
        <td colspan="3" style="text-align:center;">TOTAL</td>
        <td class="txt-center">{{ $totals['tot_awal']   ?? 0 }}</td>
        <td class="txt-center">{{ $totals['tot_masuk']  ?? 0 }}</td>
        <td class="txt-center">{{ $totals['tot_hidup']  ?? 0 }}</td>
        <td class="txt-center">{{ $totals['tot_le48']   ?? 0 }}</td>
        <td class="txt-center">{{ $totals['tot_gt48']   ?? 0 }}</td>
        <td class="txt-center border-left-thick">{{ $totals['tot_keluar'] ?? 0 }}</td>
        <td class="txt-center">{{ $totals['tot_sisa']   ?? 0 }}</td>
    </tr>

</table>
