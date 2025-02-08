<?php

namespace App\Http\Controllers;

use App\Models\BarangJenis;
use App\Models\Inputlogistik;
use App\Models\Logistik_keluar;
use App\Models\Logistik_keluar_detail;
use App\Models\Logistik_masuk;
use App\Models\Rptlogistik;
use App\Models\Rptlogistik_mutasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;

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

    public function stock(){
        $jenis = BarangJenis::where('created_unit', 6)->get();
        return view('laporan.rptlogistik.stock', [
            'jenis'         => $jenis,
        ]);
    }

    public function bhp_pakai(){
        return view('laporan.rptlogistik.bhp_pakai', []);
    }
    public function hisMasuk(){
        return view('laporan.rptlogistik.his-masuk', []);
    }
    public function hisKeluar(){
        return view('laporan.rptlogistik.his-keluar', []);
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

    public function previewDataStock(Request $request){
        $data = $this->getDataStock($request);

        return view('laporan.rptlogistik.pdf-stock', [
            'data'          => $data,
        ]);
    }

    public function previewDataBhp(Request $request){
        $data = $this->getDataBhp($request);
        return view('laporan.rptlogistik.pdf-bhp', [
            'data' => $data,
        ]);
    }

    public function previewDataHisMasuk(Request $request){
        $data = $this->getDataHisMasuk($request);

        return view('laporan.rptlogistik.pdf-his-masuk', [
            'data'          => $data,
        ]);
    }
    public function previewDataHisKeluar(Request $request){
        $data = $this->getDataHisKeluar($request);

        return view('laporan.rptlogistik.pdf-his-keluar', [
            'data'          => $data,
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
        $mpdf->WriteHTML(view('laporan.rptlogistik.pdf-stock', [
            'data'          => $data,
            'jenis'         =>$jenis,
        ]));

        $mpdf->Output();
    }

    public function printDataBhp(Request $request){
        $data = $this->getDataBhp($request);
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
        $mpdf->WriteHTML(view('laporan.rptlogistik.pdf-bhp', [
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

   

    private function getDataStock($request){

        if ($request->jenis == "ALL") {
            if($request->kategori == 1){
                $stock = DB::select(DB::raw("
                SELECT bl.brgNama, lm.brgHarga, bl.brgStok,bl.qtyKeluar,bl.qty, bl.qtyKeluar, bl.brgSatuan, bl.brgKode, bj.nama AS brgJenis, bj.id AS jenis_id
                FROM baranglogistik AS bl
                INNER JOIN (
                    SELECT brgKode, MAX(brgTanggalTerima) AS LatestDate
                    FROM logistik_masuk
                    GROUP BY brgKode
                ) AS lmLatest ON bl.brgKode = lmLatest.brgKode
                INNER JOIN logistik_masuk AS lm ON lm.brgKode = lmLatest.brgKode AND lm.brgTanggalTerima = lmLatest.LatestDate
                INNER JOIN barang_jenis AS bj ON bl.brgJenis = bj.id
                ORDER BY bl.brgNama ASC
            "));
            }
            else {
                $stock = DB::select(DB::raw("
                SELECT bl.brgNama, lm.brgHarga, bl.brgStok,bl.qtyKeluar,bl.qty, bl.qtyKeluar, bl.brgSatuan, bl.brgKode, bj.nama AS brgJenis, bj.id AS jenis_id
                FROM baranglogistik AS bl
                INNER JOIN (
                    SELECT brgKode, MAX(brgTanggalTerima) AS LatestDate
                    FROM logistik_masuk
                    GROUP BY brgKode
                ) AS lmLatest ON bl.brgKode = lmLatest.brgKode
                INNER JOIN logistik_masuk AS lm ON lm.brgKode = lmLatest.brgKode AND lm.brgTanggalTerima = lmLatest.LatestDate
                INNER JOIN barang_jenis AS bj ON bl.brgJenis = bj.id
                where brgStok >0
                ORDER BY bl.brgNama ASC
            "));
        }
            
        } else {
            if($request->kategori == 1){
                $stock = DB::select(DB::raw("
                SELECT bl.brgNama, lm.brgHarga, bl.brgStok, bl.qty,bl.qtyKeluar, bl.brgSatuan, bl.brgKode, bj.nama AS brgJenis, bj.id AS jenis_id
                FROM baranglogistik AS bl
                INNER JOIN (
                    SELECT brgKode, MAX(brgTanggalTerima) AS LatestDate
                    FROM logistik_masuk
                    GROUP BY brgKode
                ) AS lmLatest ON bl.brgKode = lmLatest.brgKode
                INNER JOIN logistik_masuk AS lm ON lm.brgKode = lmLatest.brgKode AND lm.brgTanggalTerima = lmLatest.LatestDate
                INNER JOIN barang_jenis AS bj ON bl.brgJenis = bj.id
                WHERE bj.id = :jenis
                ORDER BY bl.brgNama ASC
            "), ['jenis' => $request->jenis]);
            }
            else{
                $stock = DB::select(DB::raw("
                SELECT bl.brgNama, lm.brgHarga, bl.brgStok, bl.qty,bl.qtyKeluar, bl.brgSatuan, bl.brgKode, bj.nama AS brgJenis, bj.id AS jenis_id
                FROM baranglogistik AS bl
                INNER JOIN (
                    SELECT brgKode, MAX(brgTanggalTerima) AS LatestDate
                    FROM logistik_masuk
                    GROUP BY brgKode
                ) AS lmLatest ON bl.brgKode = lmLatest.brgKode
                INNER JOIN logistik_masuk AS lm ON lm.brgKode = lmLatest.brgKode AND lm.brgTanggalTerima = lmLatest.LatestDate
                INNER JOIN barang_jenis AS bj ON bl.brgJenis = bj.id
                WHERE bj.id = :jenis and where brgStok >0
                ORDER BY bl.brgNama ASC
            "), ['jenis' => $request->jenis]);
            }
           
        }

    return $stock;
    }

    private function getDataBhp($request){
        $logistik = Logistik_keluar_detail::with(['logistik','unit','logistik.jenis'])
        ->where('approval',1)
            ->whereRaw("tanggal BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' ")
            ->get();
        return $logistik;
    }

    private function getDataHisMasuk($request){
        $logistik = Logistik_masuk::with('barang')
                                    ->where('brgKode',$request->logistik_masuk)
                                    ->get();
        return $logistik;
    }
    private function getDataHisKeluar($request){
        $logistik = Logistik_keluar::with(['barang','unit'])
                                    ->where('brgKode',$request->logistik_keluar)
                                    ->where('approval',3)
                                    ->get();
        return $logistik;
    }

    

}
