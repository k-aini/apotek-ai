<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\MutuJenis;
use App\Models\BarangUnit;
use Carbon\Carbon;
use App\Models\Groups;
use App\Models\MutuIndikator;
use App\Models\MutuIndikatorUnit;
use App\Models\MutuKirimIndikator;
use App\Models\MutuTipe;
use App\Models\MutuTrnIndikator;
use App\Models\MutuUnit;
use Mpdf\Mpdf;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Log; 

class MutuIndikatorController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $stat;
    protected $satuan;
    protected $satuan2;

    public function __construct()
    {
        $this->middleware('auth');
        $this->stat = [
            'Aktif',
            'Tidak',
        ];
       
       
    } 

    public function index()
    {
        $user   = Auth::user();
        if (Auth::user()->group_id == 14) {
            $unit = MutuUnit::whereIn('id', [11, 12, 13, 14, 15])->get();
        } elseif (Auth::user()->group_id == 11) {
            $unit = MutuUnit::whereIn('id', [19, 16, 18])->get();
        } else {
            $unit = ($user->unit == 1 || $user->unit == 82) ? MutuUnit::all() : $user->unit;
        }

        // $unit   = ($user->unit == 1 || $user->unit == 82) ? MutuUnit::all() : $user->unit;
        $jenis  = MutuJenis::all() ;
        if($user->unit == 1 ||  $user->unit == 82 ){ 
            $akses = 1;
        }
        else{
            $akses = 0;
        }
        

        return view('mutu-ppi.mutu.index', [
            'unit'                  => $unit,
            'jenis'                 => $jenis,
            'akses'                 => $akses,
            'url2'                   => url('/indikator/insertData')

        ]);
    }


   
    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user   = Auth::user();
        $unit   = ($user->unit == 1 || $user->unit == 70) ? BarangUnit::all() : $user->unit;
        $jenis  = MutuJenis::all();
        $tipe   =  MutuTipe::all();
        return view('mutu-ppi.mutu.form', [
            'url'                   => url('/indikator/insertData'),
            'unit'                  => $unit,
            'stat'                  => $this->stat,
            'jenis'                 => $jenis,
            'tipe'                  => $tipe,
            'selected_units'        => [] 
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user   = Auth::user();
        $unit   = ($user->unit == 1 || $user->unit == 70) ? BarangUnit::all() : $user->unit;
        $jenis  = MutuJenis::all();
        $tipe   =  MutuTipe::all();
        $data = MutuIndikator::selectRaw('*')
                            ->where('id', $request->id)->first();
        $selected_units = json_decode($data->unit, true);
        //$selected_units = is_array($selected_units) ? $selected_units : [];
        return view('mutu-ppi.mutu.form', [
            'url' => url('/indikator/insertData'),
            'unit'                  => $unit,
            'stat'                  => $this->stat,
            'jenis'                 => $jenis,
            'tipe'                  => $tipe,
            'data'                  => $data,
            'selected_units'        => $selected_units
        ]);
    } 


    public function formIndikator(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
      
        
        $data2 = MutuIndikatorUnit::with(['indikator','unit','indikator.jenis'])
                            ->where('id', $request->id)->first();

        $data = MutuIndikator::with(['jenis','mutuunit','tipe']) 
                            ->where('id', $data2->indikator_id)->first();

        return view('mutu-ppi.mutu.formIndikator', [
            'url'               => url('/indikator/insertIndikator'),
            'urlkirim'          => url('/indikator/KirimIndikator'),
            'urlsimpan'         => url('/indikator/SimpanIndikator'),
            'stat'              => $this->stat,
            'data'              => $data,
            'data2'             => $data2,
        ]);
    }

    public function formLaporan(Request $request)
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
                $firstRecord = $groupedData->first(); // This should be an object
            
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



        return view('mutu-ppi.mutu.formLaporan', [
            'data'              => $data,
            'bulan'             => $namaBulan,
            'daysInMonth'       => $daysInMonth,
            'month'             => $bulan,
            'year'              => $tahun,
            'sensus'            => $sensus,
            'aggregatedData'    => $aggregatedData
        ]);
    }


    public function formIndikatorvalidasi(Request $request)
    {
        
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = MutuKirimIndikator::with(['jenis','mutuunit', 'tipe', 'indikator','user'])
                    ->where('id', $request->id)->first();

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
                                        return Carbon::parse($date->tgl_tran)->format('F Y'); 
                                    });

        $aggregatedData = [];
            foreach ($pemantauan as $monthYear => $groupedData) {
                $firstRecord = $groupedData->first(); // This should be an object
            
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

        return view('mutu-ppi.mutu.formIndikatorvalidasi', [
            'url'               => url('/indikator/editKirimKaru'),
            // 'url'               => url('/indikator/insertIndikatorvalidasi'),
            'data'              => $data,
            'bulan'             => $namaBulan,
            'daysInMonth'       => $daysInMonth,
            'month'             => $bulan,
            'year'              => $tahun,
            'sensus'            => $sensus,
            'aggregatedData'    => $aggregatedData
        ]);
    }

    public function formValidasiMutu(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = MutuKirimIndikator::with(['jenis','mutuunit', 'tipe', 'indikator','user','unit'])
                    ->where('id', $request->id)->first();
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
        $dataIndikator = MutuIndikator::with(['jenis','mutuunit', 'tipe','mutuunit.unit'])
        ->where('id', $data->indikator_id)->first();
        
        
        return view('mutu-ppi.mutu.formValidasiMutu', [
            'url'               => url('/indikator/insertDataValidasi'),
            'urlPrint'          => url('/indikator/printDataValidasi'),
            'urlValidasi'       => url('/indikator/insertValidasi'),
            'data'              => $data,
            'bulan'             => $namaBulan,
            'month'             => $bulan,
            'year'              => $tahun,
            'dataIndikator'     => $dataIndikator
        ]);
    }

    public function formDokumenPendukung(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = MutuIndikatorUnit::selectRaw('*') 
        ->with(['indikator','unit','indikator.jenis','laporan']) 
        ->where('id', $request->id)->first();

    
      
       //dd($data->nama);

        return view('mutu-ppi.mutu.formDokumenPendukung', [
            'url' => url('/indikator/insertDokumenPendukung'),
            'stat'                  => $this->stat,
            'data'                  => $data,
        ]);
    }

    public function formBatalKirim(Request $request) 
    {
        //dd($request->id);
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = MutuKirimIndikator::with(['jenis','mutuunit', 'tipe', 'indikator','user'])
        ->where('indikator_unit_id', $request->id)->first();

            return view('mutu-ppi.mutu.formBatalKirim', [
                'url'       => url('/indikator/batalKirimPdca'),
                'data'      =>$data
        ]);
    }

   
    public function printData(Request $request){
        //dd($request->idKirim);
        $data = MutuKirimIndikator::with(['jenis','mutuunit', 'tipe', 'indikator','user','unit'])
        ->where('id', $request->idKirim)->first();

        // Check if $data is found
        if (!$data) {
            return redirect()->back()->withErrors('Data not found.');
        }

        // Extract bulan and tahun
        $bulan = $data->bulan;
        $tahun = $data->tahun;

        $bulanNames = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $namaBulan = $bulanNames[$bulan] ?? $bulan;
        $unit_id = $data->unit->id; 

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
                $firstRecord = $groupedData->first(); // This should be an object
            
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
        $mpdf->WriteHTML(view('mutu-ppi.mutu.formLaporan', [
            'data' => $data,
            'bulan'             => $namaBulan,
            'daysInMonth'       => $daysInMonth,
            'month'             => $bulan,
            'year'              => $tahun,
            'sensus'            => $sensus,
            'aggregatedData'    => $aggregatedData
        ]));

        $mpdf->Output();
    }

    public function printDataValidasi(Request $request)
    {
        // if (!$request->ajax()) {
        //     return redirect('');
        // }
        //dd($request->id);
        $data = MutuKirimIndikator::with(['jenis','mutuunit', 'tipe', 'indikator','user','unit'])
                    ->where('id', $request->id)->first();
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
        $dataIndikator = MutuIndikator::with(['jenis','mutuunit', 'tipe','mutuunit.unit'])
        ->where('id', $data->indikator_id)->first();

        
        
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
        $mpdf->WriteHTML(view('mutu-ppi.mutu.formValidasiMutu', [
            'data'              => $data,
            'bulan'             => $namaBulan,
            'month'             => $bulan,
            'year'              => $tahun,
            'dataIndikator'     => $dataIndikator
        ]));

        $mpdf->Output();
    }

  

    public function mutuUnit($id, Request $request)
    {
        // Ambil bulan_tahun dari query string
        $bulan_tahun = $request->query('bulan_tahun');

        // Jika bulan_tahun ada, pisahkan menjadi bulan dan tahun
        if ($bulan_tahun) {
            $dateParts = explode('-', $bulan_tahun);
            $month = $dateParts[0];
            $year = $dateParts[1];
        } else {
            // Jika tidak ada, gunakan bulan dan tahun saat ini sebagai default
            $month = date('m');
            $year = date('Y');
        }

        // Query untuk mendapatkan data berdasarkan bulan, tahun, dan unit_id
        $data = MutuTrnIndikator::with(['indikator','indikatorUnit', 'user'])
            ->whereMonth('tgl_tran', $month)
            ->whereYear('tgl_tran', $year)
            ->whereHas('indikator', function($query) use ($id) {
                $query->where('indikator_unit_id', $id);
            })
            ->get();

        // Hitung jumlah hari dalam bulan tersebut
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        return view('mutu-ppi.mutu.mutuUnit', [
            'data' => $data,
            'daysInMonth' => $daysInMonth,
            'bulan_tahun' => $bulan_tahun,
            'month' => $month, 
            'year' => $year,   
        ]);
    }


    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            
          
            $validator = Validator::make($request->all(), [
                'nama_unit' => 'required',
                'nama' => [
                    'required',
                    function ($attribute, $value, $fail) use ($request) {
                        $query = DB::table('mutuIndikator')
                            ->where('nama', $value)
                            //->where('unit_id', json_encode($request->nama_unit))
                            ;
                        
                        if ($request->id) {
                            $query->where('id', '!=', $request->id);
                        }
                        
                        $exists = $query->exists();
            
                        if ($exists) {
                            $fail('Nama Indikator di unit sudah ada.');
                        }
                    },
                ],
                'tipe_id' => 'required',
                'periode_analisa' => 'required'
            ]);
            
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => 201,
                    ],
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();

            
            



            if ($request->id) {
                $this->response = MutuIndikator::where('id', $request->id)->update([
                    'unit'              =>json_encode($request->nama_unit),
                    'jenis_id'          => $request->jenis_id,
                    'nama'              => $request->nama,
                    'tujuan'            => $request->tujuan,
                    'definisi'          => $request->definisi,
                    'inklusi'           => $request->inklusi,
                    'eksklusi'          => $request->eksklusi,
                    'frekuensi'         => $request->frekuensi,
                    'tipe_id'           => $request->tipe_id,
                    'periode_analisa'   => $request->periode_analisa,
                    'num'               => $request->numerator,
                    'denum'             => $request->denumerator,
                    'sumber_data'       => $request->sumber_data,
                    'ukuran'            => $request->ukuran,
                    'standar'           => $request->standar,
                    //'nama_pj'           => $request->nama_pj,
                    'stat'              => $request->stat,
                    'dasar'             => $request->dasar ,
                    'pengukuran'        => $request->pengukuran,
                    'dimensi'           => $request->dimensi,
                    'formula'           => $request->formula,
                    //'metode_pengumpulan'=> $request->metode_pengumpulan,
                    'periode_pdca'      => $request->periode_pdca,
                    'updated_by'        => Auth::user()->username,
                ]);
                $currentUnitIds = $request->nama_unit;
                $existingUnitIds = MutuIndikatorUnit::where('indikator_id', $request->id)
                                                    ->pluck('unit_id')
                                                    ->toArray();

                $unitsToDelete = array_diff($existingUnitIds, $currentUnitIds);
                $unitsToAdd = array_diff($currentUnitIds, $existingUnitIds);

                foreach ($unitsToDelete as $unit_id) {
                    $indikatorUnit = MutuIndikatorUnit::where('indikator_id', $request->id)
                                                    ->where('unit_id', $unit_id)
                                                    ->first();
                                                    
                    if ($indikatorUnit) {
                        $relatedRecords = MutuTrnIndikator::where('indikator_id', $indikatorUnit->id)->exists();

                        if ($relatedRecords) {
                            return response()->json(['error' => 'Tidak dapat dihapus karena sudah diisi nilai indikator'], 400);
                        } else {
                            $indikatorUnit->delete();
                        }
                    }
                }

                // Add new units that are not already associated with the indikator
                foreach ($unitsToAdd as $unit_id) {
                    $unit = MutuUnit::find($unit_id);
                    if ($unit) {
                        //dd(CodeGenerator::generateMutuUrut($unit->id));
                        MutuIndikatorUnit::create([
                            'urut'          => CodeGenerator::generateMutuUrut($unit->id),
                            'unit_id'       => $unit_id,
                            'indikator_id'  => $request->id,
                            'nama_pj'       => 'Ka. Unit ' . $unit->nama,
                            'created_by'    => Auth::user()->name,
                        ]);
                    }
                }
            } else {
                $this->response = MutuIndikator::create([
                    'unit'              =>json_encode($request->nama_unit),   
                    'jenis_id'          => $request->jenis_id,
                    'nama'              => $request->nama,
                    'tujuan'            => $request->tujuan,
                    'definisi'          => $request->definisi,
                    'inklusi'           => $request->inklusi,
                    'eksklusi'          => $request->eksklusi,
                    'frekuensi'         => $request->frekuensi,
                    'tipe_id'           => $request->tipe_id,
                    'periode_analisa'   => $request->periode_analisa,
                    'num'               => $request->numerator,
                    'denum'             => $request->denumerator,
                    'sumber_data'       => $request->sumber_data,
                    'ukuran'            => $request->ukuran,
                    'standar'           => $request->standar,
                    //'nama_pj'           => $request->nama_pj,
                    'stat'              => $request->stat,
                    'dasar'             => $request->dasar ,
                    'pengukuran'        => $request->pengukuran,
                    'formula'           => $request->formula,
                    'dimensi'           => $request->dimensi,
                   // 'metode_pengumpulan'=> $request->metode_pengumpulan,
                    'periode_pdca'      => $request->periode_pdca,
                    'created_by'        => Auth::user()->username,
                ]);
                $currentUnitIds = $request->nama_unit;
                $existingUnitIds = MutuIndikatorUnit::where('indikator_id', $this->response->id)
                                                    ->pluck('unit_id')
                                                    ->toArray();

                $unitsToDelete = array_diff($existingUnitIds, $currentUnitIds);
                $unitsToAdd = array_diff($currentUnitIds, $existingUnitIds);

                foreach ($unitsToDelete as $unit_id) {
                    $indikatorUnit = MutuIndikatorUnit::where('indikator_id', $this->response->id)
                                                    ->where('unit_id', $unit_id)
                                                    ->first();
                                                    
                    if ($indikatorUnit) {
                        $relatedRecords = MutuTrnIndikator::where('indikator_id', $indikatorUnit->id)->exists();

                        if ($relatedRecords) {
                            return response()->json(['error' => 'Tidak dapat dihapus karena sudah diisi nilai indikator'], 400);
                        } else {
                            $indikatorUnit->delete();
                        }
                    }
                }

                // Add new units that are not already associated with the indikator
                foreach ($unitsToAdd as $unit_id) {
                    $unit = MutuUnit::find($unit_id);
                    if ($unit) {
                        //dd(CodeGenerator::generateMutuUrut($unit->id));
                        MutuIndikatorUnit::create([
                            'urut'          => CodeGenerator::generateMutuUrut($unit->id),
                            'unit_id'       => $unit_id,
                            'indikator_id'  => $this->response->id,
                            'nama_pj'       => 'Ka. Unit ' . $unit->nama,
                            'created_by'    => Auth::user()->name,
                        ]);
                    }
                }
            }
                


            DB::commit();

            $this->message = "Data berhasil disimpan";
            $this->code = 200;
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], 200);
    }

    public function insertIndikator(Request $request)
    {
        //dd($request->denum);
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            
            $tgl_ = $request->tgl_tran;
            // $parts = explode('-', $tgl_);
            // $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            // $tgl = date_create_from_format('Y-m-d', $formattedTgl);

            $frekuensi = $request->frekuensi;

            if ($frekuensi == 'Harian' || $frekuensi == 'Mingguan') {
                $parts = explode('-', $tgl_);  
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
            } else {
                $parts = explode('-', $tgl_);
                $bulan = $parts[0];
                $tahun = $parts[1];
                $tgl_akhir = date("t", strtotime("$tahun-$bulan-01"));
                $tgl_tran_simpan = "$tahun-$bulan-$tgl_akhir";
                $tgl = date_create_from_format('Y-m-d', $tgl_tran_simpan);
            }

    
            // Validate the request data
            $validator = Validator::make($request->all(), [
                'unit_id' => 'required',
                'id_ind' => [
                    'required',
                    function ($attribute, $value, $fail) use ($request, $tgl, $frekuensi) {
                        $query = DB::table('mutuTrnIndikator')
                            ->where('indikator_unit_id', $request->id_ind);
    
                        if ($frekuensi == 'Harian') {
                            $query->where('tgl_tran', $tgl);
                        } elseif ($frekuensi == 'Mingguan') {
                            // Get the week number from the date
                            $weekOfYear = $tgl->format('W');
                            $query->whereRaw('WEEK(tgl_tran, 1) = ?', [$weekOfYear]);
                        } elseif ($frekuensi == 'Bulanan') {
                            // Get the month from the date
                            $month = $tgl->format('m');
                            $query->whereMonth('tgl_tran', $month);
                        }
    
                        if ($request->idedit) {
                            $query->where('id', '!=', $request->idedit);
                        }
    
                        $exists = $query->exists();
    
                        if ($exists) {
                            if ($frekuensi == 'Harian') {
                                $fail('Untuk tanggal tersebut sudah di input.');
                            } elseif ($frekuensi == 'Mingguan') {
                                $fail('Data untuk minggu ini sudah diinput.');
                            } elseif ($frekuensi == 'Bulanan') {
                                $fail('Data untuk bulan ini sudah diinput.');
                            }
                        }
                    },
                ],
                'tgl_tran' => 'required'
            ]);
    
            $cek = MutuIndikator::where('id', $request->id)->first();
            if ($cek->formula == 1) {
                $validator->after(function ($validator) use ($request) {
                    if (!$request->filled('denum')) {
                        $validator->errors()->add('denum', 'The denum field is required.');
                    }
                });
            }
    
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => 201,
                    ],
                    'response' => $errors,
                ], 200);
            }
            //dd($cek->formula);
           
            $ukuran = trim($cek->ukuran); 
           if($cek->formula==1){
                if($request->denum==0){
                    $hitung=0;
                    $denum=$request->denum;
                }
                else{
                    $hitung=($request->num/$request->denum)*100;
                    $denum=$request->denum;
                }
            
           }
           else{
            $hitung=$request->num;
            $denum=0;
           }
            $status = 0;
            // Logika untuk menentukan status berdasarkan simbol perbandingan
            if ($ukuran == '>') {
                $status = $hitung > $cek->standar ? 1 : 0;
            } elseif ($ukuran == '<') {
                $status = $hitung < $cek->standar ? 1 : 0;
            } elseif ($ukuran == '=') {
                $status = $hitung == $cek->standar ? 1 : 0;
            } elseif ($ukuran == '>=') {
                $status = $hitung >= $cek->standar ? 1 : 0;
            } elseif ($ukuran == '<=') {
                $status = $hitung <= $cek->standar ? 1 : 0;
            }

            DB::beginTransaction();
            $standarValue = preg_replace('/[^0-9.]/', '', $request->standar);
            $standarValue = rtrim(rtrim($standarValue, '0'), '.');
        
            if ($request->idedit) {
                $this->response = MutuTrnIndikator::where('id', $request->idedit)->update([
                    'tgl_tran'          =>$tgl, 
                    'keterangan'        =>$request->keterangan, 
                    'num'               =>$request->num, 
                    'denum'             =>$denum,
                    'hasil'             =>$hitung,
                    'status'            => $status,
                    'user_id'           =>Auth::user()->id,
                    'updated_by'        => Auth::user()->name,
                ]);
            } else {
                MutuTrnIndikator::create([
                    'indikator_unit_id' =>$request->id_ind,
                    'indikator_id'      =>$request->id, 
                    'tgl_tran'          =>$tgl, 
                    'keterangan'        =>$request->keterangan, 
                    'num'               =>$request->num, 
                    'denum'             =>$denum,
                    'hasil'             =>$hitung,
                    'status'            => $status, 
                    'user_id'           =>Auth::user()->id, 
                    'standar'           =>$standarValue, 
                    'created_by'        => Auth::user()->name,
                ]);
            }

            DB::commit();

            $this->message = "Data berhasil disimpan";
            $this->code = 200;
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], 200);
    }


    public function KirimIndikator(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
    
            $tgl_ = $request->bulan_tahun_kirim; 
            $parts = explode('-', $tgl_);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);
  
        
            $validator = Validator::make($request->all(), [
                'unit_id2'           => 'required',
                'kepala'            => 'required',
                'plann'             => 'required',
                'check'             => 'required',
                'do'                => 'required',
                'action'            => 'required',
                'langkah'           => 'required',
                'masalah'           => 'required',
                'upaya'             => 'required',
                'penanggungjawab'   => 'required',
            ]);
    
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => 201,
                    ],
                    'response' => $errors,
                ], 200);
            }
            
            $caridata = MutuIndikator::where('id', $request->id2)->first();

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => 201,
                    ],
                    'response' => $errors,
                ], 200);
            }
            $caridata = MutuIndikator::where('id', $request->id2)->first();

            if ($caridata->frekuensi == 'Harian') {
                $daysInMonth = Carbon::create($parts[2], $parts[1])->daysInMonth;
                $allDaysChecked = true; 
    
                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $cariharian = MutuTrnIndikator::where('indikator_id', $request->id2)
                        ->where('indikator_unit_id', $request->id_ind2)
                        ->whereDay('tgl_tran', $day)
                        ->whereMonth('tgl_tran', $parts[1])
                        ->whereYear('tgl_tran', $parts[2])
                        ->first();
    
                    if (!$cariharian) {
                        $allDaysChecked = false;
                        break; 
                    }
                }
    
                if (!$allDaysChecked) {
                    return response()->json([
                        'metadata' => [
                            'message' => "Data belum lengkap untuk bulan $parts[1]-$parts[2], mohon cek kembali",
                            'code' => 400,
                        ],
                        'response' => null,
                    ], 200);
                }
            }
            // Check for monthly frequency
            elseif ($caridata->frekuensi == 'Bulanan') {
                $caribulanan = MutuTrnIndikator::where('indikator_id', $request->id2)
                    ->where('indikator_unit_id', $request->id_ind2)
                    ->whereMonth('tgl_tran', $parts[1])
                    ->whereYear('tgl_tran', $parts[2])
                    ->first();
    
                if (!$caribulanan) {
                    return response()->json([
                        'metadata' => [
                            'message' => "Data bulanan belum diinput untuk $parts[1]-$parts[2], mohon untuk diinput.",
                            'code' => 400,
                        ],
                        'response' => null,
                    ], 200);
                }
            }    
            
            

        $carilaporan = MutuKirimIndikator::where('indikator_id', $request->id2)
            ->where('indikator_unit_id', $request->id_ind2)
            ->where('bulan', $parts[1])
            ->where('tahun', $parts[2])
            ->first();
            //dd($carilaporan);
        if ($carilaporan) {
            // If data exists, return a warning message
            return response()->json([
                'metadata' => [
                    'message' => 'Untuk bulan tersebut sudah diisi, dan dikirim.',
                    'code' => 201,
                ],
            ], 200);
        }

            
            $cek=MutuTrnIndikator::where('id', $request->id2)->first();
            
            $currentDate = Carbon::now();
            $currentYear = $currentDate->year;
            $currentMonth = $currentDate->month;
            $currentDay = $currentDate->day;

            // Determine if submission is late
            $inputMonth = (int)$parts[1];
            $inputYear = (int)$parts[2]; 
            $ltelat = 0;
            


            if ($currentYear == $inputYear && $currentMonth == $inputMonth + 1 && $currentDay > 4) {
                $ltelat = 1;
            }
           
            elseif ($currentYear == $inputYear && $currentMonth > $inputMonth + 1) {
                $ltelat = 1;
            }
            // If the current year is greater than the input year
            elseif ($currentYear > $inputYear) {
                $ltelat = 1;
            }
            //dd($ltelat);
            $cek = MutuTrnIndikator::where('indikator_unit_id', $request->id_ind2)
            ->where('indikator_id', $request->id2)
            ->whereYear('tgl_tran', $inputYear)
            ->whereMonth('tgl_tran', $inputMonth)
            ->selectRaw('SUM(num) as total_num, SUM(denum) as total_denum')
            ->first();
           if($request->formula2==1){
            $capaian    = ($cek->total_denum > 0) ? ($cek->total_num / $cek->total_denum) * 100 : 0;
            $num        =$cek->total_num;
            $denum      =$cek->total_denum;
           }
            else{
                $capaian = ($cek->total_denum);
                $num        =$cek->total_num;
                $denum      =0;
            }
          
            DB::beginTransaction();
            // $CariData = MutuKirimIndikator::where('indikator_id', $request->id2)
            // ->where('indikator_unit_id', $request->id_ind2)
            // ->where('bulan', $parts[1])
            // ->where('tahun', $parts[2])
            // ->where ('validasi_by',0)
            // ->first();
            // if ($CariData) {
                // MutuKirimIndikator::where('indikator_id', $request->id2)
                //                     ->where('indikator_unit_id', $request->id_ind2)
                //                     ->where('bulan', $parts[1])
                //                     ->where('tahun', $parts[2])
                //                     ->where ('validasi_by',0)
                //                     ->update([
                //                             'tanggal'           =>$tgl, 
                //                             'unit_id'           =>$request->unit_id2,
                //                             'plann'             =>$request->plann, 
                //                             'cek'               =>$request->check, 
                //                             'action'            =>$request->action, 
                //                             'do'                =>$request->do, 
                //                             'masalah'           =>$request->masalah,
                //                             'langkah'           =>$request->langkah, 
                //                             'upaya'             =>$request->upaya, 
                //                             'penanggungjawab'   =>$request->penanggungjawab, 
                //                             'kepala'            =>$request->kepala, 
                //                             'bulan'             =>$parts[1], 
                //                             'tahun'             =>$inputYear,
                //                             'indikator_unit_id' =>$request->id_ind2, 
                //                             'indikator_id'      =>$request->id2, 
                //                             'jenis_id'          =>$request->jenis_id2,
                //                             'total_num'         =>$num,
                //                             'total_denum'       =>$denum,
                //                             'capaian'           =>$capaian,
                //                             'telat'             =>$ltelat,
                //                             'created_by'        => Auth::user()->name,
                // ]);

            // } else{
                MutuKirimIndikator::create([
                    
                    'tanggal'           =>$tgl, 
                    'unit_id'           =>$request->unit_id2,
                    'plann'             =>$request->plann, 
                    'cek'               =>$request->check, 
                    'action'            =>$request->action, 
                    'do'                =>$request->do, 
                    'masalah'           =>$request->masalah,
                    'langkah'           =>$request->langkah, 
                    'upaya'             =>$request->upaya, 
                    'penanggungjawab'   =>$request->penanggungjawab, 
                    'kepala'            =>$request->kepala, 
                    'bulan'             =>$parts[1], 
                    'tahun'             =>$inputYear,
                    'indikator_unit_id' =>$request->id_ind2, 
                    'indikator_id'      =>$request->id2, 
                    'jenis_id'          =>$request->jenis_id2,
                    'total_num'         =>$num,
                    'total_denum'       =>$denum,
                    'capaian'           =>$capaian,
                    'telat'             =>$ltelat,
                    'created_by'        => Auth::user()->name,
                ]);
            // }
                
                $this->response = MutuTrnIndikator::where('indikator_unit_id', $request->id_ind2)
                                                    ->whereMonth('tgl_tran', $parts[1])
                                                    ->whereYear('tgl_tran', $parts[2])
                                                    ->update([
                                                            'kirim'              =>1
                ]);

            DB::commit();

            $this->message = "Data berhasil disimpan";
            $this->code = 200;
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], 200);
    }

    public function editKirimKaru(Request $request)
    {
       //dd($request->all()); 
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
    
        
            $validator = Validator::make($request->all(), [
                'plan'              => 'required',
                'cek'               => 'required',
                'do'                => 'required',
                'action'            => 'required',
                'langkah'           => 'required',
                'masalah'           => 'required',
                'upaya'             => 'required',
            ]);
    
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => 201,
                    ],
                    'response' => $errors,
                ], 200);
            }
            
          
            DB::beginTransaction();
            if (MutuKirimIndikator::where('id', $request->id)->exists()) {
                MutuKirimIndikator::where('id', $request->id)
                    ->update([
                        'plann'      => $request->plan, 
                        'cek'        => $request->cek, 
                        'action'     => $request->action, 
                        'do'         => $request->do, 
                        'masalah'    => $request->masalah,
                        'langkah'    => $request->langkah, 
                        'upaya'      => $request->upaya, 
                        'updated_by' => Auth::user()->name,
                    ]);
    
                // If the update was successful
                DB::commit();
                $this->message = "Data berhasil disimpan";
                $this->code = 200;
            } else {
                DB::rollBack();
                $this->message = "Data tidak ditemukan.";
                $this->code = 404;
            }

            DB::commit();

            $this->message = "Data berhasil disimpan";
            $this->code = 200;
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], 200);
    }

    public function batalKirimPdca(Request $request)
    {
      // dd($request->all()); 
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
    
        
            $validator = Validator::make($request->all(), [
                'id'              => 'required',
                'id2'               => 'required',
            ]);
    
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => 201,
                    ],
                    'response' => $errors,
                ], 200);
            }
            
          
            DB::beginTransaction();
            if (MutuKirimIndikator::where('id', $request->id)->exists()) {
                MutuKirimIndikator::where('id', $request->id)
                    ->update([
                        'validasi_pj'               => 0,
                        'updated_by' => Auth::user()->name,
                    ]);
    
                // If the update was successful
                DB::commit();
                $this->message = "Data berhasil disimpan";
                $this->code = 200;
            } else {
                DB::rollBack();
                $this->message = "Data tidak ditemukan.";
                $this->code = 404;
            }

            DB::commit();

            $this->message = "Data berhasil disimpan";
            $this->code = 200;
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], 200);
    }

    public function insertIndikatorvalidasi(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            
          
            $validator = Validator::make($request->all(), [
                'id'            => 'required',
            ]);
            
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => 201,
                    ],
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();

                $this->response = MutuKirimIndikator::where('id', $request->id)->update([
                    'validasi_pj'               => 1,
                    'validasi_by'               => Auth::user()->name,
                    'validasi_tgl'              => date('Y-m-d'),
                    'updated_by'                => Auth::user()->name,
                ]);
                
            DB::commit();

            $this->message = "Data berhasil disimpan";
            $this->code = 200;
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], 200);
    }
    

    public function insertDokumenPendukung(Request $request)
    {
        try {
            

            // Validator for multiple files
            $validator = Validator::make($request->all(), [
                'dok_pendukung_by' => 'required|string',
                'bulan_tahun'      => 'required',
                'document.*'       => 'file|mimes:pdf', 
                'id'               => 'required',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                $this->code = 201;
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($errors),
                        'code' => $this->code,
                    ],
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();
            $bulanTahun = $request->bulan_tahun;
            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
            $monthTwoDigits = $date->format('m');
            
            //dd($request->id,$request->bulan_tahun,$date->month);
            // Check if data exists in MutuKirimIndikator for the specified month and year
            $laporan = MutuKirimIndikator::where('indikator_unit_id', $request->id)
                ->whereMonth('tanggal', $date->month)
                ->whereYear('tanggal', $date->year)
                ->first();

            // If no data found, return an alert
            if (!$laporan) {
                DB::rollBack();
                return response()->json([
                    'metadata' => [
                        'message' => 'Laporan untuk bulan tersebut belum dikirim, tidak bisa upload dokumen pendukung.',
                        'code' => 201,
                    ],
                    'response' => [],
                ], 200);
            }
            // if (!empty($laporan->dok_pendukung)) {
            //     DB::rollBack();
            //     return response()->json([
            //         'metadata' => [
            //             'message' => 'Dokumen pendukung untuk bulan tersebut sudah pernah di upload.',
            //             'code' => 201,
            //         ],
            //         'response' => [],
            //     ], 200);
            // }

            $existingDocuments = json_decode($laporan->dok_pendukung, true) ?? [];

            $newDocuments = [];
            if ($request->hasFile('document')) {
                $counter = count($existingDocuments) + 1; // Lanjutkan penomoran dari jumlah dokumen lama

                foreach ($request->file('document') as $file) {
                    $fileName = $laporan->id . '-' . $counter . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('storage/mutuPendukung'), $fileName);
                    $newDocuments[] = $fileName;
                    $counter++;
                }
            }
            $allDocuments = array_merge($existingDocuments, $newDocuments);
            $filePath = json_encode($allDocuments); 

        //     $documents = [];
        // if ($request->hasFile('document')) {
        //     $counter = 1; 
        //     foreach ($request->file('document') as $file) {
        //         $fileName = $laporan->id . '-' . $counter . '.' . $file->getClientOriginalExtension();
        //         $file->move(public_path('storage/mutuPendukung'), $fileName);
        //         $documents[] = $fileName;
        //         $counter++; 
        //     }
        // }


            // Convert the array of file names to JSON
            //$filePath = json_encode($documents);

            // Update the MutuKirimIndikator with the document paths
            $this->response = $laporan->update([
                'dok_pendukung'    => $filePath,
                'dok_pendukung_by' => $request->dok_pendukung_by,
                'dok_pendukung_at' => now(),
                'updated_by'       => auth()->user()->name,
            ]);

            $this->message = "Dokumen pendukung berhasil diupload.";
            DB::commit();

        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], 200);
    }

    public function insertDataValidasi(Request $request)
    {
        try {
            //dd($request->id);
            if (!$request->ajax()) {
                return redirect('');
            }

            
          
            $validator = Validator::make($request->all(), [
                'jus_val'           => 'required',
                'met_val'           => 'required',
                'has_val'           => 'required',
                'has_ana'           => 'required',
                'kesimpulan'        => 'required',
                'ren_tin'           => 'required',
                'sum_da'            => 'required',
                'jum_denum'         => 'required'
            ]);
            
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => 201,
                    ],
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();

                $this->response = MutuKirimIndikator::where('id', $request->id)->update([
                    'jus_val'           => $request->jus_val,
                    'met_val'           => $request->met_val,
                    'has_val'           => $request->has_val,
                    'has_ana'           => $request->has_ana,
                    'kesimpulan'        => $request->kesimpulan,
                    'ren_tin'           => $request->ren_tin,
                    'sum_da'            => $request->sum_da,
                    'jum_denum'         => $request->jum_denum,
                    'val_by'            => Auth::user()->name,
                    'val_at'            => date('Y-m-d'),
                    'updated_by'        => Auth::user()->name,
                    'val_status'        => 1
                ]);
                
            DB::commit();

            $this->message = "Data berhasil disimpan";
            $this->code = 200;
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], 200);
    }

    public function insertValidasi(Request $request)
    {
        try {
            //dd($request->id);
            if (!$request->ajax()) {
                return redirect('');
            }
  
            $validator = Validator::make($request->all(), [
                'jus_val'           => 'required',
                'met_val'           => 'required',
                'has_val'           => 'required',
                'has_ana'           => 'required',
                'kesimpulan'        => 'required',
                'ren_tin'           => 'required',
                'sum_da'            => 'required',
                'jum_denum'         => 'required'
            ]);
            
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => 201,
                    ],
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();

            $this->response = MutuKirimIndikator::where('id', $request->id)->update([
                'val_status'                => 2,
                'val_pj_by'                 => Auth::user()->name,
                'val_pj_at'                 => date('Y-m-d'),
                'updated_by'                => Auth::user()->name,
            ]);
                
            DB::commit();

            $this->message = "Data berhasil disimpan";
            $this->code = 200;
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], 200);
    }

    
    public function batalKirimKaru(Request $request)
    {
        //dd($request->all());
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            

            $validator = Validator::make($request->all(), [
                'id'            => 'required',
            ]);
            
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => 201,
                    ],
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();

                $this->response = MutuKirimIndikator::where('id', $request->id)->delete();

                $this->response = MutuTrnIndikator::where('indikator_unit_id', $request->id_ind)
                ->whereMonth('tgl_tran', $request->bulan)
                ->whereYear('tgl_tran', $request->tahun)
                ->update([
                        'kirim'              =>0
                        ]);
                
            DB::commit();

            $this->message = "Data berhasil disimpan";
            $this->code = 200;
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], 200);
    }
    

    public function deleteData(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        try {
            $idIndikator = $request->idIndikator;
            $idunit = $request->idunit;
            $unit_id = $request->unit_id;
            $existingRecords = MutuTrnIndikator::where('indikator_unit_id', $idunit)->count();

            if ($existingRecords > 0) {
                return response()->json([
                    'metadata' => [
                        'message' => 'Data sudah diisi. Hubungi tim IT jika ingin menghapus.',
                        'code' => 403,
                    ]
                ]);
            }
            $indikator = MutuIndikatorUnit::find($idunit);
            if ($indikator) {
                $indikator->delete();
                $mutuIndikator = MutuIndikator::find($idIndikator);
                if ($mutuIndikator) {
                    $units = json_decode($mutuIndikator->unit, true);
                    if (($key = array_search($unit_id, $units)) !== false) {
                        unset($units[$key]);
                    }
                    $mutuIndikator->unit = json_encode(array_values($units));
                    $mutuIndikator->save();

                    return response()->json([
                        'metadata' => [
                            'message' => 'Data berhasil dihapus.',
                            'code' => 200,
                        ]
                    ]);
                } else {
                    return response()->json([
                        'metadata' => [
                            'message' => 'Indikator tidak ditemukan.',
                            'code' => 404,
                        ]
                    ]);
                }
            } else {
                return response()->json([
                    'metadata' => [
                        'message' => 'Data tidak ditemukan.',
                        'code' => 404,
                    ]
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'metadata' => [
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                    'code' => 500,
                ]
            ]);
        }
    }


    public function deleteDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        try {
            $id = $request->id;
            $indikator = MutuTrnIndikator::find($id);
            if ($indikator) {
                $indikator->delete();
                return response()->json([
                    'metadata' => [
                        'message' => 'Data berhasil dihapus.',
                        'code' => 200,
                    ]
                ]);
            } else {
                return response()->json([
                    'metadata' => [
                        'message' => 'Data tidak ditemukan.',
                        'code' => 404,
                    ]
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'metadata' => [
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                    'code' => 500,
                ]
            ]);
        }
    } 

    
    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        if($user->unit == 1 || $user->unit == 82){
            if($request->unit_id==''){
                $data = '';
    
            }
            else{
                $data = MutuIndikatorUnit::selectRaw('*') 
                ->with(['indikator','unit','indikator.jenis','laporan']) 
                ->where('unit_id', $request->unit_id)
                ;
            }
        }
        else {
            $data = MutuIndikatorUnit::selectRaw('*') 
                ->with(['indikator','unit','indikator.jenis','laporan'])
                ->where('unit_id', $user->unit_mutu);
        }
        
       
                    
                return DataTables::of($data) 

            ->addColumn('btn', function ($data) use ($request) {
                $laporan = MutuKirimIndikator::where('indikator_unit_id', $data->id)
                    ->where('validasi_pj', 0)
                    ->orderBy('tahun', 'desc')
                    ->orderBy('bulan', 'desc')
                    ->orderBy('tanggal', 'desc')
                    ->first();
                $laporanValidasi = MutuKirimIndikator::where('indikator_unit_id', $data->id)
                    ->where('val_status', 1)
                    ->orderBy('tahun', 'desc')
                    ->orderBy('bulan', 'desc')
                    ->orderBy('tanggal', 'desc')
                    ->first();
            
                $btn = '<center><div class="btn-group btn-group-sm" role="group" aria-label="Button Group">';
          
                if ($laporan) {
                    $bulanNames = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
            
                    $bulan = $laporan->bulan;
                    $namaBulan = $bulanNames[$bulan] ?? $bulan;
                    if($laporan->kepala==Auth::user()->id||Auth::user()->unit == 1 || Auth::user()->unit == 82){
                        $btn .= '<button class="btn btn-warning btn-sm" data-bs-toggle="modal" ' .
                        'data-title="Verifikasi Data: ' . $namaBulan . '" ' .
                        'data-post-id="' . $laporan->id . '" ' .
                        'data-action-url="indikator/formIndikatorvalidasi" ' .
                        'data-bs-target="#form-modal">' .
                        'Verifikasi Data</button>';
                    }      
                }

                if ($laporanValidasi) {
                    $bulanNames = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
            
                    $bulan = $laporanValidasi->bulan;
                    $namaBulan = $bulanNames[$bulan] ?? $bulan;
                    if($laporanValidasi->kepala==Auth::user()->id||Auth::user()->unit == 1 || Auth::user()->unit == 82){
                        $btn .= '<button class="btn btn-secondary btn-sm" data-bs-toggle="modal" ' .
                        'data-title="Verifikasi Data: ' . $namaBulan . '" ' .
                        'data-post-id="' . $laporanValidasi->id . '" ' .
                        'data-action-url="indikator/formValidasiMutu" ' .
                        'data-bs-target="#form-modal">' .
                        'Verifikasi Validasi</button>';
                    }
                    
                    
                   
                }
               
                $btn .= '<button class="btn btn-success btn-sm" data-bs-toggle="modal" ' .
                'data-title="Dokumen Pendukung Data: ' . $data->indikator->nama . '" ' .
                'data-post-id="' . $data->id . '" ' .
                'data-action-url="indikator/formDokumenPendukung" ' .
                'data-bs-target="#form-modal">'.
                '<i class="icofont icofont-cloud-upload"></i>'.
                'Upload Dokumen Pendukung</button>';
            

                 if (Auth::user()->unit == 1 || Auth::user()->unit == 82) {
                    $btn .= '<button class="btn btn-warning btn-sm" data-bs-toggle="modal" ' .
                        'data-title="Batak Kirim Data: ' . $data->indikator->nama . '" ' .
                        'data-post-id="' . $data->id . '" ' .
                        'data-action-url="indikator/formBatalKirim" ' .
                        'data-bs-target="#form-modal">' .
                        '<i class="icofont icofont-error"></i>'.
                        'Batal Kirim</button>';

                    $btn .= '<button class="btn btn-info btn-sm" data-bs-toggle="modal" ' .
                            'data-title="Edit Data: ' . $data->indikator->nama . '" ' .
                            'data-post-id="' . $data->indikator->id . '" ' .
                            'data-action-url="indikator/formEdit" ' .
                            'data-bs-target="#form-modal">Edit</button>';
                    
                    $btn .= '<a onclick="deleteData(\'' . $data->id . '\', \'' . $data->indikator->id . '\', \'' . $data->unit_id . '\');" ' .
                            'class="btn btn-danger btn-sm" style="color:white;">' .
                            '<i class="icofont icofont-trash"></i> Hapus</a>';
                }
               
            
                $btn .= '</div></center>';
            
                return $btn;
            })
            

            ->addColumn('namalink', function ($data) {
                $link = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a href="#"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Tambah Data:  '.$data->indikator->nama.'"' .
                        ' data-post-id="' . $data->id . '"' .
                        ' data-action-url="indikator/formIndikator"' .
                        ' data-bs-target="#form-modal">' .
                        $data->indikator->nama .
                        '</a>' .
                        '</div>' .
                        '</center>';
                    return $link;
            })

           
            // ->addColumn('ket', function ($data) {
            //     $ket = 'Belum ada Laporan'; 
                
            //     // Fetch the latest laporan
            //     $laporan = MutuKirimIndikator::where('indikator_unit_id', $data->id)
            //         ->where('validasi_pj',1)
            //         ->orderBy('tahun', 'desc')
            //         ->orderBy('bulan', 'desc')
            //         ->orderBy('tanggal', 'desc')
            //         ->first();
            //     $laporanLanjut = MutuKirimIndikator::where('indikator_unit_id', $data->id)
            //         ->where('validasi_pj',0)
            //         ->orderBy('tahun', 'desc')
            //         ->orderBy('bulan', 'desc') 
            //         ->orderBy('tanggal', 'desc') 
            //         ->first();
            
             

            //     if ($laporan) {
            //         $bulanNames = [
            //             '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            //             '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            //             '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
            //         ];
                
            //         $namaBulan = $bulanNames[$laporan->bulan] ?? $laporan->bulan;
                

            //         $ket = '<center>' .
            //             '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
            //             '<button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-bs-toggle="dropdown" aria-expanded="false">' .
            //             '<i class="icofont icofont-read-book"></i>' .
            //             ' Laporan' .
            //             '</button>' .
            //             '<ul class="dropdown-menu">' .
            //             '<li>' .
            //                 '<a class="dropdown-item"' .
            //                 ' data-bs-toggle="modal"' .
            //                 ' data-title="Laporan : ' . $namaBulan . '"' .
            //                 ' data-post-id="' . $laporan->id . '"' .
            //                 ' data-action-url="indikator/formLaporan"' .
            //                 ' data-bs-target="#form-modal">' .
            //                 'Laporan (' . $namaBulan . ')' .
            //                 '</a>' .
            //             '</li>' ;
            //             if($laporanLanjut){
            //                 $namaBulan2 = $bulanNames[$laporanLanjut->bulan] ?? $laporanLanjut->bulan;
                            
            //                 $ket .='<li>' .
            //                 '<a class="dropdown-item"' .
            //                 ' data-bs-toggle="modal"' .
            //                 ' data-title="Validasi Mutu : ' . $namaBulan2 . '"' .
            //                 ' data-post-id="' . $laporanLanjut->id . '"' .
            //                 ' data-action-url="indikator/formValidasiMutu"' .
            //                 ' data-bs-target="#form-modal">' .
            //                 'Validasi Mutu (' . $namaBulan2 . ')' .
            //                 '</a>' .
            //             '</li>';

            //             }
            //             $ket .='<li>' .
            //                 '<a class="dropdown-item"' .
            //                 ' data-bs-toggle="modal"' .
            //                 ' data-title="Validasi Mutu : ' . $namaBulan2 . '"' .
            //                 ' data-post-id="' . $laporan->id . '"' .
            //                 ' data-action-url="indikator/formValidasiMutu"' .
            //                 ' data-bs-target="#form-modal">' .
            //                 'Validasi Mutu (' . $namaBulan2 . ')' .
            //                 '</a>' .
            //             '</li>';
            //         if ($laporan->dok_pendukung !== null) {
            //             $documents = json_decode($laporan->dok_pendukung, true);
            //             $ket .= '<li>';
            //             foreach ($documents as $document) {
            //                 $fileUrl = asset('storage/mutuPendukung/' . $document); 
            //                 $ket .= '<a class="dropdown-item" href="' . $fileUrl . '" target="_blank">' . 
            //                             'Download Dokumen (' . $document . ')' . 
            //                         '</a><br>'; 
            //             }
            //             $ket .= '</li>';
            //         }
                    
            //         $ket .= '</ul>' .
            //             '</div>' .
            //             '</center>';
            //     }
                
            
            //     return $ket;
            // })
            ->addColumn('ket', function ($data) {
                $ket = 'Belum ada Laporan'; 
                
                $laporan = MutuKirimIndikator::where('indikator_unit_id', $data->id)
                    ->where('validasi_pj', 1)
                    ->orderBy('tahun', 'desc')
                    ->orderBy('bulan', 'desc')
                    ->orderBy('tanggal', 'desc')
                    ->first();
            
                $laporanLanjut = MutuKirimIndikator::where('indikator_unit_id', $data->id)
                    ->where('validasi_pj', 0)
                    ->orderBy('tahun', 'desc')
                    ->orderBy('bulan', 'desc')
                    ->orderBy('tanggal', 'desc')
                    ->first();
            
                if ($laporan) {
                    $bulanNames = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
            
                    $namaBulan = $bulanNames[$laporan->bulan] ?? $laporan->bulan;
                    $ket = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group">' .
                        '<button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-bs-toggle="dropdown" aria-expanded="false">' .
                        '<i class="icofont icofont-read-book"></i> Laporan' .
                        '</button>' .
                        '<ul class="dropdown-menu">' .
                        '<li>' .
                            '<a class="dropdown-item" data-bs-toggle="modal" data-title="Laporan : ' . $namaBulan . '" data-post-id="' . $laporan->id . '" data-action-url="indikator/formLaporan" data-bs-target="#form-modal">' .
                            'Laporan (' . $namaBulan . ')' .
                            '</a>' .
                        '</li>'. 
                        '<li>' .
                            '<a class="dropdown-item"' .
                            ' data-bs-toggle="modal"' .
                            ' data-title="Validasi Mutu : ' . $namaBulan . '"' .
                            ' data-post-id="' . $laporan->id . '"' .
                            ' data-action-url="indikator/formValidasiMutu"' .
                            ' data-bs-target="#form-modal">' .
                            'Validasi Mutu (' . $namaBulan . ')' .
                            '</a>' .
                        '</li>';
            
                    if ($laporanLanjut) {
                        $namaBulan2 = $bulanNames[$laporanLanjut->bulan] ?? $laporanLanjut->bulan;
                        $ket .= '<li>' .
                            '<a class="dropdown-item" data-bs-toggle="modal" data-title="Validasi Mutu : ' . $namaBulan2 . '" data-post-id="' . $laporanLanjut->id . '" data-action-url="indikator/formValidasiMutu" data-bs-target="#form-modal">' .
                            'Validasi Mutu (' . $namaBulan2 . ')' .
                            '</a>' .
                        '</li>';
                    }
            
                    if ($laporan->dok_pendukung) {
                        $documents = json_decode($laporan->dok_pendukung, true);
                        if (is_array($documents)) {
                            foreach ($documents as $document) {
                                $fileUrl = asset('storage/mutuPendukung/' . $document);
                                $ket .= '<li><a class="dropdown-item" href="' . $fileUrl . '" target="_blank">Download Dokumen (' . $document . ')</a></li>';
                            }
                        }
                    }
            
                    $ket .= '</ul></div></center>';
                }
            
                return $ket;
            })
            
            

            ->rawColumns(['btn','namalink','ket'])

            ->make(true);
    }  



    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $date = Carbon::createFromFormat('m-Y', $request->tgl);
        $month = $date->month;
        $year = $date->year;

       

       $table = MutuTrnIndikator::where('MutuTrnIndikator.indikator_unit_id', $request->id)
            ->whereMonth('MutuTrnIndikator.tgl_tran', $month)
            ->whereYear('MutuTrnIndikator.tgl_tran', $year)
            ->with(['indikator', 'user','indikatorUnit'])
            ->get();

    


        return DataTables::of($table)
            ->addColumn('hasil', function ($data) {
                if($data->indikator->formula==1){
                    $hasil = $data->denum ? ($data->num / $data->denum * 100) : 0;
                }
                else{
                    $hasil =$data->num;
                }
                
                return number_format($hasil) . '%';
            })

           ->addColumn('btn', function ($data) {
                    $currentDate = Carbon::now();
                    $currentMonth = $currentDate->month;
                    $currentYear = $currentDate->year;
                    $dataDate = Carbon::parse($data->tgl_tran);
                    $dataMonth = $dataDate->month;
                    $dataYear = $dataDate->year;
               
                    if (Auth::user()->unit == 1||Auth::user()->unit == 82) {
                        if($data->kirim==0){
                            $btn = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<button class="btn btn-info btn-sm btn-edit-detail">' .
                            'Edit' .
                            '</button>';
                        }
                        else{
                            $btn ='';
                        }
                        
                        if ($dataMonth == $currentMonth && $dataYear == $currentYear) {
                            $btn .= '<button class="btn btn-danger btn-sm btn-delete-detail">' .
                                    'Hapus' .
                                    '</button>';
                        }
                        $btn .= '</div>' .
                                '</center>';
                    } else {
                        if($data->kirim==0){
                        $btn = '<center>' .
                               '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                               '<button class="btn btn-info btn-sm btn-edit-detail">' .
                               'Edit' .
                               '</button>' .
                               '</div>' .
                               '</center>';
                        }
                        else{
                            $btn ='';
                        }
                    }
                    
                return $btn;
            })
            ->rawColumns(['btn','hasil'])
            ->make(true);
    }

    public function tableBatalKirim(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = MutuKirimIndikator::with(['jenis','mutuunit', 'unit','tipe', 'indikator','user'])
        ->where('indikator_unit_id', $request->id)
        ->where('validasi_pj',1)
        ->select([
            '*',
        ]);
        return DataTables::of($table)
            ->addColumn('btn', function ($table) {
                $btn = '<center>' .
                '<a onclick="batalKirimPdca(\'' . $table->id . '\',\''.$table->indikator_unit_id.'\')" class="btn btn-sm btn-success" title="Klik Untuk Batal Kirim" <center><i class="icofont icofont-broken"></i> BATAL KIRIM</center></a>'.
                    // '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    // '</i><button class="btn btn-danger btn-sm btn-delete-detail">' .
                    // '<i class="icofont icofont-broken">BATAL KIRIM' .
                    // '</button>' .
                    // '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }


    public function barIndikator(Request $request)
    {
        try {
            $indikator_id = $request->input('id');
            $id_ind = $request->input('id_ind');
            $bulanTahun = $request->input('bulan_tahun');
            
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }

            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
            $cek  = MutuIndikator::selectRaw('*')
            ->where('id', $indikator_id)->first();
            if($cek->formula==2){
                $data = DB::select("
                SELECT
                    DAY(mutuTrnIndikator.tgl_tran) AS hari,
                    MONTH(mutuTrnIndikator.tgl_tran) AS bulan,
                    YEAR(mutuTrnIndikator.tgl_tran) AS tahun,
                    mutuTrnIndikator.indikator_id,
                    mutuTrnIndikator.num  as nilai
                FROM
                    mutuTrnIndikator
                WHERE
                    mutuTrnIndikator.indikator_id = ?
                    AND mutuTrnIndikator. indikator_unit_id = ?
                    AND MONTH(mutuTrnIndikator.tgl_tran) = ?
                    AND YEAR(mutuTrnIndikator.tgl_tran) = ?
                ",
                [$indikator_id,$id_ind, $date->month, $date->year]);

            }
            else{
                $data = DB::select("
                SELECT
                    DAY(mutuTrnIndikator.tgl_tran) AS hari,
                    MONTH(mutuTrnIndikator.tgl_tran) AS bulan,
                    YEAR(mutuTrnIndikator.tgl_tran) AS tahun,
                    mutuTrnIndikator.indikator_id,
                    CAST(mutuTrnIndikator.num AS FLOAT) / CAST(mutuTrnIndikator.denum AS FLOAT) * 100 as nilai
                FROM
                    mutuTrnIndikator
                WHERE
                    mutuTrnIndikator.indikator_id = ?
                    AND mutuTrnIndikator. indikator_unit_id = ?
                    AND MONTH(mutuTrnIndikator.tgl_tran) = ?
                    AND YEAR(mutuTrnIndikator.tgl_tran) = ?
                ",
                [$indikator_id,$id_ind, $date->month, $date->year]);
            }
            

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function barIndikatorBulanan(Request $request)
    {
        try {
            $indikator_id = $request->input('id');
            $id_ind     = $request->input('id_ind');
            $bulanTahun = $request->input('bulan_tahun');
    
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }
    
            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
            $cek  = MutuIndikator::selectRaw('*')
            ->where('id', $indikator_id)->first();
            if($cek->formula==2){
            $data = DB::select("
                SELECT
            MONTH(mutuTrnIndikator.tgl_tran) AS bulan,
            YEAR(mutuTrnIndikator.tgl_tran) AS tahun,
            COUNT(mutuTrnIndikator.indikator_id) AS jumlah,
             CAST(SUM(mutuTrnIndikator.num) AS FLOAT)* 1 AS nilai
        FROM
            mutuTrnIndikator
        WHERE
            mutuTrnIndikator.indikator_id = ?
            AND mutuTrnIndikator. indikator_unit_id = ?
            AND YEAR(mutuTrnIndikator.tgl_tran) = ?
        GROUP BY
            MONTH(mutuTrnIndikator.tgl_tran), YEAR(mutuTrnIndikator.tgl_tran)
        ORDER BY
            bulan
            ", [$indikator_id,$id_ind, $date->year]);
            }
            else{
                $data = DB::select("
                SELECT
                    MONTH(mutuTrnIndikator.tgl_tran) AS bulan,
                    YEAR(mutuTrnIndikator.tgl_tran) AS tahun,
                    COUNT(mutuTrnIndikator.indikator_id) AS jumlah,
                    CAST(SUM(mutuTrnIndikator.num) AS FLOAT) / CAST(SUM(mutuTrnIndikator.denum) AS FLOAT) * 100 AS nilai
                FROM
                    mutuTrnIndikator
                WHERE
                    mutuTrnIndikator.indikator_id = ?
                    AND mutuTrnIndikator. indikator_unit_id = ?
                    AND YEAR(mutuTrnIndikator.tgl_tran) = ?
                GROUP BY
                    MONTH(mutuTrnIndikator.tgl_tran), YEAR(mutuTrnIndikator.tgl_tran)
                ORDER BY
                    bulan
            ", [$indikator_id,$id_ind, $date->year]);
                
            }
    
            return response()->json($data);
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    

    

   

    
}

    
