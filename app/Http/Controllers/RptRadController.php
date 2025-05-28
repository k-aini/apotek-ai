<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;
use Carbon\Carbon;

class RptRadController extends Controller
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
        return view('laporan.radiologi.index', []);
    }

    public function previewData(Request $request){
        $data = $this->getData($request);
        return view('laporan.radiologi.pdf', [
            'request' => $request,
            'data'    => $data,
        ]);
    }
    
    public function previewDataTotalPas(Request $request){
        $data = $this->getDataTotalPas($request);
        return view('laporan.radiologi.pdf-totalpas', [
            'request' => $request,
            'data'    => $data,
        ]);
    }

    public function previewDataPendapatanRad(Request $request){
        $data = $this->getDataPendapatanRad($request);
        return view('laporan.radiologi.pdf-pendarad', [
            'request' => $request,
            'data'    => $data,
        ]);
    }

    public function printData(Request $request){
        $data = $this->getData($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Laporan Radiologi';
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
        $mpdf->WriteHTML(view('laporan.radiologi.pdf', [
            'request' => $request,
            'data' => $data,
        ]));

        $mpdf->Output();
    }
    
    private function getData($request){
        $tgl_mulai      = Carbon::parse($request->tgl_mulai)->startOfDay()->format('Y-m-d H:i:s');
        $tgl_selesai    = Carbon::parse($request->tgl_selesai)->endOfDay()->format('Y-m-d H:i:s');

        $subquery = DB::connection('sqlsrv_bill')
                    ->table(DB::raw('(
                        SELECT FDTNO_TRANSAKSI, UPDATERS,
                            ROW_NUMBER() OVER (PARTITION BY FDTNO_TRANSAKSI ORDER BY UPDATERS DESC) as rn
                        FROM TRANSAKSIPASIEND
                        WHERE FDTJENISTRANSAKSI = \'DB\'
                        AND FDTKDPRODUKN NOT LIKE \'%BIAYA%\'
                    ) AS latest_trans'))
                    ->where('rn', 1);

        $data = DB::connection('sqlsrv_bill')
            ->table('KUNJUNGANPASIEN')
            ->join('PASIEN', 'KPKD_PASIEN', '=', 'KD_PASIEN')
            ->join('CUSTOMER', 'KD_CUSTOMER', '=', 'CUSID')
            ->join('KELOMPOKCUSTOMER', 'KELOMPOK_ID', '=', 'FMKCUST_ID')
           ->joinSub($subquery, 'transaksi', function ($join) {
                $join->on('KPNO_TRANSAKSI', '=', 'transaksi.FDTNO_TRANSAKSI');
            })
            ->select(
                'KPKD_PASIEN',
                'KPTGL_PERIKSA',
                'NAMAPASIEN',
                'TGL_LAHIR',
                'CUSID',
                'FMKCUST_ID',
                'FMKCUSTN',
                'transaksi.UPDATERS',
                'KPNO_TRANSAKSI'
            )
            ->where('KPKD_POLY', 'PK019')
            ->orderby('KPTGL_PERIKSA', 'ASC')
            ->whereBetween('KPTGL_PERIKSA', [$tgl_mulai, $tgl_selesai])
            ->get();
        
        return $data;
    }

    private function getDataTotalPas($request){
        $tgl_mulai      = Carbon::parse($request->tgl_mulai)->startOfDay()->format('Y-m-d H:i:s');
        $tgl_selesai    = Carbon::parse($request->tgl_selesai)->endOfDay()->format('Y-m-d H:i:s');

        $data = DB::connection('sqlsrv_bill')
            ->table('TRANSAKSIPASIEN')
            ->join('PASIEN', 'FTKD_PASIEN', '=', 'KD_PASIEN')
            ->join('KELURAHAN', 'PASIEN.KD_KELURAHAN', '=', 'KELURAHAN.KD_KELURAHAN')
            ->join('KECAMATAN', 'KELURAHAN.KD_KECAMATAN', '=', 'KECAMATAN.KD_KECAMATAN')
            ->join('KABUPATEN', 'KECAMATAN.KD_KABUPATEN', '=', 'KABUPATEN.KD_KABUPATEN')
            ->select('FTKD_PASIEN', 'FTTGL_TRANSAKSI', 'KABUPATEN', 'JENIS_KELAMIN')
            ->where('FTKD_UNIT', 'PK019')
            ->where('FTBATAL', '0')
            ->whereBetween('FTTGL_TRANSAKSI', [$tgl_mulai, $tgl_selesai])
            ->get();
        
        return $data;
    }

    private function getDataPendapatanRad($request){
        $tgl_mulai      = Carbon::parse($request->tgl_mulai)->startOfDay()->format('Y-m-d H:i:s');
        $tgl_selesai    = Carbon::parse($request->tgl_selesai)->endOfDay()->format('Y-m-d H:i:s');

        $data = DB::connection('sqlsrv_bill')
            ->table('TRANSAKSIPASIEN')
            ->join('TRANSAKSIPASIEND', 'FTNO_TRANSAKSI', '=', 'FDTNO_TRANSAKSI')
            ->join('KUNJUNGANPASIEN', 'FTNO_TRANSAKSI', '=', 'KPNO_TRANSAKSI')
            ->join('DOKTER', 'KPKD_DOKTER', '=', 'FMDDOKTER_ID')
            ->join('CUSTOMER', 'KD_CUSTOMER', '=', 'CUSID')
            ->join('PASIEN', 'FTKD_PASIEN', '=', 'KD_PASIEN')
            ->select('FTKD_PASIEN', 'NAMAPASIEN', 'FTTGL_TRANSAKSI', 'FDTKDPRODUKN', 'TRANSAKSIPASIEND.USERRS', 'FMDDOKTERN', 'CUSTOMER.NAME AS CUSNAME', 'FDTHARGA', 'FDTKD_PRODUK')
            ->where('FTKD_UNIT', 'PK019')
            ->where('FTBATAL', '0')
            ->where('FDTJENISTRANSAKSI', 'DB')
            // ->where('FDTKDPRODUKN', 'NOT LIKE', '%BIAYA%')
            ->whereBetween('FTTGL_TRANSAKSI', [$tgl_mulai, $tgl_selesai])
            ->orderBy('FTTGL_TRANSAKSI', 'ASC')
            ->get();
        
        foreach ($data as $key => $value) {
            $getjenis = DB::connection('sqlsrv_bill')
            ->table('PRODUK')
            ->select('FMPKLAS_ID')
            ->where('FMPPRODUK_ID', $value->FDTKD_PRODUK)
            ->first();

            // $data->jenis = $getjenis->FMPKLAS_ID;
        }
        
        return $data;
    }
}
