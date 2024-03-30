<?php

namespace App\Http\Controllers;

use App\Models\LinenPembelian;
use App\Models\LinenHistory;
use App\Models\LinenStockUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class RptLinenController extends Controller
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
        return view('laporan.linen.index', []);
    }


    public function mutasi(){
        return view('laporan.linen.mutasi', [ 
            
        ]);
    }

    public function linenStock(){
        return view('laporan.linen.stock', [           
        ]);
    }
   

    public function previewDataLinen(Request $request){
        $data = $this->getData($request);
        

        
        return view('laporan.linen.pdf-linen', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewLinenStock(Request $request){
        $data = $this->getDatastock($request);
       

        
        return view('laporan.linen.pdf-stock', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewDataMutasi(Request $request){
        $data = $this->getDataMutasi($request);



        return view('laporan.linen.pdf-mutasi', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

   
  

    public function printDataTrouble(Request $request){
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
        $mpdf->WriteHTML(view('laporan.linen.pdf-linen', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printDataMutasi(Request $request){
        $data = $this->getDataMutasi($request);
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
        $mpdf->WriteHTML(view('laporan.linen.pdf-mutasi', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printLinenStock(Request $request){
        $data = $this->getDatastock($request);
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
        $mpdf->WriteHTML(view('laporan.linen.pdf-stock', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }


    private function getData($request){
        if($request->Jenis_linen==''){
            
                $data = LinenPembelian::with(['jenisSub','jenis','stock'])
                ->whereBetween('tgl_beli', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])  
                ->get();
            
           
        }
        else{
                $data = LinenPembelian::with(['jenisSub','jenis','stock'])
                ->whereBetween('tgl_beli', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('jenis_sub_id', '=', $request->Jenis_linen)
                ->get();
        }
        
        return $data;
    }

    private function getDatastock($request){
        
            if($request->unit == ''){
                $data = LinenStockUnit::with(['jenisSub','jenis','unit'])   
                ->get();
            }
            else{
                $data = LinenStockUnit::with(['jenisSub','jenis','unit'])    
                ->where('unit_id', '=', $request->unit)
                ->get();
            }
        
        return $data;
    }
    
    private function getDataMutasi($request){
        if($request->Jenis_linen==''){
            if($request->unit == ''){
                $data = LinenHistory::with(['jenisSub','jenis','unitTujuan','unitAsal'])
                ->whereBetween('tgl_serah', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->get();
            }
            else{
                $data = LinenHistory::with(['jenisSub','jenis','unitTujuan','unitAsal'])
                ->whereBetween('tgl_serah', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->where('unit_tujuan_id', '=', $request->unit)
                ->get();
            }
    
        }
        else{
            if($request->unit == ''){
                $data = LinenHistory::with(['jenisSub','jenis','unitTujuan','unitAsal'])
                ->whereBetween('tgl_serah', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('jenis_sub_id', '=', $request->Jenis_linen)
                ->get();
            }
            else {
                $data = LinenHistory::with(['jenisSub','jenis','unitTujuan','unitAsal'])
                ->whereBetween('tgl_serah', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('jenis_sub_id', '=', $request->Jenis_linen)
                ->where('unit_tujuan_id', '=', $request->unit) 
                ->get();
            }
           
        }
        
        return $data;
    }



    

    
}
