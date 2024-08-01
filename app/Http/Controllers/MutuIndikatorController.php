<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\MutuJenis;
use App\Models\PpiTrnNilai; 
use App\Models\PpiTrnNilaiDetail;
use App\Models\PPiUnitTindakan;
use App\Models\PpiTindakanSub;
use App\Models\PpiJenisSub;
use App\Models\PpiJenis;
use App\Models\PpiIdoKontrol;
use App\Models\LinenPembelian;
use App\Models\BarangUnit;
use Carbon\Carbon;
use App\Models\Groups;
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
        $user = Auth::user();
        $unit = ($user->unit == 1 || $user->unit == 70) ? BarangUnit::all() : $user->unit;
        $jenis = ($user->unit == 1 || $user->unit == 70) ? MutuJenis::all() : $user->unit;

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
        $user = Auth::user();
        $unit = ($user->unit == 1 || $user->unit == 70) ? BarangUnit::all() : $user->unit;

        $jenis = ($user->unit == 1 || $user->unit == 70) ? MutuJenis::all() : $user->unit;
        return view('mutu-ppi.mutu.form', [
            'url'                   => url('/indikator/insertData'),
            'unit'                  => $unit,
            'stat'                  => $this->stat,
            'jenis'                 => $jenis,
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $tgl1 = $request->tgl;
            $tgl = $tgl1;
        
            // Memisahkan tanggal dan memformatnya
            $parts = explode('-', $tgl1);
            if (count($parts) == 3) {
                try {
                    $date = Carbon::createFromFormat('d-m-Y', $tgl1);
                    $tgl = $date->format('Y-m-d');
                } catch (\Exception $e) {
                    $tgl = $tgl1;
                }
            }

            $validator = Validator::make($request->all(), [
                'tindakan_id'               => 'required',
                'petugas'     => [
                'required',
                function ($attribute, $value, $fail) use ($tgl) {
                            $exists = DB::table('ppiTrnNilai')
                                ->where('penanggung_jawab', $value)
                                ->where('tanggal', $tgl)
                                ->exists();

                            if ($exists) {
                                $fail('Petugas yang sama pada tanggal yang sama sudah ada.');
                            }
                        },
                    ],
                'tgl'                       => 'required',
                'jabatan'                   => 'required'
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();
       
            
        
            if ($request->idedit) 
            {
                
                    $this->response = PpiTrnNilai::where('id', '=', $request->id)->update([
                        'tindakan_id'          =>$request->tindakan_id
                        ,'unit_id'              =>$request->unit_id
                        ,'tindakan_nama'        =>$request->nama
                        ,'penanggung_jawab'     =>$request->petugas
                        ,'jenis_pegawai_id'     =>$request->jabatan_id
                        ,'tanggal'              =>$tgl
                        ,'waktu'                =>$request->waktu
                        ,'update_by'           =>Auth::user()->username
                    ]);

            } 
                    else {

                        if (!empty($request->items)) {
                            $items = json_decode($request->items, true);
                            if (!is_null($items) && is_array($items)) {
                                
                                $groupedItems = [];
                        
                                // Mengelompokkan data berdasarkan jenis_id
                                foreach ($items as $item) {
                                    if (isset($item['jenis_id']) && isset($item['jenis_sub_id']) && isset($item['total_jumlah'])) {
                                        $jenisId = $item['jenis_id'];
                                        if (!isset($groupedItems[$jenisId])) {
                                            $groupedItems[$jenisId] = [];
                                        }
                                        $groupedItems[$jenisId][] = $item;
                                    }
                                }
                        
                                // Membuat entri PpiTrnNilaiDetail untuk setiap grup jenis_id
                                foreach ($groupedItems as $jenisId => $group) {
                                    $ppiTrnNilai = PpiTrnNilai::create([
                                        'kode'                  => now()->format('Ymd-His'),
                                        'tindakan_id'           => $request->tindakan_id,
                                        'unit_id'               => $request->unit_id,
                                        'tindakan_nama'         => $request->nama,
                                        'jenis_id'              => $jenisId,
                                        'penanggung_jawab'      => $request->petugas,
                                        'jenis_pegawai_id'      => $request->jabatan_id,
                                        'tanggal'               => $tgl,
                                        'waktu'                 => $request->waktu,
                                        'update_by'             => Auth::user()->username,
                                        'created_by'            => Auth::user()->username
                                    ]);
                        
                                    foreach ($group as $item) {
                                        PpiTrnNilaiDetail::create([
                                            'kode_id'      => $ppiTrnNilai->id,
                                            'tanggal'      => $tgl, 
                                            'unit_id'      => $request->unit_id,
                                            'jenis_id'     => $jenisId,
                                            'jenis_sub_id' => $item['jenis_sub_id'],
                                            'tindakan_id'  => $request->tindakan_id,
                                            'nilai'        => $item['total_jumlah'],
                                            'created_by'   => Auth::user()->username
                                        ]);
                                    }
                                    // $totalNilai = PpiTrnNilaiDetail::where('kode_id', $ppiTrnNilai->id)->sum('nilai');
                                    // $ppiTrnNilai->update(['nilai' => $totalNilai]);
                                        $totalNilai = PpiTrnNilaiDetail::where('kode_id', $ppiTrnNilai->id)->sum('nilai');
                                        $jumlahDetail = PpiTrnNilaiDetail::where('kode_id', $ppiTrnNilai->id)->count();

                                        $jumlahBagi = PpiTrnNilaiDetail::where('kode_id', $ppiTrnNilai->id)
                                                                        ->where('nilai', 100)
                                                                        ->count();

                                        $rata_rata = ($jumlahBagi / $jumlahDetail)*100 ;
                                   
                                        // Update nilai dan rata-rata di PpiTrnNilai
                                        $ppiTrnNilai->update([
                                            'nilai' => $totalNilai,
                                            'rata_rata' => $rata_rata
                                        ]);
                                }
                            }
                        }
                        

                                       
                $this->message = "Data berhasil disimpan";
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 201;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
            'code' => $this->code,
            ),
            'response' => $this->response,
        ], 200);
    }


    public function deleteData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
    
            $validator = Validator::make($request->all(), [
                'id' => 'required',
            ]);
    
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 400; 
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ],
                    'response' => $errors,
                ], $this->code);
            }
    
            DB::beginTransaction();
    
            $cek = PpiTrnNilaiDetail::where('tindakan_id', '=', $request->id)
                                    ->where('unit_id', '=', $request->unit_id)
                                    ->first();
    
            if ($cek) {
                DB::rollBack();
                $this->code = 409; 
                $this->message = "Data Tidak dapat dihapus karena sudah ada transaksi";
            } else {
                PpiTrnNilaiDetail::where('id', '=', $request->id)->delete();
                $this->code = 200; 
                $this->message = "Data berhasil dihapus";
                DB::commit();
            }
        } catch (Exception $e) {
            DB::rollBack();
            $this->code = 500; 
            $this->message = errorMessage($e->getMessage());
        }
    
        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => isset($this->response) ? $this->response : null,
        ], $this->code);
    }
    
    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        if($user->unit == 1 || $user->unit == 70){
            if($request->unit_id==''){
                $data = '';
    
            }
            else{
                $data = PPiUnitTindakan::selectRaw('*') 
                ->with(['unit','tindakan'])
                ->where('aktif', 1)
                ->where('unit_id', $request->unit_id)
                ;
            }
        }
        else {
            $data = PPiUnitTindakan::selectRaw('*') 
                ->with(['unit','tindakan'])
                ->where('aktif', 1)
                ->where('unit_id', $user->unit);
        }
        
       
                    
                return DataTables::of($data) 

            ->addColumn('btn', function ($data) use ($request) {
                if(Auth::user()->unit == 1){
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-info btn-sm btn-edit">' .
                '<i class="icofont icofont-ui-edit"></i>Edit' .
                '</button>' .
                '<a onclick="deleteData(\'' . $data->id . '\',\'' . $request->unit_id . '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                '</div>';
                    '</center>';
                }
                else{
                    $btn = '';
                }

                 return $btn;
            })

            ->addColumn('jajal', function ($data) {
                $link = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a href="#"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Tambah Data:  '.$data->nama.'"' .
                        ' data-post-id="' . $data->id . '"' .
                        ' data-action-url="ppi/formApd"' .
                        ' data-bs-target="#form-modal">' .
                        $data->nama .
                        '</a>' .
                        '</div>' .
                        '</center>';
                    return $link;
            })

            ->rawColumns(['btn','jajal'])

            ->make(true);
    }  

    public function barPpiCuci(Request $request)
    {
        try {
            $unitId = $request->input('unit_id');
            $bulanTahun = $request->input('bulan_tahun'); 
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }
    
            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
    
            $data = DB::select("
                SELECT
                    DAY(dbo.ppiTrnNilai.tanggal) AS hari,
                    dbo.ppiJenis.nama AS tindakan_nama,
                    AVG(dbo.ppiTrnNilai.rata_rata) AS rata_rata
                FROM
                    dbo.ppiTrnNilai
                INNER JOIN dbo.barang_unit ON dbo.ppiTrnNilai.unit_id = dbo.barang_unit.id
                INNER JOIN dbo.ppiTindakan ON dbo.ppiTrnNilai.tindakan_id = dbo.ppiTindakan.id
                INNER JOIN dbo.ppiJenis ON dbo.ppiTrnNilai.jenis_id = dbo.ppiJenis.id
                INNER JOIN dbo.pegawai ON dbo.ppiTrnNilai.penanggung_jawab = dbo.pegawai.id
                WHERE
                    dbo.ppiTrnNilai.unit_id = ? AND
                    MONTH(dbo.ppiTrnNilai.tanggal) = ? AND
                    YEAR(dbo.ppiTrnNilai.tanggal) = ?
                GROUP BY
                    DAY(dbo.ppiTrnNilai.tanggal), dbo.ppiJenis.nama
                ORDER BY
                    DAY(dbo.ppiTrnNilai.tanggal)
            ", [$unitId, $date->month, $date->year]);
    
            return response()->json($data);
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function barPpiApd(Request $request)
    {
        try {
            $unitId = $request->input('unit_id');
            $bulanTahun = $request->input('bulan_tahun'); 
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }

            $date = Carbon::createFromFormat('m-Y', $bulanTahun);

            $data = DB::select("
                SELECT
                    DAY(dbo.ppiTrnNilai.tanggal) AS hari,
                    MONTH(dbo.ppiTrnNilai.tanggal) AS bulan,
                    YEAR(dbo.ppiTrnNilai.tanggal) AS tahun,
                    dbo.ppiJenis.nama AS tindakan_nama,
                    dbo.ppiTrnNilai.rata_rata,
                    dbo.pegawai.nama AS penanggung_jawab_nama
                FROM
                    dbo.ppiTrnNilai
                INNER JOIN dbo.barang_unit ON dbo.ppiTrnNilai.unit_id = dbo.barang_unit.id
                INNER JOIN dbo.ppiTindakan ON dbo.ppiTrnNilai.tindakan_id = dbo.ppiTindakan.id
                INNER JOIN dbo.ppiJenis ON dbo.ppiTrnNilai.jenis_id = dbo.ppiJenis.id
                INNER JOIN dbo.pegawai ON dbo.ppiTrnNilai.penanggung_jawab = dbo.pegawai.id 
                WHERE
                    dbo.ppiTrnNilai.unit_id = ? AND
                    MONTH(dbo.ppiTrnNilai.tanggal) = ? AND
                    YEAR(dbo.ppiTrnNilai.tanggal) = ? AND
                    dbo.ppiJenis.id = 2
                ORDER BY
                    DAY(dbo.ppiTrnNilai.tanggal)
            ", [$unitId, $date->month, $date->year]);

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function barPpiTangan(Request $request)
    {
        try {
            $unitId = $request->input('unit_id');
            $bulanTahun = $request->input('bulan_tahun'); 
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }

            $date = Carbon::createFromFormat('m-Y', $bulanTahun);

            $data = DB::select("
                SELECT
                    DAY(dbo.ppiTrnNilai.tanggal) AS hari,
                    MONTH(dbo.ppiTrnNilai.tanggal) AS bulan,
                    YEAR(dbo.ppiTrnNilai.tanggal) AS tahun,
                    dbo.ppiJenis.nama AS tindakan_nama,
                    dbo.ppiTrnNilai.rata_rata,
                    dbo.pegawai.nama AS penanggung_jawab_nama
                FROM
                    dbo.ppiTrnNilai
                INNER JOIN dbo.barang_unit ON dbo.ppiTrnNilai.unit_id = dbo.barang_unit.id
                INNER JOIN dbo.ppiTindakan ON dbo.ppiTrnNilai.tindakan_id = dbo.ppiTindakan.id
                INNER JOIN dbo.ppiJenis ON dbo.ppiTrnNilai.jenis_id = dbo.ppiJenis.id
                INNER JOIN dbo.pegawai ON dbo.ppiTrnNilai.penanggung_jawab = dbo.pegawai.id 
                WHERE
                    dbo.ppiTrnNilai.unit_id = ? AND
                    MONTH(dbo.ppiTrnNilai.tanggal) = ? AND
                    YEAR(dbo.ppiTrnNilai.tanggal) = ? AND
                    dbo.ppiJenis.id = 1
                ORDER BY
                    DAY(dbo.ppiTrnNilai.tanggal)
            ", [$unitId, $date->month, $date->year]);

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    
}

    
