<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\LinenPembelian;
use App\Models\LinenHistory;
use App\Models\LinenStockUnit;
use App\Models\LinenPembelianBahan;
use App\Models\LinenCuci;
use App\models\LinenCuciDetail;
use App\Models\LinenKering;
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

    public function index() {
    $user = Auth::user();
    $validasi = ($user->unit == 1 || $user->unit == 36 || $user->unit == 59) ? 1 : 0;

    if ($validasi) {
        return view('laporan.linen.index', [
            'validasi' => $validasi,
        ]);
    } else {
        return view('laporan.linen.mutasi', [
            'validasi' => $validasi,
        ]);
    }
}



    public function mutasi(){
        $user = Auth::user();
        if($user->unit == 1  || $user->unit == 36|| $user->unit == 59){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        return view('laporan.linen.mutasi', [ 
            'validasi' => $validasi,
        ]);
    }

    public function linenStock(){
        $user = Auth::user();
        if($user->unit == 1  || $user->unit == 36|| $user->unit == 59){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        return view('laporan.linen.stock', [ 
            'validasi' => $validasi,          
        ]);
    }
    public function linenBeliBahan(){
        $user = Auth::user();
        if($user->unit == 1  || $user->unit == 36|| $user->unit == 59){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        return view('laporan.linen.beli-bhp', [    
            'validasi' => $validasi,       
        ]);
    }
    public function linenCuci(){
        $user = Auth::user();
        if($user->unit == 1  || $user->unit == 36|| $user->unit == 59){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        return view('laporan.linen.cuci', [   
            'validasi' => $validasi,        
        ]);
    }
    public function linenKering(){
        $user = Auth::user();
        if($user->unit == 1  || $user->unit == 36|| $user->unit == 59){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        return view('laporan.linen.kering', [ 
            'validasi' => $validasi,          
        ]);
    }
    public function linenHabisBahan(){
        $user = Auth::user();
        if($user->unit == 1  || $user->unit == 36|| $user->unit == 59){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        return view('laporan.linen.bhp', [  
            'validasi' => $validasi,         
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

    public function previewBeliBahan(Request $request){
        $data = $this->getDataBeliBahan($request);



        return view('laporan.linen.pdf-beli-bhp', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewCuci(Request $request){
        $data = $this->getDataCuci($request);



        return view('laporan.linen.pdf-cuci', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewKering(Request $request){
        $data = $this->getDataKering($request);



        return view('laporan.linen.pdf-kering', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewHabisBahan(Request $request){
        $data = $this->getDataHabisBahan($request);



        return view('laporan.linen.pdf-bhp', [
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
    public function printBeliBahan(Request $request){
        $data = $this->getDataBeliBahan($request);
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
        $mpdf->WriteHTML(view('laporan.linen.pdf-beli-bhp', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }
    public function printCuci(Request $request){
        $data = $this->getDataCuci($request);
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
        $mpdf->WriteHTML(view('laporan.linen.pdf-cuci', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }
    public function printKering(Request $request){
        $data = $this->getDataKering($request);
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
        $mpdf->WriteHTML(view('laporan.linen.pdf-kering', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }
    public function printHabisBahan(Request $request){
        $data = $this->getDataHabisBahan($request);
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
        $mpdf->WriteHTML(view('laporan.linen.pdf-bhp', [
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
                ->where('qty','>',0)
                ->get();
            }
            else{
                $data = LinenStockUnit::with(['jenisSub','jenis','unit'])  
                ->where('qty','>',0)  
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

    private function getDataBeliBahan($request){

        $tgl_selesai = dateconvert($request->tgl_selesai);
            $tgl_selesai = Carbon::parse($tgl_selesai)->addDay()->format('Y-m-d');

            $tgl_mulai = dateconvert($request->tgl_mulai);
            $tgl_mulai = Carbon::parse($tgl_mulai)->addDay()->format('Y-m-d');
        if($request->Jenis_bhp==''){
                $data = LinenPembelianBahan::with(['bahanSub','bahan','stock'])
                ->whereRaw(" tgl_beli BETWEEN '".$tgl_mulai."' AND '". $tgl_selesai ."'")     
                ->get();
            
            }
            else {
                $data = LinenPembelianBahan::with(['bahanSub','bahan','stock'])
                ->whereRaw(" tgl_beli BETWEEN '".$tgl_mulai."' AND '". $tgl_selesai ."'")
                ->where('bahan_sub_id', '=', $request->Jenis_bhp) 
                ->get();
            }
        
        
        
        return $data;
    }

    private function getDataCuci($request){
            $tgl_selesai = dateconvert($request->tgl_selesai);
            $tgl_selesai = Carbon::parse($tgl_selesai)->addDay()->format('Y-m-d');

            $tgl_mulai = dateconvert($request->tgl_mulai);
            $tgl_mulai = Carbon::parse($tgl_mulai)->addDay()->format('Y-m-d');

        if($request->jenis_mesin_cuci==''){
                $data = LinenCuci::with(['mesin','formula'])
                ->whereRaw(" tgl_cuci BETWEEN '".$tgl_mulai."' AND '". $tgl_selesai ."'")    
                ->get();
        }
        else{
                $data = LinenCuci::with(['mesin','formula'])
                ->whereRaw(" tgl_cuci BETWEEN '".$tgl_mulai."' AND '". $tgl_selesai ."'")    
                ->where('mesin_id', '=', $request->jenis_mesin_cuci)
                ->get();
           
        }
        
        return $data;
    }

    private function getDataKering($request){
        $tgl_selesai = dateconvert($request->tgl_selesai);
            $tgl_selesai = Carbon::parse($tgl_selesai)->addDay()->format('Y-m-d');

            $tgl_mulai = dateconvert($request->tgl_mulai);
            $tgl_mulai = Carbon::parse($tgl_mulai)->addDay()->format('Y-m-d');

        if($request->jenis_mesin_kering==''){
                $data = LinenKering::with(['mesin'])
                ->whereRaw(" tgl_kering BETWEEN '".$tgl_mulai."' AND '". $tgl_selesai ."'")    
                ->get();
        }
        else{
                $data = LinenKering::with(['mesin'])
                ->whereRaw(" tgl_kering BETWEEN '".$tgl_mulai."' AND '". $tgl_selesai ."'")    
                ->where('mesin_id', '=', $request->jenis_mesin_kering)
                ->get();
           
        }
        
        return $data;
    }

    private function getDataHabisBahan($request){
            $tgl_selesai = dateconvert($request->tgl_selesai);
            $tgl_selesai = Carbon::parse($tgl_selesai)->addDay()->format('Y-m-d');

            $tgl_mulai = dateconvert($request->tgl_mulai);
            $tgl_mulai = Carbon::parse($tgl_mulai)->addDay()->format('Y-m-d');

        if($request->Jenis_bhp==''){
                $data = LinenCuciDetail::with(['cuci','formula','formulaSub','beli'])
                ->whereRaw(" created_at BETWEEN '".$tgl_mulai."' AND '". $tgl_selesai ."'")    
                ->get();
        }
        else{
                $data = LinenCuciDetail::with(['cuci','formula','formulaSub','beli'])
                ->whereRaw(" created_at BETWEEN '".$tgl_mulai."' AND '". $tgl_selesai ."'")    
                ->where('kode_sub', '=', $request->Jenis_bhp)
                ->get();
           
        }
        
        return $data;
        
    }



    

    
}
