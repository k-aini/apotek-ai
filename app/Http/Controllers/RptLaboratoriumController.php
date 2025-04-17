<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;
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

    private function getData($request){
        $tgl_mulai      = Carbon::parse($request->tgl_mulai)->startOfDay()->format('Y-m-d H:i:s');
        $tgl_selesai    = Carbon::parse($request->tgl_selesai)->endOfDay()->format('Y-m-d H:i:s');
        $produkArray    = [];

        $data = DB::connection('sqlsrv_bill')
            ->table('KUNJUNGANPASIEN')
            ->join('TRANSAKSIPASIEN', 'FTNO_TRANSAKSI', '=', 'KPNO_TRANSAKSI')
            ->join('PASIEN', 'KPKD_PASIEN', '=', 'KD_PASIEN')
            ->select('KPNO_TRANSAKSI', 'KPKD_PASIEN', 'KPTGL_PERIKSA', 'JENIS_KELAMIN')
            ->where('KPKD_POLY', 'PK018')
            ->where('FTBATAL', 0)
            ->whereBetween('KPTGL_PERIKSA', [$tgl_mulai, $tgl_selesai])
            ->get();
            
        foreach ($data as $key => $val) {
            $getproduk = DB::connection('sqlsrv_bill')
                            ->table('TRANSAKSIPASIEND')
                            ->where('FDTJENISTRANSAKSI', 'DB')
                            ->where('FDTNO_TRANSAKSI', $val->KPNO_TRANSAKSI)
                            ->get();
               
            foreach ($getproduk as $produk) {
                if (!isset($produkArray[$produk->FDTKDPRODUKN])) {
                    if($val->JENIS_KELAMIN == 1){
                        $produkArray[$produk->FDTKDPRODUKN] = [
                            'namaproduk' => $produk->FDTKDPRODUKN,
                            'jumlah'     => 1,
                            'pasien'     => [],
                            'L'          => 1,
                            'P'          => 0,
                        ];
                    }
                    else if($val->JENIS_KELAMIN == 2){
                        $produkArray[$produk->FDTKDPRODUKN] = [
                            'namaproduk' => $produk->FDTKDPRODUKN,
                            'jumlah'     => 1,
                            'pasien'     => [],
                            'L'          => 0,
                            'P'          => 1,
                        ];
                    }
                }
                else{
                    $produkArray[$produk->FDTKDPRODUKN]['jumlah']++;
                    if($val->JENIS_KELAMIN == 1){
                        $produkArray[$produk->FDTKDPRODUKN]['L']++;
                    }
                    else if($val->JENIS_KELAMIN == 2){
                        $produkArray[$produk->FDTKDPRODUKN]['P']++;
                    }
                }

                if (!in_array($val->KPKD_PASIEN, $produkArray[$produk->FDTKDPRODUKN]['pasien'])) {
                    $produkArray[$produk->FDTKDPRODUKN]['pasien'][] = $val->KPKD_PASIEN;
                }
            }
        }

        return $produkArray;
    }
}
