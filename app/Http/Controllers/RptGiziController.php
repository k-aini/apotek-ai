<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\RptGizi;
use App\Models\GiziBahanInput;
use App\Models\GiziBahanOut;
use App\Models\GiziBahanRetur;
use App\Models\GiziComstock;
use App\Models\GiziBahanMusnah;
use App\Models\GiziPermintaanKs;
use App\Models\GiziStock;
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


    public function comstock(){
        return view('laporan.gizi.comstock', [

        ]);
    }

    public function ksmart(){
        return view('laporan.gizi.ks-mart', [

        ]);
    }

    public function stock(){
        return view('laporan.gizi.stock', [

        ]);
    }
    public function pembelian(){
        return view('laporan.gizi.pembelian', [
        ]);
    }
    public function hiskel(){
        return view('laporan.gizi.hiskel', [
        ]);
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
            'status'        => $statusText,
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

    public function previewDataComstock(Request $request){
        $data = $this->getDataComstock($request);



        $waktu_makan='';
        if ($request->waktu_makan == 4) {
            $waktu_makan = 'Pagi-Siang-malam';
        }
        else{
            $waktu_makan = $request->waktu_makan;
        }


        return view('laporan.gizi.pdf-comstock', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
            'waktu_makan'   =>$waktu_makan,
        ]);
    }

    public function previewDataStock(Request $request){
        $data = $this->getDataStock($request);
        $jenis='';
        if ($request->jenis == 2) {
            $jenis = 'Basah-Buah-Frozen';
        } else if ($request->jenis == 3) {
            $jenis = 'Kering';
        }
        else{
            $jenis = 'Basah-Kering';
        }
        return view('laporan.gizi.pdf-stock', [
            'data'          => $data,
            'jenis'         =>$jenis,
        ]);
    }

    public function previewDataKsmart(Request $request){
        $data = $this->getDataKsmart($request);
        $jenis='';
        if ($request->jenis == 2) {
            $jenis = 'Basah';
        } else if ($request->jenis == 3) {
            $jenis = 'Kering';
        }
        else{
            $jenis = 'Basah-Kering';
        }
      return view('laporan.gizi.pdf-ksmart', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
            'Jenis'         =>$jenis,
        ]);
    }

    public function previewDataPembalian(Request $request){
        $data = $this->getDataPembalian($request);
        $gizibahan = $request->gizibahan;
        return view('laporan.gizi.pdf-pembelian', [
            'data'              => $data,
            'tgl_mulai'         =>$request->tgl_mulai,
            'tgl_selesai'       =>$request->tgl_selesai,
            'gizibahan'         => $gizibahan
        ]);
    }
    public function previewDataHiskel(Request $request){
        $data = $this->getDataHiskel($request);
        $gizibahan = $request->gizibahan;
        return view('laporan.gizi.pdf-hiskel', [
            'data'              => $data,
            'gizibahan'         => $gizibahan,
            'tgl_mulai'         =>$request->tgl_mulai,
            'tgl_selesai'       =>$request->tgl_selesai,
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


    public function printDataInOut(Request $request)
    {
        try {

            $data = $this->getDataInOut($request);
            if (!$data) {
                return redirect('');
            }

            if ($request->status == 1) {
                $statusText = 'Pembelian';
                $mutasi = 1;
            } elseif ($request->status == 2) {
                $statusText = 'Pengeluaran';
                $mutasi = 0;
            } elseif ($request->status == 3) {
                $statusText = 'Bahan Retur';
                $mutasi = 0;
            } else {
                $statusText = 'Bahan Pemusnahan';
                $mutasi = 0;
            }

            if ($request->jenis == 2) {
                $jenis = 'Basah';
            } elseif ($request->jenis == 3) {
                $jenis = 'Kering';
            } else {
                $jenis = 'Basah-Kering';
            }

            $mpdf = new \Mpdf\Mpdf([
                'tempDir' => storage_path('framework'),
                'default_font' => 'Arial',
                'format' => 'Legal'
            ]);


            $headerHTML = "
                <h1 style='text-align:center;'>
                    Laporan {$statusText} Bahan Makanan {$jenis}
                    {$request->tgl_mulai} sampai {$request->tgl_selesai}
                </h1>
                <hr>
            ";
        $mpdf->SetHTMLFooter('
            <div style="text-align: right; font-size: 10px;">
                Dicetak tanggal : '.date('d-m-Y H:i').' | Halaman {PAGENO}/{nb}
            </div>
        ');


            $mpdf->WriteHTML($headerHTML);



            $chunkSize = 1500;
            $chunks = $data->chunk($chunkSize);


            foreach ($chunks as $index => $chunk)
            {
                if ($index > 0) {
                    $mpdf->AddPage();
                }

                // render tabel dengan chunk data
                $html = view('laporan.gizi.pdf-inout', [
                    'data'        => $chunk,
                    'tgl_mulai'   => $request->tgl_mulai,
                    'tgl_selesai' => $request->tgl_selesai,
                    'status'      => $statusText,
                    'jenis'       => $jenis,
                    'mutasi'      => $mutasi,
                ])->render();

                $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
            }

            return $mpdf->Output();

        } catch (\Throwable $e) {

            return response()->json([
                "error" => true,
                "msg"   => $e->getMessage(),
                "line"  => $e->getLine()
            ], 500);
        }
    }


    public function printDataComstock(Request $request){
        $data = $this->getDataComstock($request);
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

        $waktu_makan='';
        if ($request->waktu_makan == 4) {
            $waktu_makan = 'Pagi-Siang-malam';
        }
        else{
            $waktu_makan = $request->waktu_makan;
        }
        $mpdf->WriteHTML(view('laporan.gizi.pdf-comstock', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
            'waktu_makan'         =>$waktu_makan,
        ]));

        $mpdf->Output();
    }

    public function printDataKsmart (Request $request){
        $data = $this->getDataKsmart($request);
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


        $mpdf->WriteHTML(view('laporan.gizi.pdf-ksmart', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]));

        $mpdf->Output();
    }

    public function printDataStock(Request $request){
        $data = $this->getDataStock($request);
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
        if ($request->jenis == 2) {
            $jenis = 'Basah-Buah-Frozen';
        } else if ($request->jenis == 3) {
            $jenis = 'Kering';
        }
        else{
            $jenis = 'Semua';
        }
        $mpdf->WriteHTML(view('laporan.gizi.pdf-stock', [
            'data'          => $data,
            'jenis'         =>$jenis,
        ]));

        $mpdf->Output();
    }

    public function printDataPembelian(Request $request){
        $data = $this->getDataPembalian($request);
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
        $gizibahan = $request->gizibahan;
        $mpdf->WriteHTML(view('laporan.gizi.pdf-pembelian', [
            'data'              => $data,
            'gizibahan'         =>$gizibahan,
            'tgl_mulai'         =>$request->tgl_mulai,
            'tgl_selesai'       =>$request->tgl_selesai,
        ]));

        $mpdf->Output();
    }

    public function printDataHiskel(Request $request){
        $data = $this->getDataHiskel($request);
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
        $gizibahan = $request->gizibahan;
        $mpdf->WriteHTML(view('laporan.gizi.pdf-hiskel', [
            'data'              => $data,
            'gizibahan'         =>$gizibahan,
            'tgl_mulai'         =>$request->tgl_mulai,
            'tgl_selesai'       =>$request->tgl_selesai,
        ]));

        $mpdf->Output();
    }

    private function getData($request){
        $gizi = RptGizi::with(['jenis','supplier'])
            ->whereRaw(" brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' ")
            ->get();
        return $gizi;
    }

    private function getDataInOut($request){
        if ($request->jenis == 2) {
            $jenis = '2,4,5';
        } else if($request->jenis == 3) {
            $jenis = '3,6';
        }
        else{
            $jenis = '2,3,4,5,6';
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


    private function getDataComstock($request){
        $tgl_selesai = dateconvert($request->tgl_selesai);
            $tgl_selesai = Carbon::parse($tgl_selesai)->addDay()->format('Y-m-d');

            $tgl_mulai = dateconvert($request->tgl_mulai);
            $tgl_mulai = Carbon::parse($tgl_mulai)->addDay()->format('Y-m-d');

        if ($request->waktu_makan==4){


        $gizi = GiziComstock::select('*' )
            ->whereRaw(" comstock_at BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". $tgl_selesai ."'")
            ->orderBy('comstock_at', 'asc')
            ->get();

        }

        else{
            if($request->waktu_makan==1){
                $waktu='Pagi';
            }
            else if($request->waktu_makan==2){
                $waktu='Siang';
            }
            else{
                $waktu='Malam';
            }
             $gizi = GiziComstock::select('*')
            ->whereRaw(" comstock_at BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."'")
            ->whereRaw("waktu_makan = '$waktu'")
            ->orderBy('comstock_at', 'asc')
            ->get();
        }


        return $gizi;
    }

    private function getDataKsmart($request){
            $tgl_selesai1 = dateconvert($request->tgl_selesai);
            $tgl_selesai = Carbon::parse($tgl_selesai1)->addDay()->format('Y-m-d');

            $tgl_mulai1 = dateconvert($request->tgl_mulai);
            $tgl_mulai = Carbon::parse($tgl_mulai1)->subDay()->format('Y-m-d');

            $gizi = GiziPermintaanKs::select('*' )
                ->whereRaw(" tanggal BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". $tgl_selesai ."'")
                ->orderBy('tanggal', 'asc')
                ->get();
            return $gizi;
    }

    private function getDataStock($request){
        if ($request->jenis == 2) {
            $jenis = '2,4,5';
        } else if($request->jenis == 3) {
            $jenis = '3,6';
        }
        else{
            $jenis = '2,3,4,5,6';
        }

        $gizi = GiziStock::select('*' )
            ->whereRaw("gizibahan_id IN ($jenis)")
            ->with('GiziDetail')
            ->orderBy('nama', 'asc')
            ->get();

        return $gizi;
    }

    private function getDataPembalian($request){
        $gizibahan = $request->gizibahan;

        $gizi = GiziBahanInput::select('*')

        ->when(!empty($gizibahan), function ($q) use ($gizibahan) {
                $q->where('gizibahan_sub_id', $gizibahan);
            })
            ->whereRaw("tgl_beli BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' ")
            ->orderBy('nama','asc')
            ->orderBy('tgl_beli','asc')
            ->get();

        return $gizi;
    }

    private function getDataHiskel($request){
        $gizibahan = $request->gizibahan;

        $gizi = GiziBahanOut::select('*')
            ->when(!empty($gizibahan), function ($q) use ($gizibahan) {
                $q->where('gizibahan_sub_id', $gizibahan);
            })
            ->whereRaw("tgl_keluar BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' ")
            ->orderBy('nama','asc')
            ->orderBy('tgl_keluar','asc')
            ->get();

        return $gizi;
    }






}
