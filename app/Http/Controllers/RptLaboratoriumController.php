<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class RptLaboratoriumController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(){
        return view('laporan.laborat.index', []);
    }

     public function formCetakGDT(){
         return view('laporan.laborat.form', [
            'url'      => url('/rptlab/cetakDataGDT'),
        ]);
    }

    public function previewData(Request $request){
        $data = $this->getData($request);
        return view('laporan.laborat.pdf', [
            'request' => $request,
            'data'    => $data,
        ]);
    }

    public function printData(Request $request){
        $data = $this->getData($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Laporan Trend Penyakit';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My KSH Semarang', 'Jl. Puri Anjasmoro No.G1 / 28, Tawangsari', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/images/logo-watermark.png'), 0.1,);
        $mpdf->showWatermarkImage = true;

        $mpdf->SetHTMLFooter('
        <table width="100%">
            <tr>
                <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
            </tr>
        </table>');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'Legal';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.laborat.pdf', [
            'request' => $request,
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function cetakDataGDT(Request $request){
        $data = $this->getDataGDT($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Hasil Pemeriksaan GDT '.$data[0]->GDTNO_TRANSAKSI;
        $mpdf = new Mpdf([
            'tempDir' => storage_path('framework'),
            'default_font' => 'Arial',
            'format' => 'A4',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 60,    // Sesuaikan dengan tinggi Kop + Info Pasien
            'margin_bottom' => 30,
            'margin_header' => 5,
            'margin_footer' => 10,
            'shrink_tables_to_fit' => 0,
        ]);

        $mpdf->SetTitle($title);

        $headerHtml = '
        <div style="text-align: center;">
            <img src="' . public_path("storage/image/kop_atas_bintang1.jpg") . '" style="width: 100%;">
        </div>

        <table width="100%" style="font-size: 8pt; border: 1px solid #000; padding: 5px; border-collapse: collapse;">
            <tr>
                <td width="15%" style="border-bottom: 1px solid #000;">NO. RM</td>
                <td width="35%" style="border-bottom: 1px solid #000;">: ' . $data[0]->KPKD_PASIEN . '</td>
                <td width="20%" style="border-bottom: 1px solid #000;">TGL. PERIKSA</td>
                <td width="30%" style="border-bottom: 1px solid #000;">: ' . \Carbon\Carbon::parse($data[0]->FTTGL_TRANSAKSI)->format('d F Y') . '</td>
            </tr>
            <tr>
                <td>NAMA</td>
                <td><strong>: ' . $data[0]->NAMAPASIEN . '</strong></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>TGL. LAHIR</td>
                <td>: ' . \Carbon\Carbon::parse($data[0]->TGL_LAHIR)->format('d F Y') . '</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td valign="top">ALAMAT</td>
                <td colspan="3">: ' . $data[0]->ALAMAT . '</td>
            </tr>
        </table>
        
        <div style="text-align: center; font-weight: bold; margin-top: 10px; border: 1px solid #000; padding: 3px;">
            HASIL PEMERIKSAAN LABORATORIUM GULA DARAH TEPI
        </div>';
        $mpdf->SetHTMLHeader($headerHtml);

        $footer = '
        <table width="100%" style="border-top: 1px solid #000; font-size: 9pt;">
            <tr>
                <td width="70%">Dicetak: {DATE d F Y H:i:s} | Oleh: ' . Auth::user()->name . '</td>
                <td width="30%" style="text-align: right;">Halaman {PAGENO} dari {nbpg}</td>
            </tr>
        </table>';
        $mpdf->SetHTMLFooter($footer);

        $mpdf->SetAutoPageBreak(true, 35);

        $ttd = DB::table('TTD_LAB')->where('name', '=', $data[0]->FMDDOKTERN)->first();

        $html = view('laporan.laborat.pdfgdt', [
            'data'      => $data,
            'ttd'       => public_path("storage/itDaily/lab/".$ttd->QR),
        ])->render();

        $mpdf->WriteHTML($html);
        $mpdf->Output($title . ".pdf", 'I');
    }

    public function tableListPasien(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = DB::connection('sqlsrv_bill')
            ->table('LAB_HASIL_GDT')
            ->join('TRANSAKSIPASIEN', 'FTNO_TRANSAKSI', '=', 'GDTNO_TRANSAKSI')
            ->join('PASIEN', 'FTKD_PASIEN', '=', 'KD_PASIEN')
            ->join('KUNJUNGANPASIEN', 'GDTNO_TRANSAKSI', '=', 'KPNO_TRANSAKSI')
            ->join('DOKTER', 'KPKD_DOKTER', '=', 'FMDDOKTER_ID')
            ->where('KPKD_POLY', 'PK018')
            ->where('FTBATAL', 0)
            ->orderBy('FTTGL_TRANSAKSI', 'DESC')
            ->get();

        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="printGDT(\'' . $data->GDTNO_TRANSAKSI . '\');" style="color:blue;" title="Print Hasil Pemeriksaan GDT"><center><i class="icon-printer"></i></center></a>'.
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function previewDataWaktuTunggu(Request $request){
        $data = $this->getDataWaktuTunggu($request);
        return view('laporan.laborat.preview-waktutunggu', [
            'request' => $request,
            'data'    => $data,
        ]);
    }

    private function getDataWaktuTunggu($request){
        $tgl_mulai   = Carbon::parse($request->tgl_mulai_wt)->startOfDay()->format('Y-m-d H:i:s');
        $tgl_selesai = Carbon::parse($request->tgl_selesai_wt)->endOfDay()->format('Y-m-d H:i:s');
        $filter_asal = $request->filter_asal_wt ?? '0';

        $query = DB::connection('sqlsrv_bill')
            ->table('LAB_HASIL')
            ->join('TRANSAKSIPASIEN', 'MLHNO_TRANSAKSI', '=', 'FTNO_TRANSAKSI')
            ->join('PASIEN', 'FTKD_PASIEN', '=', 'KD_PASIEN')
            ->join('KUNJUNGANPASIEN', 'MLHNO_TRANSAKSI', '=', 'KPNO_TRANSAKSI')
            ->select(
                'MLHNO_TRANSAKSI',
                'FTKD_PASIEN',
                'NAMAPASIEN',
                DB::raw("CAST(FTTGL_TRANSAKSI AS DATE)                                      AS TGL_TRANSAKSI"),
                DB::raw("CONVERT(varchar(5), KPJAM_MASUK, 108)                              AS JAM_MULAI"),
                DB::raw("
                    CASE
                        WHEN ISDATE(FTUPDATE_VALIDASI) = 1
                        THEN CONVERT(varchar(5), CONVERT(datetime, FTUPDATE_VALIDASI), 108)
                        ELSE NULL
                    END AS JAM_SELESAI
                "),
                DB::raw("
                    CASE
                        WHEN ISDATE(FTUPDATE_VALIDASI) = 1 AND KPJAM_MASUK IS NOT NULL
                        THEN DATEDIFF(MINUTE,
                            CAST(CONVERT(varchar(10), FTTGL_TRANSAKSI, 120) + ' ' + CONVERT(varchar(8), KPJAM_MASUK, 108) AS datetime),
                            CONVERT(datetime, FTUPDATE_VALIDASI)
                        )
                        ELSE NULL
                    END AS MENIT_TUNGGU
                ")
            )
            ->whereBetween('FTTGL_TRANSAKSI', [$tgl_mulai, $tgl_selesai])
            ->where('FTBATAL', 0);

        if ($filter_asal === 'rj') {
            $query->where('MLHNO_TRANSAKSI', 'LIKE', 'LRJ%');
        } elseif ($filter_asal === 'ri') {
            $query->where('MLHNO_TRANSAKSI', 'LIKE', 'LRI%');
        } elseif ($filter_asal === 'bpl') {
            $query->where('MLHNO_TRANSAKSI', 'LIKE', 'BPL%');
        }

        return $query->orderBy('FTTGL_TRANSAKSI', 'ASC')->get();
    }

    private function getData($request){
        $tgl_mulai      = Carbon::parse($request->tgl_mulai)->startOfDay()->format('Y-m-d H:i:s');
        $tgl_selesai    = Carbon::parse($request->tgl_selesai)->endOfDay()->format('Y-m-d H:i:s');
        $filter_from    = $request->filter_from ?? 1;
        $produkArray    = [];
        // ALL 1: NOT LIKE '' | RJ 2: NOT LIKE '%LRI%'' | RI 3: LIKE '%LRI%''
        $filter = '';
        if ($filter_from == 2 || $filter_from == 3) {
            $filter = '%RI%';
        }

        $data = DB::connection('sqlsrv_bill')
            ->table('KUNJUNGANPASIEN')
            ->join('TRANSAKSIPASIEN', 'FTNO_TRANSAKSI', '=', 'KPNO_TRANSAKSI')
            ->join('PASIEN', 'KPKD_PASIEN', '=', 'KD_PASIEN')
            ->select('KPNO_TRANSAKSI', 'KPKD_PASIEN', 'KPTGL_PERIKSA', 'JENIS_KELAMIN')
            ->where('KPKD_POLY', 'PK018')
            ->where('FTBATAL', 0)
            ->where('FTNO_TRANSAKSI', ($filter_from == 3? 'LIKE' : 'NOT LIKE'), $filter)
            ->whereBetween('KPTGL_PERIKSA', [$tgl_mulai, $tgl_selesai])
            ->get();
            
        foreach ($data as $key => $val) {
            $getproduk = DB::connection('sqlsrv_bill')
                            ->table('TRANSAKSIPASIEND')
                            ->where('FDTJENISTRANSAKSI', 'DB')
                            ->where('FDTNO_TRANSAKSI', $val->KPNO_TRANSAKSI)
                            ->get();
               
            foreach ($getproduk as $produk) {
                $kodeProduk = $produk->FDTKDPRODUKN;
                $qty = (int) $produk->FDTQTY;
                $jenisKelamin = $val->JENIS_KELAMIN;
                $harga = $produk->FDTDEBET;

                if (!isset($produkArray[$kodeProduk])) {
                    $produkArray[$kodeProduk] = [
                        'namaproduk' => $kodeProduk,
                        'jumlah'     => $qty,
                        'harga_satuan' => $harga,
                        'pasien'     => [
                            'L' => [],
                            'P' => [],
                        ],
                        'L'          => ($jenisKelamin == 1) ? $qty : 0,
                        'P'          => ($jenisKelamin == 2) ? $qty : 0,
                    ];
                } else {
                    $produkArray[$kodeProduk]['jumlah'] += $qty;
                    if ($jenisKelamin == 1) {
                        $produkArray[$kodeProduk]['L'] += $qty;
                    } elseif ($jenisKelamin == 2) {
                        $produkArray[$kodeProduk]['P'] += $qty;
                    }
                }

                $kodePasien = $val->KPKD_PASIEN;
                if ($jenisKelamin == 1 && !in_array($kodePasien, $produkArray[$kodeProduk]['pasien']['L'])) {
                    $produkArray[$kodeProduk]['pasien']['L'][] = $kodePasien;
                } elseif ($jenisKelamin == 2 && !in_array($kodePasien, $produkArray[$kodeProduk]['pasien']['P'])) {
                    $produkArray[$kodeProduk]['pasien']['P'][] = $kodePasien;
                }
            }
        }

        return $produkArray;
    }

    private function getDataGDT($request){
        $data = DB::connection('sqlsrv_bill')
            ->table('LAB_HASIL_GDT')
            ->join('TRANSAKSIPASIEN', 'FTNO_TRANSAKSI', '=', 'GDTNO_TRANSAKSI')
            ->join('PASIEN', 'FTKD_PASIEN', '=', 'KD_PASIEN')
            ->join('KUNJUNGANPASIEN', 'GDTNO_TRANSAKSI', '=', 'KPNO_TRANSAKSI')
            ->join('DOKTER', 'KPKD_DOKTER', '=', 'FMDDOKTER_ID')
            ->where('FTBATAL', 0)
            ->where('GDTNO_TRANSAKSI', '=', $request->idRad)
            ->orderBy('FTTGL_TRANSAKSI', 'DESC')
            ->get();
        return $data;        
    }
}
