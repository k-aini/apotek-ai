<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\PpiTrnNilai;
use App\Models\PpiIdoKontrol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;

class RptPpiController extends Controller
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

        return view('laporan.ppi.index', [
           
        ]);
    }

    public function previewDataApd(Request $request){
        $data = $this->getDataApd($request);
        

        
        return view('laporan.ppi.pdf-apd', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewDataCuci(Request $request){
        $data = $this->getDataCuci($request);
       

        
        return view('laporan.ppi.pdf-cuci', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewDataBenjam(Request $request){
        $data = $this->getDataBenjam($request);



        return view('laporan.ppi.pdf-benjam', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewDataIdo(Request $request){
        $data = $this->getDataIdo($request);



        return view('laporan.ppi.pdf-ido', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }



   
  

    public function printDataApd(Request $request){
        $data = $this->getDataApd($request);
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
        $mpdf->WriteHTML(view('laporan.ppi.pdf-linen', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printDataCuci(Request $request){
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
        $mpdf->WriteHTML(view('laporan.ppi.pdf-mutasi', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    public function printDataBenjam(Request $request){
        $data = $this->getDataBenjam($request);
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
        $mpdf->WriteHTML(view('laporan.ppi.pdf-stock', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }
    public function printDataIdo(Request $request){
        $data = $this->getDataIdo($request);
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
        $mpdf->WriteHTML(view('laporan.ppi.pdf-beli-bhp', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }



    // private function getDataApd($request){
    //     if($request->tindakan_apd==''){
            
    //             $data = PpiTrnNilai::with(['detail','unit','jenis','pegawai',])
    //             ->whereBetween('tanggal', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])  
    //             ->get();
            
           
    //     }
    //     else{
    //             $data = PpiTrnNilai::with(['jenisSub','jenis','stock'])
    //             ->whereBetween('tgl_beli', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
    //             ->where('jenis_sub_id', '=', $request->Jenis_linen)
    //             ->get();
    //     }
        
    //     return $data;
    // }

    private function getDataApd($request) {
        // Mengonversi format bulan-tahun menjadi tanggal lengkap
        $startDate = date("Y-m-01", strtotime($request->tgl_mulai . '-01'));
        $endDate = date("Y-m-t", strtotime($request->tgl_selesai . '-01'));
    
        // Jika tindakan_apd tidak diset atau kosong
        if (empty($request->tindakan_apd)) {
            $data = DB::select("
                SELECT 
                    dbo.pegawai.nama AS petugas, 
                    dbo.ppiTrnNilai.tanggal, 
                    dbo.ppiJenisSub.jenis_nama_sub AS cuci_tangan, 
                    dbo.ppiTrnNilaiDetail.nilai, 
                    dbo.ppiTrnNilai.jenis_id, 
                    dbo.ppiTrnNilai.tindakan_nama
                FROM dbo.ppiTrnNilai
                INNER JOIN dbo.ppiTrnNilaiDetail ON dbo.ppiTrnNilai.id = dbo.ppiTrnNilaiDetail.kode_id
                INNER JOIN dbo.pegawai ON dbo.ppiTrnNilai.jenis_pegawai_id = dbo.pegawai.id
                INNER JOIN dbo.ppiJenisSub ON dbo.ppiTrnNilaiDetail.jenis_sub_id = dbo.ppiJenisSub.id
                WHERE dbo.ppiTrnNilai.jenis_id = 2
                  AND dbo.ppiTrnNilai.tanggal BETWEEN ? AND ?
            ", [$startDate, $endDate]);
        } else {
            // Jika tindakan_apd diset
            $data = DB::select("
                SELECT 
                    dbo.pegawai.nama AS petugas, 
                    dbo.ppiTrnNilai.tanggal, 
                    dbo.ppiJenisSub.jenis_nama_sub AS cuci_tangan, 
                    dbo.ppiTrnNilaiDetail.nilai, 
                    dbo.ppiTrnNilai.jenis_id, 
                    dbo.ppiTrnNilai.tindakan_nama
                FROM dbo.ppiTrnNilai
                INNER JOIN dbo.ppiTrnNilaiDetail ON dbo.ppiTrnNilai.id = dbo.ppiTrnNilaiDetail.kode_id
                INNER JOIN dbo.pegawai ON dbo.ppiTrnNilai.jenis_pegawai_id = dbo.pegawai.id
                INNER JOIN dbo.ppiJenisSub ON dbo.ppiTrnNilaiDetail.jenis_sub_id = dbo.ppiJenisSub.id
                WHERE dbo.ppiTrnNilai.jenis_id = 2
                  AND dbo.ppiTrnNilai.tanggal BETWEEN ? AND ?
                  AND dbo.ppiTrnNilaiDetail.jenis_sub_id = ?
            ", [$startDate, $endDate, $request->tindakan_apd]);
        }
    
        return $data;
    }
    
    

    private function getDataCuci($request){
        
            if($request->unit == ''){
                $data = PpiTrnNilai::with(['jenisSub','jenis','unit'])   
                ->where('qty','>',0)
                ->get();
            }
            else{
                $data = PpiTrnNilai::with(['jenisSub','jenis','unit'])  
                ->where('qty','>',0)  
                ->where('unit_id', '=', $request->unit)
                ->get();
            }
        
        return $data;
    }
    
    private function getDataBenjam($request){
        if($request->Jenis_linen==''){
            if($request->unit == ''){
                $data = PpiTrnNilai::with(['jenisSub','jenis','unitTujuan','unitAsal'])
                ->whereBetween('tgl_serah', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->get();
            }
            else{
                $data = PpiTrnNilai::with(['jenisSub','jenis','unitTujuan','unitAsal'])
                ->whereBetween('tgl_serah', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])     
                ->where('unit_tujuan_id', '=', $request->unit)
                ->get();
            }
    
        }
        else{
            if($request->unit == ''){
                $data = PpiTrnNilai::with(['jenisSub','jenis','unitTujuan','unitAsal'])
                ->whereBetween('tgl_serah', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('jenis_sub_id', '=', $request->Jenis_linen)
                ->get();
            }
            else {
                $data = PpiTrnNilai::with(['jenisSub','jenis','unitTujuan','unitAsal'])
                ->whereBetween('tgl_serah', [dateconvert($request->tgl_mulai), dateconvert($request->tgl_selesai)])
                ->where('jenis_sub_id', '=', $request->Jenis_linen)
                ->where('unit_tujuan_id', '=', $request->unit) 
                ->get();
            }
           
        }
        
        return $data;
    }

    private function getDataIdo($request){

        $tgl_selesai = dateconvert($request->tgl_selesai);
            $tgl_selesai = Carbon::parse($tgl_selesai)->addDay()->format('Y-m-d');

            $tgl_mulai = dateconvert($request->tgl_mulai);
            $tgl_mulai = Carbon::parse($tgl_mulai)->addDay()->format('Y-m-d');
        if($request->Jenis_bhp==''){
                $data = PpiIdoKontrol::with(['bahanSub','bahan','stock'])
                ->whereRaw(" tgl_beli BETWEEN '".$tgl_mulai."' AND '". $tgl_selesai ."'")     
                ->get();
            
            }
            else {
                $data = PpiIdoKontrol::with(['bahanSub','bahan','stock'])
                ->whereRaw(" tgl_beli BETWEEN '".$tgl_mulai."' AND '". $tgl_selesai ."'")
                ->where('bahan_sub_id', '=', $request->Jenis_bhp) 
                ->get();
            }
        
        
        
        return $data;
    }




    

    
}
