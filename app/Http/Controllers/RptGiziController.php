<?php

namespace App\Http\Controllers;

use App\Models\RptGizi;
use App\Models\GiziBahanInput;
use App\Models\GiziBahanOut;
use App\Models\GiziBahanRetur;
use App\Models\GiziBahanMusnah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class RptGiziController extends Controller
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
        return view('laporan.gizi.index', []);
    }

    public function mutasi_inout(){
        return view('laporan.gizi.mutasi-inout', []);
    }
   

    public function previewData(Request $request){
        $data = $this->getData($request);
        $statusText = '';
            if ($request->status == 1) {
                $statusText = 'Bahan Masuk';
            } else if ($request->status == 2) {
                $statusText = 'Bahan Keluar';
            } else if ($request->status == 3) {
                $statusText = 'Bahan Retur';
            } else {
                $statusText = 'Bahan Pemusnahan';
            }

        $jenis='';
        if ($request->jenis == 2) {
            $jenis = 'Basah';
        } else if ($request->jenis == 3) {
            $jenis = 'Kering';
        }
        else{
            $jenis = 'Basah-Kering';
        }
        return view('laporan.gizi.pdf', [
            'data' => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
            'status' => $statusText,
            'Jenis'         =>$jenis,
        ]);
    }
    public function previewDataInOut(Request $request){
        $data = $this->getDataInOut($request);
        $statusText = '';
        $mutasi='';
            if ($request->status == 1) {
                $statusText = 'Pembelian';
                $mutasi     =1;
            } else if ($request->status == 2) {
                $statusText = 'Pengeluaran';
                $mutasi     =0;
            } else if ($request->status == 3) {
                $statusText = 'Bahan Retur';
                $mutasi     =0;
            } else {
                $statusText = 'Bahan Pemusnahan';
                $mutasi     =0;
            }

            
        $jenis='';
        if ($request->jenis == 2) {
            $jenis = 'Basah';
        } else if ($request->jenis == 3) { 
            $jenis = 'Kering';
        }
        else{
            $jenis = 'Basah-Kering';
        }


        return view('laporan.gizi.pdf-inout', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
            'status'        => $statusText,
            'jenis'         =>$jenis,
            'mutasi'        => $mutasi,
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
        $mpdf->WriteHTML(view('laporan.rptgizi.pdf', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }


    private function getData($request){
        $gizi = RptGizi::with(['jenis','supplier'])
            ->whereRaw(" brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' ")
            ->get();
        return $gizi;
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

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $statusText = '';
        if ($request->status == 1) {
            $statusText = 'Pembelian';
            $mutasi     =1;
        } else if ($request->status == 2) {
            $statusText = 'Pengeluaran';
            $mutasi     =0;
        } else if ($request->status == 3) {
            $statusText = 'Bahan Retur';
            $mutasi     =0;
        } else {
            $statusText = 'Bahan Pemusnahan';
            $mutasi     =0;
        }


            if ($request->jenis == 2) {
                $jenis = 'Basah';
            } else if ($request->jenis == 3) {
                $jenis = 'Kering';
            }
            else{
                $jenis = 'Basah-Kering';
            }
        $mpdf->WriteHTML(view('laporan.gizi.pdf-inout', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
            'status'        => $statusText,
            'jenis'         =>$jenis,
            'mutasi'        =>$mutasi,

        ]));

        $mpdf->Output();
    }


    private function getDataInOut($request){
        if ($request->jenis == 2) {
            $jenis = '2,4,5';
        } else if($request->jenis == 3) {
            $jenis = '3';
        }
        else{
            $jenis = '2,3,4,5';
        }
        
        if ($request->status==1){

        
        $gizi = GiziBahanInput::select('*', 'tgl_beli as tanggal')
            ->whereRaw(" tgl_beli BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' AND validasi=1")
            ->whereRaw("gizibahan_id IN ($jenis)") 
            ->with('jenis','supplier')
            ->orderBy('tanggal', 'asc')
            ->get(); 
            
        }
        else if ($request->status==2)
        {
            $gizi = GiziBahanOut::select('*', 'tgl_keluar as tanggal')
            ->whereRaw(" tgl_keluar BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' AND validasi=1")
            ->whereRaw("gizibahan_id IN ($jenis)") 
            ->orderBy('tanggal', 'asc')
            ->get();
        }
        else if ($request->status==3)
        {
            $gizi = GiziBahanRetur::select('*' ,'tgl_retur as tanggal')
            ->whereRaw(" tgl_retur BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' AND validasi=1")
            ->whereRaw("gizibahan_id IN ($jenis)") 
            ->orderBy('tanggal', 'asc')
            ->get();
        }
        else{           
             $gizi = GiziBahanMusnah::select('*', 'tgl_musnah as tanggal')
            ->whereRaw(" tgl_musnah BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' AND validasi=1")
            ->whereRaw("gizibahan_id IN ($jenis)") 
            ->orderBy('tanggal', 'asc')
            ->get();
        }
       

        return $gizi;
    }

    
}
