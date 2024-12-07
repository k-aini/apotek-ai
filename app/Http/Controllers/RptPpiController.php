<?php

namespace App\Http\Controllers;

use App\Models\PpiIdo;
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
            'data' => $data,
            'tgl_mulai'     => $request->tgl_mulai,
            'tgl_selesai'   => $request->tgl_selesai,
            'unit_apd'      => $request->unit_apd
        ]);
    }

    public function previewDataCucilengkap(Request $request){
        $data = $this->getDataCuciLengkap($request);
        return view('laporan.ppi.pdf-cuciLengkap', [
            'data'                  => $data,
            'tgl_mulai'             => $request->tgl_mulai,
            'tgl_selesai'           => $request->tgl_selesai,
            'unit_cucilengkap'      => $request->unit_cucilengkap
        ]);
    }


    public function previewDataCuci(Request $request) {
        $data = $this->getDataCuci($request);
        $groupedData = [];
    
        foreach ($data as $record) {
            $month = date('Y-m', strtotime($record->tanggal));
            if (!isset($groupedData[$month])) {
                $groupedData[$month] = [];
            }
            $groupedData[$month][] = $record;
        }
    
        return view('laporan.ppi.pdf-cuci', [
            'groupedData' => $groupedData,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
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

    public function previewDataIdo(Request $request) {
        $data = $this->getDataIdo($request);
    
        return view('laporan.ppi.pdf-ido', [
            'data'          => $data,
            'tgl_mulai'     => $request->tgl_mulai,
            'tgl_selesai'   => $request->tgl_selesai,
        ]);
    }



   
  

    public function printDataApd(Request $request){
        $data = $this->getDataApd($request);
        // if (!$data) {
        //     return redirect('');
        // }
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
        $mpdf->WriteHTML(view('laporan.ppi.pdf-apd', [
            'data' => $data,
        ]));

        $mpdf->Output();
    }

    // public function printDataCuci(Request $request) {
    //     $data = $this->getDataCuci($request);
    //     if (!$data) {
    //         return redirect('');
    //     }
    
    //     // Group the data by month
    //     $groupedData = [];
    //     foreach ($data as $record) {
    //         $month = date('Y-m', strtotime($record->tanggal));
    //         if (!isset($groupedData[$month])) {
    //             $groupedData[$month] = [];
    //         }
    //         $groupedData[$month][] = $record;
    //     }
    
    //     $title = 'Invoice';
    //     $mpdf = new \Mpdf\Mpdf([
    //         'tempDir' => storage_path('framework'),
    //         'default_font' => 'Arial',
    //     ]);
    
    //     $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
    //     $mpdf->setTitle($title);
    //     $mpdf->SetHTMLHeader($header);
    
    //     $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1);
    //     $mpdf->showWatermarkImage = true;
    //     $mpdf->SetHTMLFooter('
    //     <table width="100%">
    //         <tr>
    //             <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
    //             <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
    //         </tr>
    //     </table>');
    
    //     $margin_left = 5;
    //     $margin_right = 5;
    //     $margin_top = 25;
    //     $margin_bottom = 5;
    //     $paper_type = 'Legal'; 
    
    //     $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        
        
    //     $mpdf->WriteHTML(view('laporan.ppi.pdf-cuci', [
    //         'groupedData' => $groupedData,
    //         'tgl_mulai' => $request->tgl_mulai,
    //         'tgl_selesai' => $request->tgl_selesai,
    //     ]));
    
    //     $mpdf->Output();
    // }

    public function printDataCuci(Request $request) {
        $data = $this->getDataCuci($request);
        if (!$data) {
            return redirect('');
        }
    
        // Group the data by month
        $groupedData = [];
        foreach ($data as $record) {
            $month = date('Y-m', strtotime($record->tanggal));
            if (!isset($groupedData[$month])) {
                $groupedData[$month] = [];
            }
            $groupedData[$month][] = $record;
        }
    
        $title = 'Invoice';
        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => storage_path('framework'),
            'default_font' => 'Arial',
        ]);
    
        $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);
    
        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1);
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
        
        $html = view('laporan.ppi.pdf-cuci', [
            'groupedData' => $groupedData,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
        ])->render();
    
        $mpdf->WriteHTML($html);
        $mpdf->Output();
    }
    
   
    
    

    public function printDataBenjam(Request $request) {
        $data = $this->getDataBenjam($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'Invoice';
        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => storage_path('framework'),
            'default_font' => 'Arial',
        ]);
    
        $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);
    
        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1);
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
        $mpdf->WriteHTML(view('laporan.ppi.pdf-benjam', [
            'data' => $data,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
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
        $mpdf->WriteHTML(view('laporan.ppi.pdf-ido', [
            'data' => $data,
            'tgl_mulai'     => $request->tgl_mulai,
            'tgl_selesai'   => $request->tgl_selesai,
        ]));

        $mpdf->Output();
    }



    

   

    private function getDataApd($request) {
        // Mengonversi format bulan-tahun menjadi tanggal lengkap
        $startDate = date("Y-m-01", strtotime($request->tgl_mulai . '-01'));
        $endDate = date("Y-m-t", strtotime($request->tgl_selesai . '-01'));
        $unit_apd = $request->unit_apd;
        $tindakan_apd = $request->tindakan_apd;
    
        $query = "
            SELECT 
                dbo.ppiTrnNilai.tindakan_nama,
                dbo.pegawai.nama AS petugas, 
                dbo.ppiTrnNilai.tanggal,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'MASKER' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS masker_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'MASKER' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS masker_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'SARUNG TANGAN' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS sarung_tangan_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'SARUNG TANGAN' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS sarung_tangan_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'NURSE CAP/PELINDUNG KEPALA' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS nurse_cap_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'NURSE CAP/PELINDUNG KEPALA' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS nurse_cap_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'APRON' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS apron_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'APRON' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS apron_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'KACAMATA/GOOGLE' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS kacamata_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'KACAMATA/GOOGLE' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS kacamata_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'JUMPSUIT/HAZMAT' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS jumpsuit_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'JUMPSUIT/HAZMAT' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS jumpsuit_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'SEPATU' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS sepatu_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'SEPATU' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS sepatu_tidak
            FROM dbo.ppiTrnNilai
            INNER JOIN dbo.ppiTrnNilaiDetail ON dbo.ppiTrnNilai.id = dbo.ppiTrnNilaiDetail.kode_id
            INNER JOIN dbo.pegawai ON dbo.ppiTrnNilai.penanggung_jawab = dbo.pegawai.id
            INNER JOIN dbo.ppiJenisSub ON dbo.ppiTrnNilaiDetail.jenis_sub_id = dbo.ppiJenisSub.id
            WHERE dbo.ppiTrnNilai.jenis_id = 2
            AND dbo.ppiTrnNilai.tanggal BETWEEN ? AND ?";
    
        $parameters = [$startDate, $endDate];
    
        if (!empty($tindakan_apd)) {
            $query .= " AND dbo.ppiTrnNilaiDetail.tindakan_id = ?";
            $parameters[] = $tindakan_apd;
        }
    
        if (!empty($unit_apd)) {
            $query .= " AND dbo.ppiTrnNilai.unit_id = ?";
            $parameters[] = $unit_apd;
        }
    
        $query .= " GROUP BY dbo.ppiTrnNilai.tindakan_nama, dbo.pegawai.nama, dbo.ppiTrnNilai.tanggal";
    
        $data = DB::select($query, $parameters);
    
        return $data;
    }   

    private function getDataCuci($request) {
        $startDate = date("Y-m-01", strtotime($request->tgl_mulai . '-01'));
        $endDate = date("Y-m-t", strtotime($request->tgl_selesai . '-01'));
        $unit_cuci = $request->unit_cuci;
        $tindakan_apd = $request->tindakan_apd;

        $query = DB::table('ppiTrnNilai')
            ->join('ppiTrnNilaiDetail', 'ppiTrnNilai.id', '=', 'ppiTrnNilaiDetail.kode_id')
            ->join('ppiJenisSub', 'ppiTrnNilaiDetail.jenis_sub_id', '=', 'ppiJenisSub.id')
            ->join('pegawai', 'ppiTrnNilai.penanggung_jawab', '=', 'pegawai.id')
            ->join('barang_unit', 'ppiTrnNilai.unit_id', '=', 'barang_unit.id')
            ->select(
                'ppiTrnNilai.tanggal',
                DB::raw('SUM(CASE WHEN ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) as num'),
                DB::raw('COUNT(ppiTrnNilaiDetail.nilai) as denum')
            )
            ->where('ppiTrnNilai.jenis_id', 1)
            ->whereBetween('ppiTrnNilai.tanggal', [$startDate, $endDate])
            ->groupBy('ppiTrnNilai.tanggal');

        if (!empty($tindakan_apd)) {
            $query->where('ppiTrnNilaiDetail.tindakan_id', $tindakan_apd);
        }

        if (!empty($unit_cuci)) {
            $query->where('ppiTrnNilai.unit_id', $unit_cuci);
        }

        $data = $query->get();

        return $data;
    }   
    
    private function getDataBenjam($request) {
        $startDate = $request->tgl_mulai;
        $endDate = $request->tgl_selesai;
        $unit_benjam = $request->unit_benjam;
        
        if ($unit_benjam == '') {
            $data = PpiTrnNilai::where('tindakan_nama', 'like', '%tajam%')
                    ->whereBetween('tanggal', [$startDate, $endDate])
                    ->selectRaw('*')
                    ->with('detail', 'unit', 'jenis', 'pegawai')
                    ->get();
        } else {
            $data = PpiTrnNilai::where('tindakan_nama', 'like', '%tajam%')
                    ->where('unit_id', $request->unit_id)
                    ->whereBetween('tanggal', [$startDate, $endDate])
                    ->selectRaw('*')
                    ->with('detail', 'unit', 'jenis', 'pegawai')
                    ->get();
        }
        
        return $data;
    }           
    

    private function getDataIdo($request) {
        $startDate = $request->tgl_mulai;
        $endDate = $request->tgl_selesai;
    
        $data = PpiIdo::whereBetween('tanggal', [$startDate, $endDate])
                ->with('kontrol')
                ->get();
    
        return $data;
    }

    private function getDataCuciLengkap($request) {
        // Mengonversi format bulan-tahun menjadi tanggal lengkap
        $startDate                  = date("Y-m-01", strtotime($request->tgl_mulai . '-01'));
        $endDate                    = date("Y-m-t", strtotime($request->tgl_selesai . '-01'));
        $unit_cucilengkap           = $request->unit_cucilengkap;
        $tindakan_cucilengkap       = $request->tindakan_cucilengkap;
    
        $query = "
            SELECT 
                dbo.ppiTrnNilai.tindakan_nama,
                dbo.pegawai.nama AS petugas, 
                dbo.ppiTrnNilai.tanggal,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'MASKER' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS masker_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'MASKER' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS masker_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'SARUNG TANGAN' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS sarung_tangan_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'SARUNG TANGAN' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS sarung_tangan_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'NURSE CAP/PELINDUNG KEPALA' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS nurse_cap_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'NURSE CAP/PELINDUNG KEPALA' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS nurse_cap_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'APRON' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS apron_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'APRON' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS apron_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'KACAMATA/GOOGLE' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS kacamata_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'KACAMATA/GOOGLE' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS kacamata_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'JUMPSUIT/HAZMAT' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS jumpsuit_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'JUMPSUIT/HAZMAT' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS jumpsuit_tidak,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'SEPATU' AND dbo.ppiTrnNilaiDetail.nilai = 100 THEN 1 ELSE 0 END) AS sepatu_ya,
                SUM(CASE WHEN dbo.ppiJenisSub.jenis_nama_sub = 'SEPATU' AND dbo.ppiTrnNilaiDetail.nilai = 0 THEN 1 ELSE 0 END) AS sepatu_tidak
            FROM dbo.ppiTrnNilai
            INNER JOIN dbo.ppiTrnNilaiDetail ON dbo.ppiTrnNilai.id = dbo.ppiTrnNilaiDetail.kode_id
            INNER JOIN dbo.pegawai ON dbo.ppiTrnNilai.penanggung_jawab = dbo.pegawai.id
            INNER JOIN dbo.ppiJenisSub ON dbo.ppiTrnNilaiDetail.jenis_sub_id = dbo.ppiJenisSub.id
            WHERE dbo.ppiTrnNilai.jenis_id = 2
            AND dbo.ppiTrnNilai.tanggal BETWEEN ? AND ?";
    
        $parameters = [$startDate, $endDate];
    
        if (!empty($tindakan_apd)) {
            $query .= " AND dbo.ppiTrnNilaiDetail.tindakan_id = ?";
            $parameters[] = $tindakan_apd;
        }
    
        if (!empty($unit_apd)) {
            $query .= " AND dbo.ppiTrnNilai.unit_id = ?";
            $parameters[] = $unit_apd;
        }
    
        $query .= " GROUP BY dbo.ppiTrnNilai.tindakan_nama, dbo.pegawai.nama, dbo.ppiTrnNilai.tanggal";
    
        $data = DB::select($query, $parameters);
    
        return $data;
    }   




    

    
}
