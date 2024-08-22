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
use App\Models\MutuTipe;
use App\Models\MutuTrnIndikator;
use App\Models\PpiIdo;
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
        $unit   = ($user->unit == 1 || $user->unit == 70) ? BarangUnit::all() : $user->unit;
        $jenis  = MutuJenis::all() ;
        

        return view('mutu-ppi.mutu.index', [
            'unit'                  => $unit,
            'jenis'                 => $jenis,
            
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
        $data = MutuIndikator::where('id', $request->id)->first();
        return view('mutu-ppi.mutu.form', [
            'url' => url('/indikator/insertData'),
            'unit'                  => $unit,
            'stat'                  => $this->stat,
            'jenis'                 => $jenis,
            'tipe'                  => $tipe,
            'data' => $data,
        ]);
    } 


    public function formIndikator(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
      
        $data = MutuIndikator::with(['jenis','tipe','unit'])
                            ->where('id', $request->id)->first();
        return view('mutu-ppi.mutu.formIndikator', [
            'url'               => url('/indikator/insertIndikator'),
            'stat'              => $this->stat,
            'data'              => $data,
        ]);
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
        $data = MutuTrnIndikator::with(['indikator.unit', 'user'])
            ->whereMonth('tgl_tran', $month)
            ->whereYear('tgl_tran', $year)
            ->whereHas('indikator', function($query) use ($id) {
                $query->where('unit_id', $id);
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
                'unit_id' => 'required',
                'nama' => [
                    'required',
                    function ($attribute, $value, $fail) use ($request) {
                        $query = DB::table('mutuIndikator')
                            ->where('nama', $value)
                            ->where('unit_id', $request->unit_id);
                        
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
                // Update existing record
                $this->response = MutuIndikator::where('id', $request->id)->update([
                    'unit_id'           => $request->unit_id,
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
                    'standar'           => $request->standar,
                    'nama_pj'           => $request->nama_pj,
                    'stat'              => $request->stat,
                    'updated_by'        => Auth::user()->username,
                ]);
            } else {
                MutuIndikator::create([
                    'urut'              => CodeGenerator::generateMutuUrut($request->unit_id),
                    'unit_id'           => $request->unit_id,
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
                    'standar'           => $request->standar,
                    'nama_pj'           => $request->nama_pj,
                    'stat'              => $request->stat,
                    'created_by'        => Auth::user()->username,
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

    public function insertIndikator(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $tgl_ = $request->tgl_tran;
            $parts = explode('-', $tgl_);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);
            
          
            $validator = Validator::make($request->all(), [
                'unit_id' => 'required',
                'id' => [
                    'required',
                    function ($attribute, $value, $fail) use ($request,$tgl) {
                        $query = DB::table('mutuTrnIndikator')
                            ->where('tgl_tran', $tgl)
                            ->where('indikator_id', $request->id);
                        
                        if ($request->idedit) {
                            $query->where('id', '!=', $request->idedit);
                        }
                        
                        $exists = $query->exists();
            
                        if ($exists) {
                            $fail('Untuk tanggal tersebut sudah di input.');
                        }
                    },
                ],
                'tgl_tran' => 'required'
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
            $standarValue = preg_replace('/[^0-9]/', '', $request->standar);
            if ($request->idedit) {
                // Update existing record
                $this->response = MutuTrnIndikator::where('id', $request->idedit)->update([
                    'tgl_tran'          =>$tgl, 
                    'keterangan'        =>$request->keterangan, 
                    'num'               =>$request->num, 
                    'denum'             =>$request->denum, 
                    'user_id'           =>Auth::user()->id,
                    'updated_by'        => Auth::user()->username,
                ]);
            } else {
                MutuTrnIndikator::create([
                    'indikator_id'      =>$request->id, 
                    'tgl_tran'          =>$tgl, 
                    'keterangan'        =>$request->keterangan, 
                    'num'               =>$request->num, 
                    'denum'             =>$request->denum, 
                    'user_id'           =>Auth::user()->id, 
                    'standar'           =>$standarValue, 
                    'created_by'        => Auth::user()->username,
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



    public function deleteData(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        try {
            $id = $request->id;
            $indikator = MutuIndikator::find($id);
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
                $data = MutuIndikator::selectRaw('*') 
                ->with(['jenis','tipe','unit'])
                ->where('unit_id', $request->unit_id)
                ;
            }
        }
        else {
            $data = MutuIndikator::selectRaw('*') 
                ->with(['jenis','tipe','unit'])
                ->where('unit_id', $user->unit);
        }
        
       
                    
                return DataTables::of($data) 

            ->addColumn('btn', function ($data) use ($request) {
                if(Auth::user()->unit == 1){
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="indikator/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>'.
                '<a onclick="deleteData(\'' . $data->id . '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                '</div>';
                    '</center>';
                }
                else{
                    $btn = '';
                }

                 return $btn;
            })

            ->addColumn('namalink', function ($data) {
                $link = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a href="#"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Tambah Data:  '.$data->nama.'"' .
                        ' data-post-id="' . $data->id . '"' .
                        ' data-action-url="indikator/formIndikator"' .
                        ' data-bs-target="#form-modal">' .
                        $data->nama .
                        '</a>' .
                        '</div>' .
                        '</center>';
                    return $link;
            })

            ->rawColumns(['btn','namalink'])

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

       

       $table = MutuTrnIndikator::where('MutuTrnIndikator.indikator_id', $request->id)
            // ->where('MutuIndikator.unit_id', $request->unit)
            ->whereMonth('MutuTrnIndikator.tgl_tran', $month)
            ->whereYear('MutuTrnIndikator.tgl_tran', $year)
            ->with(['indikator', 'user'])
            ->get();

    


        return DataTables::of($table)
            ->addColumn('hasil', function ($data) {
                $hasil = $data->denum ? ($data->num / $data->denum * 100) : 0;
                return number_format($hasil) . '%';
            })

           ->addColumn('btn', function ($data) {
                    $currentDate = Carbon::now();
                    $currentMonth = $currentDate->month;
                    $currentYear = $currentDate->year;
                    $dataDate = Carbon::parse($data->tgl_tran);
                    $dataMonth = $dataDate->month;
                    $dataYear = $dataDate->year;
               
                    if (Auth::user()->unit == 1) {
                        $btn = '<center>' .
                               '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                               '<button class="btn btn-info btn-sm btn-edit-detail">' .
                               'Edit' .
                               '</button>';
                        if ($dataMonth == $currentMonth && $dataYear == $currentYear) {
                            $btn .= '<button class="btn btn-danger btn-sm btn-delete-detail">' .
                                    'Hapus' .
                                    '</button>';
                        }
                        $btn .= '</div>' .
                                '</center>';
                    } else {
                        $btn = '<center>' .
                               '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                               '<button class="btn btn-info btn-sm btn-edit-detail">' .
                               'Edit' .
                               '</button>' .
                               '</div>' .
                               '</center>';
                    }
                    
                return $btn;
            })
            ->rawColumns(['btn','hasil'])
            ->make(true);
    }


    public function barIndikator(Request $request)
    {
        try {
            $indikator_id = $request->input('id');
            $bulanTahun = $request->input('bulan_tahun');
            
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }

            $date = Carbon::createFromFormat('m-Y', $bulanTahun);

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
                    AND MONTH(mutuTrnIndikator.tgl_tran) = ?
                    AND YEAR(mutuTrnIndikator.tgl_tran) = ?
                ",
                [$indikator_id, $date->month, $date->year]);

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function barIndikatorMingguan(Request $request)
    {
        try {
            $indikator_id = $request->input('id');
            $bulanTahun = $request->input('bulan_tahun');

            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }

            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
            
            $data = DB::select("
                SELECT
                    CEILING(DAY(mutuTrnIndikator.tgl_tran) / 7.0) AS minggu,
                    COUNT(mutuTrnIndikator.indikator_id) AS jumlah,
                    CAST(SUM(mutuTrnIndikator.num) AS FLOAT) / CAST(SUM(mutuTrnIndikator.denum) AS FLOAT) * 100 AS nilai
                FROM
                    mutuTrnIndikator
                WHERE
                    mutuTrnIndikator.indikator_id = ?
                    AND MONTH(mutuTrnIndikator.tgl_tran) = ?
                    AND YEAR(mutuTrnIndikator.tgl_tran) = ?
                GROUP BY
                    CEILING(DAY(mutuTrnIndikator.tgl_tran) / 7.0)
                ORDER BY
                    CEILING(DAY(mutuTrnIndikator.tgl_tran) / 7.0)
            ", [$indikator_id, $date->month, $date->year]);

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }




    public function barIndikatorBulanan(Request $request)
    {
        try {
            $indikator_id = $request->input('id');
            $bulanTahun = $request->input('bulan_tahun');
    
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }
    
            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
    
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
                    AND YEAR(mutuTrnIndikator.tgl_tran) = ?
                GROUP BY
                    MONTH(mutuTrnIndikator.tgl_tran), YEAR(mutuTrnIndikator.tgl_tran)
                ORDER BY
                    bulan
            ", [$indikator_id, $date->year]);
    
            return response()->json($data);
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    

    

   

    
}

    
