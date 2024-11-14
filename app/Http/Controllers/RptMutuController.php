<?php

namespace App\Http\Controllers;

use App\Models\MutuIndikator;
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
use Yajra\DataTables\DataTables;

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
     
    public function previewDataRekap(Request $request) {
        
        $data = $this->getDataRekap($request);
        
        
        return view('laporan.mutu.pdf-rekap', [
            'data'                  => $data,
            'tgl_mulai_rekap'       => $request->tgl_mulai_rekap,
            'tgl_selesai_rekap'     => $request->tgl_selesai_rekap,
        ]);
    }
    
    public function previewDataJenis(Request $request){
        $data = $this->getDataJenis($request);



        return view('laporan.mutu.pdf-jenis', [
            'data'                  => $data,
            'tgl_mulai_jenis'       =>$request->tgl_mulai,
            'tgl_selesai_jenis'     =>$request->tgl_selesai, 
        ]);
    }

    public function previewDataUnit(Request $request){
        $data = $this->getDataUnit($request);



        return view('laporan.mutu.pdf-unit', [
            'data'                  => $data,
        ]);
    }

    public function formEdit(Request $request)
    {
        
        if (!$request->ajax()) {
            return redirect('');
        }

        // Retrieve the data for the specific 'id'
        $data = MutuKirimIndikator::with(['jenis','mutuunit', 'tipe', 'indikator','user'])
                    ->where('id', $request->id)->first();

        //dd( $data->unit_id);
        if (!$data) {
            return redirect()->back()->withErrors('Data not found.');
        }

        $bulan = $data->bulan;
        $tahun = $data->tahun;

        $bulanNames = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $namaBulan = $bulanNames[$bulan] ?? $bulan;
        $unit_id = $data->unit_id; 

        $sensus = MutuTrnIndikator::with(['indikator', 'indikatorUnit', 'user'])
                    ->whereMonth('tgl_tran', $bulan)
                    ->whereYear('tgl_tran', $tahun)
                    ->whereHas('indikatorUnit', function($query) use ($unit_id) {
                        $query->where('unit_id', $unit_id);
                    })
                    ->get();
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$bulan, (int)$tahun);
       
        $pemantauan = MutuTrnIndikator::with(['indikator', 'indikatorUnit', 'user'])
                                    ->whereYear('tgl_tran', $tahun)
                                    ->whereMonth('tgl_tran', $bulan)
                                    ->whereHas('indikatorUnit', function($query) use ($unit_id) {
                                        $query->where('unit_id', $unit_id);
                                    })
                                    ->get()
                                    ->groupBy(function($date) {
                                        return Carbon::parse($date->tgl_tran)->format('F Y'); // Group by "January 2024"
                                    });

        $aggregatedData = [];
            foreach ($pemantauan as $monthYear => $groupedData) {
                $firstRecord = $groupedData->first(); 
            
                if ($firstRecord && isset($firstRecord->indikator)) {
                    $aggregatedData[] = [
                        'month_year' => $monthYear,
                        'target' => $firstRecord->indikator->ukuran . ' ' . $firstRecord->indikator->standar,
                        'capaian' => $groupedData->avg('hasil'),
                        'numerator' => $groupedData->sum('num'),
                        'denumerator' => $groupedData->sum('denum'),
                    ];
                }
                
            }
          // dd($aggregatedData);



        return view('laporan.mutu.form-unit', [
            'data'              => $data,
            'bulan'             => $namaBulan,
            'daysInMonth'       => $daysInMonth,
            'month'             => $bulan,
            'year'              => $tahun,
            'sensus'            => $sensus,
            'aggregatedData'    => $aggregatedData
        ]);
    }

 

    public function printData(Request $request) {
        $data = $this->getData($request);
        $groupedData = $data->groupBy('unit_id')->map(function ($unitData) {
            return $unitData->groupBy('indikator_id');
        });
    

        if (!$data) {
            return redirect()->back()->with('error', 'No data available.');
        }
    

        $title = 'Laporan Mutu Unit';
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
            </table>'
        );
        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'Legal'; 
        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', $paper_type);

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
            'data'              => $data,
            'tgl_selesai_jenis' => $request->tgl_selesai_jenis,
            'tgl_mulai_jenis'   => $request->tgl_mulai_jenis,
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
            'tgl_mulai_rekap'   => $request->tgl_mulai_rekap,
            'tgl_selesai_rekap' => $request->tgl_selesai_rekap,
        ]));
    
        $mpdf->Output();
    }

    public function printDataUnit(Request $request) {
        $data = $this->getDataUnit($request);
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
        $mpdf->WriteHTML(view('laporan.mutu.pdf-unit', [
            'data' => $data,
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
    
    
     
     
    

    private function getDataRekap($request) {
        $tglMulaiRekap      = $request->tgl_mulai_rekap;
        $tglSelesaiRekap    = $request->tgl_selesai_rekap;
    
        $dateStart          = Carbon::createFromFormat('m-Y', $tglMulaiRekap)->startOfMonth();
        $dateEnd            = Carbon::createFromFormat('m-Y', $tglSelesaiRekap)->endOfMonth();
    
        $unit_rekap         = $request->unit_rekap;
        $indikator_rekap    = $request->indikator_rekap;
        $jenis_indikator    = $request->jenis_indikator;
        $query = MutuKirimIndikator::with(['jenis', 'mutuunit', 'tipe', 'indikator', 'mutuunit.unit'])
                                    ->whereBetween('tanggal', [$dateStart, $dateEnd]);
    
        // Filter by unit if provided
        if (!empty($unit_rekap)) {
            // $query->whereHas('mutuunit', function($q) use ($unit_rekap) {
            //     $q->where('unit_id', $unit_rekap);
            // });
            $query->where('unit_id', $unit_rekap);
        }
        if (!empty($indikator_rekap)) {
            $query->where('indikator_id', $indikator_rekap);
        }
        if (!empty($jenis_indikator)) {
            $query->where('jenis_id', $jenis_indikator);
        }
        $data = $query->get();
        
        return $data;
    }
    



    public function getDataJenis(Request $request) {
        $tglMulaiRekap = $request->tgl_mulai_jenis;
        $tglSelesaiRekap = $request->tgl_selesai_jenis;
    

        if (!empty($tglMulaiRekap)) {
            $tglMulaiRekap = \Carbon\Carbon::createFromFormat('m-Y', $tglMulaiRekap)->startOfMonth()->toDateString();
        }
        if (!empty($tglSelesaiRekap)) {
            $tglSelesaiRekap = \Carbon\Carbon::createFromFormat('m-Y', $tglSelesaiRekap)->endOfMonth()->toDateString();
        }
        $query = "
            SELECT 
                dkk.bulan, 
                dkk.tahun,
                dkk.indikator_id, 
                dkk.jenis_id,
                dj.nama AS nama_jenis, 
                di.nama AS indikator_nama,
                STUFF((
                    SELECT ', ' + du.nama
                    FROM dbo.mutuUnit du
                    INNER JOIN dbo.mutuKirimIndikator dkk2 ON du.id = dkk2.unit_id
                    WHERE dkk2.indikator_id = dkk.indikator_id
                    AND dkk2.bulan = dkk.bulan
                    AND dkk2.tahun = dkk.tahun
                    AND dkk2.jenis_id = dkk.jenis_id
                    FOR XML PATH(''), TYPE).value('.', 'NVARCHAR(MAX)'), 1, 2, '') AS nama_unit,
                di.formula, 
                SUM(dti.num) AS total_num, 
                SUM(dti.denum) AS total_denum,
                CASE 
                    WHEN di.formula = 1 THEN 
                        CASE 
                            WHEN SUM(dti.denum) > 0 THEN 
                                (SUM(dti.num) / CAST(SUM(dti.denum) AS FLOAT)) * 100
                            ELSE 
                                0
                        END
                    WHEN di.formula = 2 THEN 
                        SUM(dti.num)
                    ELSE 
                        0
                END AS avg_hasil
            FROM 
                dbo.mutuKirimIndikator dkk
            INNER JOIN
                dbo.mutuUnit du ON dkk.unit_id = du.id 
            INNER JOIN
                dbo.mutuIndikator di ON dkk.indikator_id = di.id 
            INNER JOIN
                dbo.mutuJenis dj ON dkk.jenis_id = dj.id 
            INNER JOIN
                dbo.mutuTrnIndikator dti ON dkk.indikator_unit_id = dti.indikator_unit_id
            WHERE 
                dkk.tanggal BETWEEN ? AND ?
        ";
    
        // Parameters for the query
        $parameters = [$tglMulaiRekap, $tglSelesaiRekap];
    
        // Add optional filters if provided
        $indikator_jenis = $request->indikator_jenis;
        if (!empty($indikator_jenis)) {
            $query .= " AND dkk.indikator_id = ?";
            $parameters[] = $indikator_jenis;
        }
    
        $jenis_indikator_jenis = $request->jenis_indikator_jenis;
        if (!empty($jenis_indikator_jenis)) {
            $query .= " AND dkk.jenis_id = ?";
            $parameters[] = $jenis_indikator_jenis;
        }
    
        // Grouping by required fields
        $query .= "
            GROUP BY 
                dkk.bulan, 
                dkk.tahun, 
                dj.nama, 
                di.nama,
                di.formula,
                dkk.indikator_id,
                dkk.jenis_id
        ";
    
        // Execute the query
        $data = DB::select($query, $parameters);
    
        return $data;
    }


    private function getDataUnit(Request $request) {
    
        
        $indikator = $request->indikator;
        $unit_id = $request->unit_unit;
        $jenis_indikator_unit = $request->jenis_indikator_unit;

        $query =  MutuKirimIndikator::with(['jenis','mutuunit', 'unit','tipe', 'indikator','user'])
                                    ->where('validasi_pj',1)                                
                                    ->select(['*',]);
        if (!empty($unit_id)) {
            $query->where('unit_id',  $unit_id);
        }
        if (!empty($indikator)) {
            $query->where('indikator_id', $indikator);
        }
        if (!empty($jenis_indikator_unit)) {
            $query->where('jenis_id', $jenis_indikator_unit);
        }
    
        $data = $query->get();
    
        return $data;
    }
    


    public function barIndikator(Request $request)
    {
        try {
            $tgl_mulai_jenis = $request->input('tgl_mulai_jenis');
            $tgl_selesai_jenis = $request->input('tgl_selesai_jenis');
            $indikator_jenis = $request->input('indikator_jenis');
            $jenis_indikator_jenis = $request->input('jenis_indikator_jenis');

            $tgl_mulai_jenis = Carbon::createFromFormat('Y-m-d', $tgl_mulai_jenis)->startOfDay(); 
            $tgl_selesai_jenis = Carbon::createFromFormat('Y-m-d', $tgl_selesai_jenis)->endOfDay(); 

            $query = "
                SELECT 
                    dkk.bulan, 
                    dkk.tahun,
                    dkk.indikator_id, 
                    dkk.jenis_id,
                    dj.nama AS nama_jenis, 
                    di.nama AS indikator_nama,
                    STUFF((SELECT ', ' + du.nama
                        FROM dbo.mutuUnit du
                        INNER JOIN dbo.mutuKirimIndikator dkk2 ON du.id = dkk2.unit_id
                        WHERE dkk2.indikator_id = dkk.indikator_id
                        AND dkk2.bulan = dkk.bulan
                        AND dkk2.tahun = dkk.tahun
                        AND dkk2.jenis_id = dkk.jenis_id
                        FOR XML PATH(''), TYPE).value('.', 'NVARCHAR(MAX)'), 1, 2, '') AS nama_unit,
                    di.formula, 
                    SUM(dti.num) AS total_num, 
                    SUM(dti.denum) AS total_denum,
                    CASE 
                        WHEN di.formula = 1 THEN 
                            CASE 
                                WHEN SUM(dti.denum) > 0 THEN 
                                    (SUM(dti.num) / CAST(SUM(dti.denum) AS FLOAT)) * 100
                                ELSE 
                                    0
                            END
                        WHEN di.formula = 2 THEN 
                            SUM(dti.num)
                        ELSE 
                            0
                    END AS avg_hasil
                FROM 
                    dbo.mutuKirimIndikator dkk
                INNER JOIN
                    dbo.mutuUnit du ON dkk.unit_id = du.id 
                INNER JOIN
                    dbo.mutuIndikator di ON dkk.indikator_id = di.id 
                INNER JOIN
                    dbo.mutuJenis dj ON dkk.jenis_id = dj.id 
                INNER JOIN
                    dbo.mutuTrnIndikator dti ON dkk.indikator_unit_id = dti.indikator_unit_id
                WHERE 
                    CAST(dkk.tanggal AS DATE) BETWEEN ? AND ?";

            // Parameters for the query
            $parameters = [$tgl_mulai_jenis, $tgl_selesai_jenis];

            // Add optional filters for indikator_jenis and jenis_indikator_jenis
            if (!empty($indikator_jenis)) {
                $query .= " AND dkk.indikator_id = ?";
                $parameters[] = $indikator_jenis;
            }
            
            if (!empty($jenis_indikator_jenis)) {
                $query .= " AND dkk.jenis_id = ?";
                $parameters[] = $jenis_indikator_jenis;
            }

            // Ensure there's a space before GROUP BY
            $query .= " GROUP BY 
                dkk.bulan, 
                dkk.tahun, 
                dj.nama, 
                di.nama,
                di.formula,
                dkk.indikator_id,
                dkk.jenis_id";

            // Debugging: log the final query and parameters
           // Log::info("SQL Query: " . $query);
           // Log::info("Parameters: ", $parameters);

            $data = DB::select($query, $parameters);

            // Return the result as JSON
            return response()->json($data);

        } catch (\Exception $e) {
            // Return error message
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // public function tableMain(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     $bulanTahun = $request->bulan_unit;
    
    //     $bulanTahun = $request->bulan_unit;
    //         if ($bulanTahun && !preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
    //             throw new \Exception('Invalid date format.');
    //         }
    //         $date = Carbon::createFromFormat('m-Y', $bulanTahun);
    //         $bulan = $date->format('m');
    //         $tahun = $date->format('Y');


    //     $data = MutuKirimIndikator::with(['jenis', 'mutuunit', 'unit', 'tipe', 'indikator', 'user'])
    //             ->where('validasi_pj', 1);

    //         if ($request->unit_unit) {
    //             $data->where('unit_id', $request->unit_unit);
    //         }

    //         if ($request->indikator_unit) {
    //             $data->where('indikator_id', $request->indikator_unit);
    //         }

    //         if ($request->jenis_indikator_unit) {
    //             $data->where('jenis_id', $request->jenis_indikator_unit);
    //         }
    //         if ($bulanTahun) {
    //             $data->where('bulan', $bulan)->where('tahun', $tahun);
    //         }

    //     return DataTables::of($data)
    //         ->addColumn('ket', function ($data) {
    //             $ket = 'Belum ada Laporan';

    //             $bulanNames = [
    //                 '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    //                 '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    //                 '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    //             ];

    //             $bulan = $data->bulan;
    //             $namaBulan = $bulanNames[$bulan] ?? $bulan;

    //             $ket = '<center>' .
    //                 '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
    //                     '<button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-bs-toggle="dropdown" aria-expanded="false">' .
    //                         '<i class="icofont icofont-read-book"></i> Laporan' .
    //                     '</button>' .
    //                     '<ul class="dropdown-menu">' .
    //                         '<li>' .
    //                             '<a class="dropdown-item" data-bs-toggle="modal" data-title="Laporan : ' . $namaBulan . '"' .
    //                             ' data-post-id="' . $data->id . '" data-action-url="indikator/formLaporan" data-bs-target="#form-modal">' .
    //                             'Laporan (' . $namaBulan . ')</a>' .
    //                         '</li>' .
    //                         '<li>' .
    //                             '<a class="dropdown-item" data-bs-toggle="modal" data-title="Validasi Mutu : ' . $namaBulan . '"' .
    //                             ' data-post-id="' . $data->id . '" data-action-url="indikator/formValidasiMutu" data-bs-target="#form-modal">' .
    //                             'Validasi Mutu (' . $namaBulan . ')</a>' .
    //                         '</li>' ;
    //                     if ($data->dok_pendukung !== null) {
    //                             $documents = json_decode($data->dok_pendukung, true);
    //                             $ket .= '<li>';
    //                             foreach ($documents as $document) {
    //                                 $fileUrl = asset('storage/mutuPendukung/' . $document); 
    //                                 $ket .= '<a class="dropdown-item" href="' . $fileUrl . '" target="_blank">' . 
    //                                             'Download Dokumen (' . $document . ')' . 
    //                                         '</a><br>'; 
    //                             }
    //                             $ket .= '</li>';
    //                     }
    //                     '</ul>' .
    //                 '</div>' .
    //             '</center>';

    //             return $ket;
    //         })
    //         ->addColumn('namaBulan', function ($data) {
    //             $bulanNames = [
    //                 '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
    //                 '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
    //                 '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    //             ];

    //             $bulan = $data->bulan;
    //             $namaBulan = $bulanNames[$bulan] ?? $bulan;

    //             $ket =  $namaBulan ;

    //             return $ket;
    //         })
    //         ->rawColumns(['ket','namaBulan'])
    //         ->make(true);
    // }

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        // Validasi input bulan_unit
       

        // Query data
        $data = MutuKirimIndikator::with(['jenis', 'mutuunit', 'unit', 'tipe', 'indikator', 'user'])
                ->where('validasi_pj', 1);

        if ($request->unit_unit) {
            $data->where('unit_id', $request->unit_unit);
        }

        if ($request->indikator_unit) {
            $data->where('indikator_id', $request->indikator_unit);
        }

        if ($request->jenis_indikator_unit) {
            $data->where('jenis_id', $request->jenis_indikator_unit);
        }

        if ($request->bulan_unit) {

            $bulanTahun = $request->bulan_unit;
            if ($bulanTahun && !preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }
    
            // Memisahkan bulan dan tahun dari input
            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
            $bulan = $date->format('m');
            $tahun = $date->format('Y');

            $data->where('bulan', $bulan)->where('tahun', $tahun);
        }

        // DataTables
        return DataTables::of($data)
            ->addColumn('ket', function ($data) {
                $bulanNames = [
                    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                ];

                $namaBulan = $bulanNames[$data->bulan] ?? $data->bulan;
                $ket = '<center><div class="btn-group btn-group-sm" role="group">';

                // Tombol Dropdown Laporan dan Validasi
                $ket .= '<button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-bs-toggle="dropdown">
                            <i class="icofont icofont-read-book"></i> Laporan
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" data-bs-toggle="modal" data-title="Laporan: ' . $namaBulan . '"
                                data-post-id="' . $data->id . '" data-action-url="indikator/formLaporan" data-bs-target="#form-modal">
                                Laporan (' . $namaBulan . ')</a></li>
                            <li><a class="dropdown-item" data-bs-toggle="modal" data-title="Validasi Mutu: ' . $namaBulan . '"
                                data-post-id="' . $data->id . '" data-action-url="indikator/formValidasiMutu" data-bs-target="#form-modal">
                                Validasi Mutu (' . $namaBulan . ')</a></li>';

                // Menampilkan Dokumen Pendukung
                if ($data->dok_pendukung !== null) {
                    $documents = json_decode($data->dok_pendukung, true);
                    foreach ($documents as $document) {
                        $fileUrl = asset('storage/mutuPendukung/' . $document);
                        $ket .= '<li><a class="dropdown-item" href="' . $fileUrl . '" target="_blank">Download Dokumen (' . $document . ')</a></li>';
                    }
                }

                $ket .= '</ul></div></center>';
                return $ket;
            })
            ->addColumn('namaBulan', function ($data) {
                $bulanNames = [
                    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                ];
                return $bulanNames[$data->bulan] ?? $data->bulan;
            })
            ->rawColumns(['ket', 'namaBulan'])
            ->make(true);
    }





    

    
}
