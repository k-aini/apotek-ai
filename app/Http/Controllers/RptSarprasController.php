<?php

namespace App\Http\Controllers;

use App\Models\AtemMaintenace;
use App\Models\SarprasTrouble;
use App\Models\SarprasMaintenace;
use App\Models\ItTroubleJenisAplikasi;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class RptSarprasController extends Controller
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
        return view('laporan.sarpras.index', [
            'jenis' => SarprasTrouble::select('nama_barang')
                                    ->where('is_medis',0)
                                    ->groupBy('nama_barang')
                                    ->get(),
        ]);
    }


    public function maintenance(){
        return view('laporan.sarpras.maintenance', [ 
            'jenis' => SarprasMaintenace::select('nama')
                                ->groupBy('nama')
                                ->get(),
        ]);
    }

    public function maintenanceAtem(){
        return view('laporan.sarpras.maintenance-atem', [ 
            'jenis' => AtemMaintenace::select('nama')
                                ->groupBy('nama')
                                ->get(),
        ]);
    }

    public function troubleData(){
        return view('laporan.sarpras.trouble-data', [  
            'ItTroubleJenisAplikasi'    => ItTroubleJenisAplikasi::all(),          
        ]);
    }

    
    public function troubleDataMedis(){
        return view('laporan.sarpras.trouble-data-medis', [
            'jenis' => SarprasTrouble::select('nama_barang')
                                ->where('is_medis',1)
                                ->groupBy('nama_barang')
                                ->get(),
        ]);
    }
   

    public function previewDataTrouble(Request $request){
        $data = $this->getData($request);

        
        return view('laporan.sarpras.pdf-trouble', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }
    public function previewDataTroubleMedis(Request $request){
        $data = $this->getData($request);

        
        return view('laporan.sarpras.pdf-trouble-medis', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewDataTroubleData(Request $request){
        $data = $this->getDataAplikasi($request);
       

        
        return view('laporan.sarpras.pdf-trouble-data', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewDataMaintenance(Request $request){
        $data = $this->getDataMaintenance($request);



        return view('laporan.sarpras.pdf-maintenance', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewDataMaintenanceAtem(Request $request){
        $data = $this->getDataMaintenanceAtem($request);



        return view('laporan.sarpras.pdf-maintenance-atem', [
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
        $mpdf->WriteHTML(view('laporan.sarpras.pdf-trouble', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printDataTroubleMedis(Request $request){
        $data = $this->getDataMedis($request);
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
        $mpdf->WriteHTML(view('laporan.sarpras.pdf-trouble-medis', [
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
        $mpdf->WriteHTML(view('laporan.sarpras.pdf-maintenance', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }


    private function getData($request){
        if($request->jenis=='ALL'){
            if($request->unit == ''){
                $data = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
                ->where ('is_medis',0)
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->get();
            }
            else{
                $data = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
                ->where ('is_medis',0)
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->where('unit_id', '=', $request->unit)
                ->get();
            }
           
        }
        else{
            if($request->unit == ''){
                $data = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
                ->where ('is_medis',0)
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama_barang', 'like', '%' . trim($request->jenis) . '%')
                ->get();
            }
            else {
                $data = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
                ->where ('is_medis',0)
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama_barang', 'like', '%' . trim($request->jenis) . '%')
                ->where('unit_id', '=', $request->unit) 
                ->get();
            }
           
        }
        
        return $data;
    }

    private function getDataMedis($request){
        if($request->jenis=='ALL'){
            if($request->unit == ''){
                $data = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
                ->where('is_medis',1)
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->get();
            }
            else{
                $data = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
                ->where('is_medis',1)
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->where('unit_id', '=', $request->unit)
                ->get();
            }
           
        }
        else{
            if($request->unit == ''){
                $data = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
                ->where('is_medis',1)
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama_barang', 'like', '%' . trim($request->jenis) . '%')
                ->get();
            }
            else {
                $data = SarprasTrouble::with(['DetailBarang','unit','ruangan'])
                ->where('is_medis',1)
                ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama_barang', 'like', '%' . trim($request->jenis) . '%')
                ->where('unit_id', '=', $request->unit) 
                ->get();
            }
           
        }
        
        return $data;
    }

   
    
    private function getDataMaintenance($request){
        if($request->jenis=='ALL'){
            if($request->unit == ''){
                $data = SarprasMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->get();
            }
            else{
                $data = SarprasMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->where('unit_id', '=', $request->unit)
                ->get();
            }
    
        }
        else{
            if($request->unit == ''){
                $data = SarprasMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama', 'like', '%' . trim($request->jenis) . '%')
                ->get();
            }
            else {
                $data = SarprasMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama', 'like', '%' . trim($request->jenis) . '%')
                ->where('unit_id', '=', $request->unit) 
                ->get();
            }
           
        }
        
        return $data;
    }

    private function getDataMaintenanceAtem($request){
        if($request->jenis=='ALL'){
            if($request->unit == ''){
                $data = AtemMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->get();
            }
            else{
                $data = AtemMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->where('unit_id', '=', $request->unit)
                ->get();
            }
    
        }
        else{
            if($request->unit == ''){
                $data = AtemMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama', 'like', '%' . trim($request->jenis) . '%')
                ->get();
            }
            else {
                $data = AtemMaintenace::with(['detail','unit'])
                ->whereBetween('tgl_pengecekan', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('nama', 'like', '%' . trim($request->jenis) . '%')
                ->where('unit_id', '=', $request->unit) 
                ->get();
            }
           
        }
        
        return $data;
    }



    

    
}
