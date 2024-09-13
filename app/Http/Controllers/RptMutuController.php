<?php

namespace App\Http\Controllers;

use App\Models\MutuKirimIndikator;
use App\Models\MutuTrnIndikator;
use App\Models\PpiIdo;
use Carbon\Carbon;
use App\Models\PpiTrnNilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Mpdf\Mpdf;

class RptMutuController extends Controller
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

        return view('laporan.mutu.index', [
           
        ]);
    }

    // public function previewData(Request $request) {
    //     $data = $this->getData($request);
    
    //     // Group data by unit_id
    //     $groupedData = $data->groupBy('unit_id');
    
    //     return view('laporan.mutu.pdf', [
    //         'groupedData' => $groupedData,
    //         'bulanTahun'  => $request->tgl_mulai,
    //         'unit'        => $request->unit
    //     ]);
    // }

    public function previewData(Request $request) {
        $data = $this->getData($request);
    
        // Group data by unit_id and then by indikator_id
        $groupedData = $data->groupBy('unit_id')->map(function ($unitData) {
            return $unitData->groupBy('indikator_id');
        });
    
        return view('laporan.mutu.pdf', [
            'groupedData' => $groupedData,
            'bulanTahun'  => $request->tgl_mulai,
            'unit'        => $request->unit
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
    
        return view('laporan.mutu.pdf-cuci', [
            'groupedData' => $groupedData,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
        ]);
    }
    

   
    
    
    
    

    public function previewDataBenjam(Request $request){
        $data = $this->getDataBenjam($request);



        return view('laporan.mutu.pdf-benjam', [
            'data'          => $data,
            'tgl_mulai'     =>$request->tgl_mulai,
            'tgl_selesai'   =>$request->tgl_selesai,
        ]);
    }

    public function previewDataIdo(Request $request) {
        $data = $this->getDataIdo($request);
    
        return view('laporan.mutu.pdf-ido', [
            'data'          => $data,
            'tgl_mulai'     => $request->tgl_mulai,
            'tgl_selesai'   => $request->tgl_selesai,
        ]);
    }



   
  

    // public function printData(Request $request){
     
    //     $data = $this->getData($request);
    //     $groupedData = $data->groupBy('unit_id')->map(function ($unitData) {
    //         return $unitData->groupBy('indikator_id');
    //     });
    //     if (!$data) {
    //         return redirect('');
    //     }
    //     $title = 'Invoice';
    //     $mpdf = new Mpdf([
    //         'tempDir' =>  storage_path('framework'),
    //         'default_font' => 'Arial',
    //     ]);

    //     $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
    //     $mpdf->setTitle($title);
    //     $mpdf->SetHTMLHeader($header);

    //     $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1,);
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
    //     $mpdf->WriteHTML(view('laporan.mutu.pdf', [
    //         'groupedData' => $groupedData,
    //         //'bulanTahun'  => $request->bln_mulai,
    //         'unit'        => $request->unit
    //     ]));

    //     $mpdf->Output();
    // }

    public function printData(Request $request) {
        // Retrieve data based on the request parameters
        $data = $this->getData($request);
        // Group the data by unit_id and then by indikator_id
        $groupedData = $data->groupBy('unit_id')->map(function ($unitData) {
            return $unitData->groupBy('indikator_id');
        });
    
        // If no data is retrieved, redirect to a specific page or show an error message
        if (!$data) {
            return redirect()->back()->with('error', 'No data available.');
        }
    
        // Set the title and initialize MPDF with specific configurations
        $title = 'Laporan Mutu Unit';
        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => storage_path('framework'), // Temporary directory
            'default_font' => 'Arial', // Set default font
        ]);
    
        // Set the header, watermark, and footer for the PDF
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
            </table>'
        );
    
        // Set page margins and paper type
        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'Legal'; 
    
        // Add a new page to the PDF document
        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', $paper_type);
    
        // Render the HTML view and write it to the PDF
        $mpdf->WriteHTML(view('laporan.mutu.pdf', [
            'groupedData' => $groupedData,
            'unit' => $request->unit
        ]));
    
        // Output the PDF to the browser
        $mpdf->Output();
    }
    

    

    public function printDataJenis(Request $request) {
        $data = $this->getDataJenis($request);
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
        
        $html = view('laporan.mutu.pdf-jenis', [
            'groupedData' => $groupedData,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
        ])->render();
    
        $mpdf->WriteHTML($html);
        $mpdf->Output();
    }
    
   
    
    

    public function printDataRekap(Request $request) {
        $data = $this->getDataRekap($request);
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
        $mpdf->WriteHTML(view('laporan.mutu.pdf-rekap', [
            'data' => $data,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
        ]));
    
        $mpdf->Output();
    }
    



    private function getData(Request $request) {
        $bulanTahun = $request->tgl_mulai;
    
        if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
            throw new \Exception('Invalid date format.');
        }
    
        $date = Carbon::createFromFormat('m-Y', $bulanTahun);
        $bulan = $date->format('m');
        $tahun = $date->format('Y');
        $indikator = $request->indikator;
        $unit_id = $request->unit;
    
        // Get the indikator_ids from mutuKirimIndikator
        $validIndikatorIds = MutuKirimIndikator::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->pluck('indikator_id')
            ->unique();
    
        // Query MutuTrnIndikator with the filtered indikator_ids
        $query = MutuTrnIndikator::with(['indikator', 'indikatorUnit', 'user'])
            ->whereIn('indikator_id', $validIndikatorIds)
            ->whereMonth('tgl_tran', $bulan)
            ->whereYear('tgl_tran', $tahun);
    
        if (!empty($unit_id)) {
            $query->whereHas('indikatorUnit', function($q) use ($unit_id) {
                $q->where('unit_id', $unit_id);
            });
        }
        if (!empty($indikator)) {
            $query->where('indikator_id', $indikator);
        }
    
        $data = $query->get();
    
        return $data;
    }
    
    
    
    
    

    private function getDataJenis($request) {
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
    
    private function getDataRekap($request) {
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
    

   




    

    
}
