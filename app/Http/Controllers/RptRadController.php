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

        $data = DB::connection('sqlsrv_bill')
            ->table('KUNJUNGANPASIEN')
            ->join('PASIEN', 'KPKD_PASIEN', '=', 'KD_PASIEN')
            ->join('CUSTOMER', 'KD_CUSTOMER', '=', 'CUSID')
            ->join('KELOMPOKCUSTOMER', 'KELOMPOK_ID', '=', 'FMKCUST_ID')
            ->select('KPKD_PASIEN', 'KPTGL_PERIKSA', 'NAMAPASIEN', 'TGL_LAHIR', 'CUSID', 'FMKCUST_ID', 'FMKCUSTN')
            ->where('KPKD_POLY', 'PK019')
            ->whereBetween('KPTGL_PERIKSA', [$tgl_mulai, $tgl_selesai])
            ->get();
        
        return $data;
    }
}
