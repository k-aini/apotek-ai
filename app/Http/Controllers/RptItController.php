<?php

namespace App\Http\Controllers;

use App\Models\ItDailyActivity;
use App\Models\ItTrouble;
use App\Models\ItMaintenace;
use App\Models\ItTroubleJenisAplikasi;
use App\Models\ItTroubleData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class RptItController extends Controller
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
        return view('laporan.it.index', []);
    }


    public function maintenance(){
        return view('laporan.it.maintenance', [ 
            
        ]);
    }

    public function troubleData(){
        return view('laporan.it.trouble-data', [  
            'ItTroubleJenisAplikasi'    => ItTroubleJenisAplikasi::all(),          
        ]);
    }
   
    public function daily(){
        return view('laporan.it.daily', [         
        ]);
    }

    public function previewDataTrouble(Request $request){
        $data = $this->getData($request);
        $jenisText = '';
            if ($request->jenis == 'CPU') {
                $jenisText = 'Bahan Masuk';
            } else if ($request->jenis == 'MONITOR') {
                $jenisText = 'Bahan Keluar';
            } else if ($request->jenis == 'KEYBOARD') {
                $jenisText = 'Bahan Retur';
            } else {
                $jenisText = 'ALL';
            }

        
        return view('laporan.it.pdf-trouble', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
            'status'        => $jenisText,
        ]);
    }

    public function previewDataTroubleData(Request $request){
        $data = $this->getDataAplikasi($request);
       

        
        return view('laporan.it.pdf-trouble-data', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewDataMaintenance(Request $request){
        $data = $this->getDataMaintenance($request);



        return view('laporan.it.pdf-maintenance', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewDataDaily(Request $request){
        $data = $this->getDataDaily($request); 
        return view('laporan.it.pdf-daily', [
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
        $mpdf->WriteHTML(view('laporan.it.pdf-trouble', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printDataMaintenance(Request $request){
        $data = $this->getDataMaintenance($request);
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
        $mpdf->WriteHTML(view('laporan.it.pdf-maintenance', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printDataDaily(Request $request){
        $data = $this->getDataDaily($request);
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
        $mpdf->WriteHTML(view('laporan.it.pdf-daily', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }


    private function getData($request){
        if($request->jenis=='ALL'){
            if($request->unit == ''){
                $data = ItTrouble::with(['DetailBarang','unit','ruangan'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->get();
            }
            else{
                $data = ItTrouble::with(['DetailBarang','unit','ruangan'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->where('unit_id', '=', $request->unit)
                ->get();
            }
           
        }
        else{
            if($request->unit == ''){
                $data = ItTrouble::with(['DetailBarang','unit','ruangan'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama_barang', 'like', '%' . trim($request->jenis) . '%')
                ->get();
            }
            else {
                $data = ItTrouble::with(['DetailBarang','unit','ruangan'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama_barang', 'like', '%' . trim($request->jenis) . '%')
                ->where('unit_id', '=', $request->unit) 
                ->get();
            }
           
        }
        
        return $data;
    }

    private function getDataAplikasi($request){
        if($request->jenis=='ALL'){
            if($request->unit == ''){
                $data = ItTroubleData::with(['aplikasi','unit','faktor'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->get();
            }
            else{
                $data = ItTroubleData::with(['aplikasi','unit','faktor'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->where('unit_id', '=', $request->unit)
                ->get();
            }
           
        }
        else{
            if($request->unit == ''){
                $data = ItTroubleData::with(['aplikasi','unit','faktor'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('aplikasi_id', 'like', '%' . trim($request->jenis) . '%')
                ->get();
            }
            else {
                $data = ItTroubleData::with(['aplikasi','unit','faktor'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('aplikasi_id', 'like', '%' . trim($request->jenis) . '%')
                ->where('unit_id', '=', $request->unit) 
                ->get();
            }
           
        }
        
        return $data;
    }
    
    private function getDataMaintenance($request){
        if($request->jenis=='ALL'){
            if($request->unit == ''){
                $data = ItMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->get();
            }
            else{
                $data = ItMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->where('unit_id', '=', $request->unit)
                ->get();
            }
    
        }
        else{
            if($request->unit == ''){
                $data = ItMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama', 'like', '%' . trim($request->jenis) . '%')
                ->get();
            }
            else {
                $data = ItMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama', 'like', '%' . trim($request->jenis) . '%')
                ->where('unit_id', '=', $request->unit) 
                ->get();
            }
           
        }
        
        return $data;
    }

    private function getDataDaily($request){
        if($request->jenis=='ALL'){
            if($request->unit == ''){
                $data = ItDailyActivity::with(['DetailBarang','unit','ruangan'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])  
                ->orderBy('tanggal')
                ->orderBy('tindakan_by')   
                ->get();
            }
            else{
                $data = ItDailyActivity::with(['DetailBarang','unit','ruangan'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->where('unit_id', '=', $request->unit)
                ->get();
            }
           
        }
        else{
            if($request->unit == ''){
                $data = ItDailyActivity::with(['DetailBarang','unit','ruangan'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('jenis', '=', $request->jenis )
                ->get();
            }
            else {
                $data = ItDailyActivity::with(['DetailBarang','unit','ruangan'])
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('jenis', '=', $request->jenis )
                ->where('unit_id', '=', $request->unit) 
                ->get();
            }
           
        }
        
        return $data;
    }



    

    
}
