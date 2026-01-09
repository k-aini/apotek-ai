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

    public function stockKeu(){
        $jenis = BarangJenis::where('created_unit', 6)->get();
        return view('laporan.rptlogistik.stock-keuangan', [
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


    private function getData($request) 
    {
        if ($request->jenis_lap == "ALL") {
            $logistik = Rptlogistik::with(['jenis', 'supplier'])
                ->whereRaw("brgTanggalTerima BETWEEN ? AND ?", [
                    dateconvert($request->tgl_mulai), 
                    dateconvert($request->tgl_selesai)
                ])
                ->get();
        } else {
            $logistik = Rptlogistik::with(['jenis', 'supplier'])
                ->whereRaw("brgTanggalTerima BETWEEN ? AND ?", [
                    dateconvert($request->tgl_mulai), 
                    dateconvert($request->tgl_selesai)
                ])
                ->where("kategori", $request->jenis_lap) 
                ->get();
        }

        return $logistik;
    }


    private function getDataInOut($request){
        if ($request->unit_tujuan == "All") {
            $logistik = Rptlogistik_mutasi::select(['*'])
                ->whereRaw("tgl_mutasi BETWEEN ? AND ? AND statusid = ?", [
                    dateconvert($request->tgl_mulai), 
                    dateconvert($request->tgl_selesai), 
                    $request->status
                ]);
    
        } else {
            $logistik = Rptlogistik_mutasi::select(['*'])
                ->whereRaw("tgl_mutasi BETWEEN ? AND ? AND statusid = ? AND unitTujuanId = ?", [
                    dateconvert($request->tgl_mulai), 
                    dateconvert($request->tgl_selesai), 
                    $request->status,
                    $request->unit_tujuan
                ]);
        }
    
        if ($request->jenis_in !== "ALL") {
            $logistik->where("kategori", $request->jenis_in);
        }
    
        return $logistik->get();
    } 
    



    private function getDataStock($request)
        {
            $tgl_mulai    = date('Y-m-d', strtotime($request->tgl_mulai));
            $tgl_selesai  = date('Y-m-d', strtotime($request->tgl_selesai));

            $bindings = [
                'tgl_mulai' => $tgl_mulai,
                'tgl_selesai' => $tgl_selesai,
            ];

            $sqlAll = "
                DECLARE @tgl_mulai DATE;
                DECLARE @tgl_selesai DATE;

                SET @tgl_mulai   = CAST(:tgl_mulai AS DATE);
                SET @tgl_selesai = CAST(:tgl_selesai AS DATE);

                SELECT 
                    CASE 
                        WHEN bl.brgNama LIKE '%cetakan%' or
                            bl.brgNama LIKE '%ASSESMEN%' OR
                            bl.brgNama LIKE '%AMPLOP%' OR
                            bl.brgNama LIKE '%ASESMEN%' OR
                            bl.brgNama LIKE '%KWITANSI%' OR
                            bl.brgNama LIKE '%BUKU OPERAN%' OR
                            bl.brgNama LIKE '%BUKTI%' OR
                            bl.brgNama LIKE '%REGISTER%' OR
                            bl.brgNama LIKE '%REGISTRASI%' OR
                            bl.brgNama LIKE '%FORM%' OR
                            bl.brgNama LIKE 'INFORMASI %' OR
                            bl.brgNama LIKE '%IDENTITAS%' OR
                            bl.brgNama LIKE '%LEMBAR%' OR
                            bl.brgNama LIKE '%/ AMPLOP%' OR
                            bl.brgNama LIKE '%CUSTOM%' OR
                            bl.brgNama LIKE '%HASIL PEMERIKSAAN%' OR
                            bl.brgNama LIKE '%PERSETUJUAN %' OR
                            bl.brgNama LIKE '%PERMINTAAN%' OR
                            bl.brgNama LIKE '%PENDAFTARAN%' OR
                            bl.brgNama LIKE '%PERNYATAAN%' OR
                            bl.brgNama LIKE '%PERSIAPAN%' OR
                            bl.brgNama LIKE '%PERSETUJUAN%' OR
                            bl.brgNama LIKE '%PENYELENGGARAAN%' OR
                            bl.brgNama LIKE '%RESUME%' OR
                            bl.brgNama LIKE '%CATATAN %' OR
                            bl.brgNama LIKE '%REKONSILIASI%' OR
                            bl.brgNama LIKE '%kartu%' OR
                            bl.brgNama LIKE '%order%' OR
                            
                            bl.brgNama LIKE '%SALINAN%' OR
                            bl.brgNama LIKE '%TESTER M%' OR
                            bl.brgNama LIKE '%SURAT%'  THEN 'CETAKAN'
                        WHEN bl.brgNama LIKE '%sabun%' 
                        OR bl.brgNama LIKE '%gula%' 
                        OR bl.brgNama LIKE '%mie%' 
                        OR bl.brgNama LIKE '%sedotan%' 
                        OR bl.brgNama LIKE '%stela%' 
                        OR bl.brgNama LIKE '%DISINFECTANT%' 
                        OR bl.brgNama LIKE '%kacang%' 
                        OR bl.brgNama LIKE '%minyak%' 
                        OR bl.brgNama LIKE '%PLASTIK%'
                        OR bl.brgNama LIKE '%benang%'
                        OR bl.brgNama LIKE '%cotton%'
                        OR bl.brgNama LIKE '%COVER BED%'
                        OR bl.brgNama LIKE '%SNACK%'
                        OR bl.brgNama LIKE '%GEL R%'
                        OR bl.brgNama LIKE '%GLADE%'
                        OR bl.brgNama LIKE '%KAMPERT%'
                        OR bl.brgNama LIKE '%KANEBO%'
                        OR bl.brgNama LIKE '%KANTONG%'
                        OR bl.brgNama LIKE '%KRESEK%'
                        OR bl.brgNama LIKE '%KRIM %'
                        OR bl.brgNama LIKE '%CUP%'
                        OR bl.brgNama LIKE 'REFILL%'
                        OR bl.brgNama LIKE '%VIT %'
                        
                        OR bl.brgNama LIKE '%SABUT %'
                        OR bl.brgNama LIKE '%TEH%'
                        OR bl.brgNama LIKE '%HANDWASH%' 
                        OR bl.brgNama LIKE '%LIFEBUOY%' 
                        OR bl.brgNama LIKE '%SIKAT%' 
                        OR bl.brgNama LIKE '%SPON%' 
                        OR bl.brgNama LIKE '%STELLA %' 
                        OR bl.brgNama LIKE '%TISSU%' 
                        OR bl.brgNama LIKE '%TISU%' 
                        OR bl.brgNama LIKE '%STIKER%' 
                        OR bl.brgNama LIKE '%SUNLIGHT%' 
                        OR bl.brgNama LIKE '%BABY%' 
                        OR bl.brgNama LIKE '%KAPUR%' 
                        OR bl.brgNama LIKE '%KARBOL%'
                        OR bl.brgNama LIKE '%KUNCI%'
                        OR bl.brgNama LIKE '%OBAT%'
                        OR bl.brgNama LIKE '%SPRAY%' 
                        OR bl.brgNama LIKE '%PENGHARUM%' 
                        OR bl.brgNama LIKE '%PEMBASMI%' 
                        OR bl.brgNama LIKE '%ALUMUNIUM%' 
                        OR bl.brgNama LIKE '%PITA%' 
                        OR bl.brgNama LIKE '%kopi%' 
                        OR bl.brgNama LIKE '%WHITE ACTIVE%' 
                        OR bl.brgNama LIKE '%baterai%' 
                        OR bl.brgNama LIKE '%AIR MINERAL%' 
                        THEN 'BHP'
                        ELSE 'ATK'
                    END AS jenis,

                    m.brgKode,
                    MAX(bl.brgNama)   AS nama_barang,
                    MAX(bl.brgMerk)   AS merk,
                    MAX(bl.brgSatuan) AS brgSatuan,
                    MAX(bs.nama)      AS supplier_nama,
                    MAX(bl.brgTipe)   AS brgTipe,

                    MAX(lm.rak_id)    AS rak_id,
                    MAX(br.nama)     AS nama_rak,     

                    MAX(
                        CASE 
                            WHEN ISNUMERIC(REPLACE(REPLACE(lm.brgHarga,'.',''),',','')) = 1
                            THEN CAST(REPLACE(REPLACE(lm.brgHarga,'.',''),',','') AS NUMERIC(18,2))
                            ELSE 0
                        END
                    ) AS harga_satuan,

                    COALESCE(masuk_awal.qty_masuk_awal,0)
                    - COALESCE(keluar_awal.qty_keluar_awal,0) AS saldo_awal,

                    COALESCE(masuk_periode.qty_masuk_periode,0) AS masuk_periode,
                    COALESCE(keluar_periode.qty_keluar_periode,0) AS keluar_periode,

                    (
                        COALESCE(masuk_awal.qty_masuk_awal,0)
                        - COALESCE(keluar_awal.qty_keluar_awal,0)
                        + COALESCE(masuk_periode.qty_masuk_periode,0)
                        - COALESCE(keluar_periode.qty_keluar_periode,0)
                    ) AS saldo_akhir

                FROM (
                    SELECT DISTINCT brgKode FROM logistik_masuk
                    UNION
                    SELECT DISTINCT brgKode FROM logistik_keluar
                ) m

                LEFT JOIN logistik_masuk lm 
                    ON lm.brgKode = m.brgKode

                LEFT JOIN baranglogistik bl 
                    ON bl.brgKode = m.brgKode

                LEFT JOIN barang_supplier bs 
                    ON bs.id = lm.brgSupp

                LEFT JOIN barang_rak br          
                    ON br.id = lm.rak_id

                LEFT JOIN (
                    SELECT brgKode, SUM(qty) qty_masuk_awal
                    FROM logistik_masuk
                    WHERE brgTanggalTerima < @tgl_mulai
                    AND brgValidasi = 1
                    GROUP BY brgKode
                ) masuk_awal 
                    ON masuk_awal.brgKode = m.brgKode

                LEFT JOIN (
                    SELECT brgKode, SUM(qty) qty_keluar_awal
                    FROM logistik_keluar
                    WHERE tgl_mutasi < @tgl_mulai
                    AND approval = 3
                    GROUP BY brgKode
                ) keluar_awal 
                    ON keluar_awal.brgKode = m.brgKode

                LEFT JOIN (
                    SELECT brgKode, SUM(qty) qty_masuk_periode
                    FROM logistik_masuk
                    WHERE brgTanggalTerima BETWEEN @tgl_mulai AND @tgl_selesai
                    AND brgValidasi = 1
                    GROUP BY brgKode
                ) masuk_periode 
                    ON masuk_periode.brgKode = m.brgKode

                LEFT JOIN (
                    SELECT brgKode, SUM(qty) qty_keluar_periode
                    FROM logistik_keluar
                    WHERE tgl_mutasi BETWEEN @tgl_mulai AND @tgl_selesai
                    AND approval = 3
                    GROUP BY brgKode
                ) keluar_periode 
                    ON keluar_periode.brgKode = m.brgKode

                GROUP BY 
                    m.brgKode,
                    COALESCE(masuk_awal.qty_masuk_awal,0),
                    COALESCE(keluar_awal.qty_keluar_awal,0),
                    COALESCE(masuk_periode.qty_masuk_periode,0),
                    COALESCE(keluar_periode.qty_keluar_periode,0),
                    bl.brgNama
                ";


            // EKSEKUSI QUERY
            $stock = DB::select(DB::raw($sqlAll), $bindings);

            // ① Filter kategori ATK / BHP / CETAKAN
            if ($request->jenis != "ALL") {
                $stock = array_filter($stock, fn($item) => $item->jenis == $request->jenis);
            }

            // ② Filter tampilkan stock > 0 jika checkbox tidak dicentang
            if ($request->kategori == 0) {
                $stock = array_filter($stock, fn($item) => $item->saldo_akhir > 0);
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
                                    ->whereRaw("brgTanggalTerima BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' ")
                                    ->get();
        return $logistik;
    }
    private function getDataHisKeluar($request){
        $logistik = Logistik_keluar::with(['barang','unit'])
                                    ->where('brgKode',$request->logistik_keluar)
                                    ->where('approval',3)
                                    ->whereRaw("tgl_mutasi BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."' ")
                                    ->get();
        return $logistik;
    }

    

}
