<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\LinenStock;
use App\Models\PpiTrnNilai; 
use App\Models\PpiTrnNilaiDetail;
use App\Models\PPiUnitTindakan;
use App\Models\PpiTindakanSub;
use App\Models\PpiJenisSub;
use App\Models\PpiJenis;
use App\Models\LinenStockBahan;
use App\Models\linenStockUnit;
use App\Models\LinenPembelian;
use App\Models\LinenPembelianBahan;
use App\Models\BarangUnit;

use Carbon\Carbon;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Log;

class PpiController extends Controller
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
        $group = Groups::where('id', $user->group_id)->first();
        if($group->id == 20 || $group->id == 1 ||$group->id == 8||$group->id == 3||$group->id == 6){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        $unit = $user->unit == 1 ? BarangUnit::all() : $user->unit;

        return view('mutu-ppi.ppi.index', [
            'validasi'              => $validasi,
            'pembayaran'            => $this->satuan,
            'satuan2'               => $this->satuan2,
            'unit'                  => $unit,
            'url2'                   => url('/ppi/insertData')

        ]);
    }


    public function formApd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)->first();
        if($group->id == 21 || $group->id == 1 ||$group->id == 8){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        $data = PpiUnitTindakan::where('id', $request->id)->first();
        $data2 = PpiTindakanSub::where('tindakan_id', $data->tindakan_id)
                        ->orderBy('jenis_id', 'asc')
                        ->get();
        return view('mutu-ppi.ppi.formApd', [
            'url'               => url('/ppi/insertData'),
            'stat'              => $this->stat,
            'data'              => $data,
            'data2'              => $data2,
            'validasi'          => $validasi,
        ]);
    }

    public function formAddSejam(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)->first();
        if($group->id == 21 || $group->id == 1 ||$group->id == 8){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        $unit = $user->unit == 1 ? BarangUnit::all() : $user->unit;
      

            $data = PpiJenisSub::with(['jenis' => function($query) {
                            $query->where('nama', 'like', '%tajam%');
                        }])
                        ->orderBy('id', 'asc')
                        ->get();
        $tindakan_nama=PpiJenis::where('nama', 'like', '%tajam%')
                                ->first();
        //dd($tindakan_nama->nama);
        return view('mutu-ppi.ppi.formAddSejam', [
            'url'               => url('/ppi/insertDataSejam'),
            'stat'              => $this->stat,
            'unit'              => $unit,
            'data'              => $data,
            'nama'              => $tindakan_nama->nama,
            'validasi'          => $validasi,
        ]);
    }

    public function formValidasi(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $data = LinenPembelian::where('validasi', '=', 0)->get();
            return view('mutu-ppi.ppi.validasi', [
                'url' => url('/ppi/validasiData'),
        ]);
    }

    public function formValidasiBahan(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $data = LinenPembelian::where('validasi', '=', 0)->get();
            return view('mutu-ppi.ppi.validasiBahan', [
                'url' => url('/ppi/validasiDataBahan'),
        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        $unit = $user->unit == 1 ? BarangUnit::all() : $user->unit;
        return view('mutu-ppi.ppi.form', [
            'url'                   => url('/ppi/insertTindakanUnit'),
            'unit'                  => $unit,
            'stat'                  => $this->stat,
        ]);
    }

    public function listLinenStokBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('mutu-ppi.ppi.formListLinenStokBahan', [
        ]);
    }


    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'tindakan_id'                      => 'required',
                'petugas'                   => 'required',
                'tgl'                       => 'required',
                'jabatan'                     => 'required'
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
       
            $tgl1 = $request->tgl;
            $tgl = $tgl1;
        
            // Memisahkan tanggal dan memformatnya
            $parts = explode('-', $tgl1);
            if (count($parts) == 3) {
                try {
                    $date = Carbon::createFromFormat('d-m-Y', $tgl1);
                    $tgl = $date->format('Y-m-d');
                } catch (\Exception $e) {
                    // Jika terjadi kesalahan saat parsing tanggal, gunakan tanggal asli
                    $tgl = $tgl1;
                }
            }
        
            if ($request->idedit) 
            {
                
                    $this->response = PpiTrnNilai::where('id', '=', $request->id)->update([
                        //'kode'                  =>now()->format('Ymd-His')
                        'tindakan_id'          =>$request->tindakan_id
                        ,'unit_id'              =>$request->unit_id
                        ,'tindakan_nama'        =>$request->nama
                       // ,'jenis_id'             =>$request->jenis_id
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


    public function insertDataSejam(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'petugas'                   => 'required',
                'tanggal'                   => 'required',
                'jabatan'                   => 'required',
                'unit'                      => 'required',
                'tindakan_nama'             => 'required'
                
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

            $tgl1 = $request->tanggal;
            $tgl = $tgl1;
            $parts = explode('-', $tgl1);
            if (count($parts) == 3) {
                try {
                    $date = Carbon::createFromFormat('d-m-Y', $tgl1);
                    $tgl = $date->format('Y-m-d');
                } catch (\Exception $e) {
                    $tgl = $tgl1;
                }
            }
            $existingEntry = DB::table('ppiTrnNilai')
            ->where('tanggal', $tgl)
            ->where('tindakan_nama', $request->tindakan_nama)
            ->where('unit_id', $request->unit)
            ->first();

        if ($existingEntry) {
            return response()->json([
                'metadata' => [
                    'message' => 'Tanggal tersebut sudah di isi.',
                    'code' => 201,
                ],
                'response' => [
                    'tanggal' => ['Kombinasi tanggal dan tindakan_nama sudah ada.'],
                    'tindakan_nama' => ['Kombinasi tanggal dan tindakan_nama sudah ada.']
                ],
            ], 200);
        }

            DB::beginTransaction();
       
            
        
            if ($request->idedit) 
            {
                
                    $this->response = PpiTrnNilai::where('id', '=', $request->id)->update([
                        'tindakan_id'           =>0
                        ,'unit_id'              =>$request->unit
                        ,'tindakan_nama'        =>$request-> tindakan_nama
                       // ,'jenis_id'             =>$request->jenis_id
                        ,'penanggung_jawab'     =>$request->petugas
                        ,'jenis_pegawai_id'     =>$request->jabatan_id
                        ,'tanggal'              =>$tgl
                        ,'waktu'                =>$request->waktu
                        ,'update_by'           =>Auth::user()->username
                    ]);

            } 
                    else {
                        //dd($request->all());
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
                                        'tindakan_id'           => 0,
                                        'unit_id'               => $request->unit,
                                        'tindakan_nama'         => $request-> tindakan_nama,
                                        'jenis_id'              => $jenisId,
                                        'penanggung_jawab'      => $request->petugas,
                                        'jenis_pegawai_id'      => $request->jabatan_id,
                                        'tanggal'               => $tgl,
                                        'waktu'                 => $request->waktu,
                                        'update_by'             => Auth::user()->username,
                                        'created_by'            => Auth::user()->username,
                                        'keterangan'            => $request->keterangan
                                    ]);
                        
                                    foreach ($group as $item) {
                                        PpiTrnNilaiDetail::create([
                                            'kode_id'      => $ppiTrnNilai->id,
                                            'tanggal'      => $tgl, 
                                            'unit_id'      => $request->unit,
                                            'jenis_id'     => $jenisId,
                                            'jenis_sub_id' => $item['jenis_sub_id'],
                                            'tindakan_id'  => 0,
                                            'nilai'        => $item['total_jumlah'],
                                            'created_by'   => Auth::user()->username
                                        ]);
                                    }
                                        $totalNilai = PpiTrnNilaiDetail::where('kode_id', $ppiTrnNilai->id)->sum('nilai');
                                        $jumlahDetail = PpiTrnNilaiDetail::where('kode_id', $ppiTrnNilai->id)->count();

                                        $jumlahBagi = PpiTrnNilaiDetail::where('kode_id', $ppiTrnNilai->id)
                                                                        ->where('nilai', 100)
                                                                        ->count();

                                        $rata_rata = ($jumlahBagi / $jumlahDetail)*100 ;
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

    public function insertTindakanUnit(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama'                      => 'required',
                'unit_id'                   => 'required',
                'tindakan_id'               => 'required',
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
           
            if($request->stat=='Aktif'){
                $status=1;
            }
            else{
                $status=0;
            }
            if ($request->id) 
            {
                    //dd($request->id);
                    $this->response = PpiUnitTindakan::where('id', '=', $request->id)->update([
                        'unit_id'               =>$request->unit_id
                        ,'jenis'                =>'PPI'
                        ,'tindakan_id'          =>$request->tindakan_id
                        ,'nama'                 =>$request->nama
                        ,'aktif'                =>$status
                        ,'update_by'           =>Auth::user()->username
                    ]);

            } 
                    else {
                $this->response = PpiUnitTindakan::create([
                        'unit_id'               =>$request->unit_id
                        ,'jenis'                =>'PPI'
                        ,'tindakan_id'          =>$request->tindakan_id
                        ,'nama'                 =>$request->nama
                        ,'aktif'                =>$status
                        ,'created_by'           =>Auth::user()->username
                ]);   

                
            }
            //$this->message = "Data berhasil disimpan";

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
                $this->code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], $this->code);
            }
            DB::beginTransaction();
           
       

            $cek = LinenStock::where('jenis_sub_id', '=', $request->id2)
                            ->first();

           if($cek->stock_masuk=0){
            $this->response = LinenPembelian::where('id', '=', $request->id)->delete();
            $this->response = LinenStock::where('jenis_sub_id', '=', $request->id2)->delete();
           }
           else{
           
            $stockBlm = ($cek->stock_blmValidasi - $request->qty);
           
                    $this->response = LinenStock::where('jenis_sub_id', '=', $request->id2)->update([
                        'stock_blmValidasi'        => $stockBlm,
                        'updated_by'               => Auth::user()->username,
                    ]);

           }
          
            $this->response = LinenPembelian::where('id', '=', $request->id)->delete();
            
            $this->message = "Data berhasil dihapus";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->code,
            ),
            'response' => $this->response,
        ], $this->code);
    }



    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        if($request->unit_id==''){
            $data = PPiUnitTindakan::selectRaw('*') 
            ->with(['unit','tindakan'])
            ->where('aktif', 1)
            ->where('unit_id', '');

        }
        else{
            $data = PPiUnitTindakan::selectRaw('*') 
            ->with(['unit','tindakan'])
            ->where('aktif', 1)
            ->where('unit_id', $request->unit_id);
        }
       
                    
                return DataTables::of($data) 

            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-info btn-sm btn-edit">' .
                '<i class="icofont icofont-ui-edit"></i>Edit' .
                '</button>' .
                '<a onclick="deleteData(\'' .$data->id. '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                '</div>';
                    '</center>';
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

    public function tableSejam(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $date = Carbon::createFromFormat('m-Y', $request->tgl);
        $month = $date->month;
        $year = $date->year;
        if($request->unit_id==''){
            $data = PpiTrnNilai::where('tindakan_nama', 'like', '%tajam%')
                    ->whereMonth('tanggal', $month)
                    ->whereYear('tanggal', $year)
                    ->selectRaw('tanggal, tindakan_nama, SUM(nilai) as total_nilai,rata_rata, unit_id')
                    ->groupBy('tanggal', 'tindakan_nama', 'unit_id','rata_rata')
                    ->with('unit:id,nama')
                    ->get();

        }
        else{

            $data = PpiTrnNilai::where('tindakan_nama', 'like', '%tajam%')
                    ->where('unit_id', $request->unit_id)
                    ->whereMonth('tanggal', $month)
                    ->whereYear('tanggal', $year)
                    ->selectRaw('tanggal, tindakan_nama, SUM(nilai) as total_nilai,rata_rata, unit_id')
                    ->groupBy('tanggal', 'tindakan_nama', 'unit_id','rata_rata')
                    ->with('unit:id,nama')
                    ->get();

        }

          
                    
            return DataTables::of($data) 
            ->addColumn('unit_nama', function ($data) {
                    return $data->unit ? $data->unit->nama : '';
                })

            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-info btn-sm btn-edit">' .
                '<i class="icofont icofont-ui-edit"></i>Edit' .
                '</button>' .
                '<a onclick="deleteData(\'' .$data->id. '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                '</div>';
                    '</center>';
                 return $btn;
            })

            ->rawColumns(['btn','unit_nama'])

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

        $table = PpiTrnNilai::where('tindakan_id', $request->id)
                            ->where('unit_id', $request->unit)
                            ->whereMonth('tanggal', $month)
                            ->whereYear('tanggal', $year)
                            ->selectRaw('tanggal, tindakan_nama, SUM(nilai) as nilai')
                            ->groupBy('tanggal', 'tindakan_nama')
                            ->get();
     


        return DataTables::of($table)

           ->addColumn('btn', function ($data) {
            $currentDate = Carbon::now();
            $currentMonth = $currentDate->month;
            $currentYear = $currentDate->year;
                    $dataDate = Carbon::parse($data->tanggal);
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
            ->rawColumns(['btn'])
            ->make(true);
    }

    

    public function tableNilai(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $table = PpiTindakanSub::where('tindakan_id', $request->id)
        ->with(['jenis','jenisSub','tindakan'])
        ->select([
            '*',      
        ]);
        return DataTables::of($table)
            ->make(true);
    }

   

    public function tableListLinen(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = LinenStock::select('*')
                ->with(['jenisSub','jenis']);



        return DataTables::of($data)
            ->make(true);
    }

    public function tableListLinenBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = LinenStockBahan::select('*')
                ->with(['bahanSub','bahan']);



        return DataTables::of($data)
            ->make(true);
    }
    public function barPpiCuciLama(Request $request) {
        $year = date("Y");
        $inv = PpiTrnNilaiDetail::select([ 
            DB::raw("CAST(tanggal AS DATE) as tanggal"),
            DB::raw("SUM(nilai) AS nilai_perolehan"),
            DB::raw("SUM(nilai) AS jml_barang"),
        ])
        ->whereYear('tanggal', $year)
        ->groupBy([
            DB::raw("CAST(tanggal AS DATE)"),
        ]);
    
        $result = [];
        foreach($inv->get() as $val) {
            $date = Carbon::parse($val->tanggal)->format('d'); // Mengambil hanya tanggal
            $result[$date] = [
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
    
        // Mengisi tanggal yang kosong dengan nilai nol
        $daysInMonth = Carbon::now()->daysInMonth;
        for ($i = 1; $i <= $daysInMonth; $i++) {
            if (!isset($result[$i])) {
                $result[$i] = ['nilai' => 0, 'jumlah' => 0];
            }
        }
    
        // Mengurutkan hasil berdasarkan tanggal
        ksort($result);
    
        // Menyusun data menjadi array numerik
        $finalResult = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $finalResult[] = isset($result[$i]) ? $result[$i] : ['nilai' => 0, 'jumlah' => 0];
        }
    
        return $finalResult;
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
    
            $data = DB::select("SELECT
                dbo.ppiTrnNilai.id,
                DAY(dbo.ppiTrnNilai.tanggal) AS hari,
                MONTH(dbo.ppiTrnNilai.tanggal) AS bulan,
                YEAR(dbo.ppiTrnNilai.tanggal) AS tahun,
                dbo.ppiJenis.nama,
                dbo.ppiTrnNilai.unit_id,
                dbo.ppiTrnNilai.rata_rata
            FROM
                dbo.ppiTrnNilai
            INNER JOIN dbo.barang_unit ON dbo.ppiTrnNilai.unit_id = dbo.barang_unit.id
            INNER JOIN dbo.ppiTindakan ON dbo.ppiTrnNilai.tindakan_id = dbo.ppiTindakan.id
            INNER JOIN dbo.ppiJenis ON dbo.ppiTrnNilai.jenis_id = dbo.ppiJenis.id
            WHERE
                dbo.ppiTrnNilai.unit_id = ? AND
                MONTH(dbo.ppiTrnNilai.tanggal) = ? AND
                YEAR(dbo.ppiTrnNilai.tanggal) = ?", [$unitId, $date->month, $date->year]);
    
            return response()->json($data);
    
        } catch (\Exception $e) {
           
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function barPpiSejam(Request $request)
    {
        try {
            $unitId = $request->input('unit_id');
            $bulanTahun = $request->input('bulan_tahun'); 
            if (!preg_match('/^(0[1-9]|1[0-2])-\d{4}$/', $bulanTahun)) {
                throw new \Exception('Invalid date format.');
            }
    
            $date = Carbon::createFromFormat('m-Y', $bulanTahun);
    
            $data = DB::select("SELECT
                dbo.ppiTrnNilai.id,
                DAY(dbo.ppiTrnNilai.tanggal) AS hari,
                MONTH(dbo.ppiTrnNilai.tanggal) AS bulan,
                YEAR(dbo.ppiTrnNilai.tanggal) AS tahun,
                dbo.ppiJenis.nama,
                dbo.ppiTrnNilai.unit_id,
                dbo.ppiTrnNilai.rata_rata
            FROM
                dbo.ppiTrnNilai
            INNER JOIN dbo.barang_unit ON dbo.ppiTrnNilai.unit_id = dbo.barang_unit.id
            INNER JOIN dbo.ppiJenis ON dbo.ppiTrnNilai.jenis_id = dbo.ppiJenis.id
            WHERE
                dbo.ppiTrnNilai.tindakan_nama like '%tajam%'and 
                dbo.ppiTrnNilai.unit_id = ? AND
                MONTH(dbo.ppiTrnNilai.tanggal) = ? AND
                YEAR(dbo.ppiTrnNilai.tanggal) = ?", [$unitId, $date->month, $date->year]);
    
            return response()->json($data);
    
        } catch (\Exception $e) {
           
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
}

    
