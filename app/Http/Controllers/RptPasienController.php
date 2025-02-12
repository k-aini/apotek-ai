<?php

namespace App\Http\Controllers;


use App\Models\PoliUmum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;

class RptPasienController extends Controller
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
        return view('laporan.pasien.index', []);
    }

    public function previewDataKeKsh(Request $request){
        $data = $this->getDataKeKsh($request);
        return view('laporan.pasien.pdf', [
            'data' => $data,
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
        $mpdf->WriteHTML(view('laporan.pasien.pdf', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    private function getDataKeKsh($request){
        // Validasi & konversi tanggal untuk memastikan format benar
        $tgl_mulai = \Carbon\Carbon::parse($request->bulan_mulai_keksh)->startOfDay()->format('Y-m-d H:i:s');
        $tgl_selesai = \Carbon\Carbon::parse($request->bulan_selesai_keksh)->endOfDay()->format('Y-m-d H:i:s');

    
        $data = DB::connection('sqlsrv_bill')->select(DB::raw("
            SELECT 
                dbo.BPJS_SCREENING.FMNO_KARTU AS no_bpjs, 
                dbo.BPJS_SCREENING.FMPASIEN_ID AS no_rm, 
                dbo.BPJS_SCREENING.FMNO_RUJUKAN AS no_rujukan, 
                dbo.POLIKLINIK.FMPKLINIKN AS nama_poli, 
                dbo.BPJS_SCREENING.FMTGL_RUJUKAN AS tgl_rujukan, 
                dbo.BPJS_SCREENING.DPJP, 
                dbo.BPJS_SCREENING.PPKRUJUK as no_faskes_perunjuk,
                dbo.DOKTER.FMDDOKTERN AS nama_dokter, 
                dbo.BPJS_SCREENING.PPKRUJUK,
                dbo.BPJS_SCREENING.PPKRUJUKN as faskes_perunjuk 
            FROM dbo.BPJS_SCREENING
            INNER JOIN dbo.DOKTER ON dbo.BPJS_SCREENING.DPJP = dbo.DOKTER.FMKD_HAFIS
            INNER JOIN dbo.PASIEN ON dbo.BPJS_SCREENING.FMPASIEN_ID = dbo.PASIEN.KD_PASIEN
            INNER JOIN dbo.POLIKLINIK ON dbo.BPJS_SCREENING.FMPOLY = dbo.POLIKLINIK.FMPKODEBPJS
            WHERE dbo.BPJS_SCREENING.FMTGL_RUJUKAN BETWEEN ? AND ?
            AND dbo.BPJS_SCREENING.PPKRUJUK <> '0173R049'
            order by dbo.BPJS_SCREENING.FMTGL_RUJUKAN
        "), [$tgl_mulai, $tgl_selesai]);
    
        return $data;
    }
    
    
}
