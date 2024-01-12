<?php

namespace App\Http\Controllers;

use App\Models\Rptlogistik;
use App\Models\Rptlogistik_mutasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use App\Models\Unit;

class RptLogistikController extends Controller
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
        return view('laporan.rptlogistik.index', []);
    }

    public function mutasi_inout(){
        return view('laporan.rptlogistik.mutasi-inout', [
            'unit_tujuan'  => Unit::all(),
        ]);
    }
   

    public function previewData(Request $request){
        $data = $this->getData($request);
        return view('laporan.rptlogistik.pdf', [
            'data' => $data,
        ]);
    }
    public function previewDataInOut(Request $request){
        $data = $this->getDataInOut($request);
        return view('laporan.rptlogistik.pdf-inout', [
            'data'  => $data,
            
        ]);
    }
  

    public function printData(Request $request){
        $data = $this->getData($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Invoice';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1,);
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

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.rptlogistik.pdf', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }


    private function getData($request){
        $logistik = Rptlogistik::with(['jenis','supplier'])
            ->whereRaw(" brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' ")
            ->get();
        return $logistik;
    }

    public function printDataInOut(Request $request){
        $data = $this->getDataInOut($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Invoice';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1,);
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

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('laporan.rptlogistik.pdf-inout', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }


    private function getDataInOut($request){
       // dd($request->unit_tujuan);
        if($request->unit_tujuan=="All"){
            $logistik = Rptlogistik_mutasi::select(['*'])
            ->whereRaw(" tgl_mutasi BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' AND statusid= $request->status ")
            ->get();
        }
        else{
           
            $logistik = Rptlogistik_mutasi::select(['*'])
            ->whereRaw(" tgl_mutasi BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' AND statusid= $request->status AND unitTujuanId= $request->unit_tujuan" )
           // ->whereRaw('unitTujuanId', '=', $request->unit)
            ->get();
        }
       
        return $logistik; 
    }

    
}
