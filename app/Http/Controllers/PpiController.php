<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\PpiTrnNilai; 
use App\Models\PpiTrnNilaiDetail;
use App\Models\PPiUnitTindakan;
use App\Models\PpiTindakanSub;
use App\Models\PpiJenisSub;
use App\Models\PpiJenis;
use App\Models\PpiIdoKontrol;
use App\Models\BarangUnit;
use Carbon\Carbon;
use App\Models\Groups;
use App\Models\PpiIdo;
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
        $unit = ($user->unit == 1 || $user->unit == 70) ? BarangUnit::all() : $user->unit;

        //$unit = $user->unit == 1 ? BarangUnit::all() : $user->unit;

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
            'data2'             => $data2,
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
        $unit = ($user->unit == 1 || $user->unit == 70) ? BarangUnit::all() : $user->unit;
      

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

    

    

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        $unit = ($user->unit == 1 || $user->unit == 70) ? BarangUnit::all() : $user->unit;

        //$unit = $user->unit == 1 ? BarangUnit::all() : $user->unit;
        return view('mutu-ppi.ppi.form', [
            'url'                   => url('/ppi/insertTindakanUnit'),
            'unit'                  => $unit,
            'stat'                  => $this->stat,
        ]);
    }
    public function formExIdo(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        return view('mutu-ppi.ppi.formExIdo', [
            // 'url'                   => url('/ppi/insertExIdo'),
            'stat'                  => $this->stat,
        ]);
    }
    

    public function formIdo(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data=PpiIdo::where('id_trans', '=', $request->id)->first();
        return view('mutu-ppi.ppi.formIdo', [
            'url'                   => url('/ppi/insertIdo'),
            'stat'                  => $this->stat,
            'data'                  => $data,
            'id'                    => $request->id
        ]);
    }

    public function formGambarIdo(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = PpiIdoKontrol::where('id', $request->id)->first();
        $images = !empty($data->image) ? json_decode($data->image, true) : [];

        return view('mutu-ppi.ppi.formGambarIdo', [
            'images' => $images,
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
                // 'petugas'     => [
                // 'required',
                // function ($attribute, $value, $fail) use ($tgl,$request) {
                //             $exists = DB::table('ppiTrnNilai')
                //                 ->where('penanggung_jawab', $value)
                //                 ->where('tanggal', $tgl)
                //                 ->where('tindakan_id', $request->tindakan_id)
                //                 ->exists();

                //             if ($exists) {
                //                 $fail('Petugas yang sama pada tanggal yang sama sudah ada.');
                //             }
                //         },
                //     ],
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

    public function insertIdo(Request $request)
    {
        try {
            if (!$request->ajax()) { 
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'no_trans'      => 'required', 
                'no_rm'         => 'required',
                'sumber'        => 'required',
                'tgl'           => 'required',  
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
            $tgl1 = $request->tgl;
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
            
            DB::beginTransaction();
            $exist = PpiIdoKontrol::where('id', $request->idedit)->first();
            //dd($exist);
            if($exist){
               // dd($tgl);
                $this->response = PpiIdoKontrol::where('id', $request->idedit)
                    ->update([ 
                        'tanggal'      => $tgl, 
                        'keterangan'   => $request->keterangan,  
                        'updated_by'   => Auth::user()->username, 
                    ]);
                $this->message = "Data berhasil diupdate";
            } else {
               // dd(CodeGenerator::generateKontrolIdo($request->id));
                $this->response = PpiIdoKontrol::create([
                    'id_ido'        => $request->id,
                    'kontrol'       => CodeGenerator::generateKontrolIdo($request->id),
                    'asal_data'     => $request->sumber, 
                    'id_trans'      => $request->no_trans, 
                    'tanggal'       => $tgl, 
                    'keterangan'    => $request->keterangan,
                    'demam'         => $request->demam,   
                    'luka'          => $request->luka,
                    'pus'           => $request->pus,
                    'darah'         => $request->darah,
                    'bengkak'       => $request->bengkak,
                    'kemerahan'    => $request->kemerahan,
                    'jahitan'      => $request->jahitan,
                    'created_by'  => Auth::user()->username, 
                ]);
                $this->uploadImageido($this->response->id, $request);
                $this->message = "Data berhasil ditambahkan";
            }
            $this->code = 200;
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
            $validator = Validator::make($request->all(), [
                'petugas'     => [
                'required',
                function ($attribute, $value, $fail) use ($tgl) {
                            $exists = DB::table('ppiTrnNilai')
                                ->where('penanggung_jawab', $value)
                                ->where('tanggal', $tgl)
                                ->where('tindakan_id', 0)
                                ->exists();

                            if ($exists) {
                                $fail('Petugas yang sama pada tanggal yang sama sudah ada.');
                            }
                        },
                    ],
                'tanggal'                   => 'required',
                'jabatan'                   => 'required',
                'unit'                      => 'required',
                'tindakan_nama'             => 'required',
                'waktu'                     => 'required'
                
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
                $exist = PpiTrnNilai::where('id', $request->id)->first();
                    $this->response = PpiTrnNilai::where('id', '=', $request->id)->update([
                        'tindakan_id'           =>0
                        ,'unit_id'              =>$request->unit
                        ,'tindakan_nama'        =>$request-> tindakan_nama
                        ,'penanggung_jawab'     =>$request->petugas
                        ,'jenis_pegawai_id'     =>$request->jabatan_id
                        ,'tanggal'              =>$tgl
                        ,'waktu'                =>$request->waktu
                        ,'update_by'           =>Auth::user()->username
                    ]);
                    $this->uploadImage($exist->id, $request);
            } 
                    else {
                        if (!empty($request->items)) {
                            $items = json_decode($request->items, true);
                            if (!is_null($items) && is_array($items)) {
                                
                                $groupedItems = [];
                                foreach ($items as $item) {
                                    if (isset($item['jenis_id']) && isset($item['jenis_sub_id']) && isset($item['total_jumlah'])) {
                                        $jenisId = $item['jenis_id'];
                                        if (!isset($groupedItems[$jenisId])) {
                                            $groupedItems[$jenisId] = [];
                                        }
                                        $groupedItems[$jenisId][] = $item;
                                    }
                                }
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
                                        $this->uploadImage($ppiTrnNilai->id, $request);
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
                'tindakan_id' => [
                    'required',
                    'string',
                    function ($attribute, $value, $fail) use ($request) {  
                        $exists = PPiUnitTindakan::where('tindakan_id', $request->tindakan_id)
                                                ->where('unit_id', $request->unit_id) 
                                                ->exists();
                        if ($exists) {
                            $fail('Tindakan yang diinput sudah ada.');
                        }
                    },
                ],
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

    public function export(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
    
            $validator = Validator::make($request->all(), [
                'bulan_tahun_ido_ex' => 'required|date_format:m-Y',
                'jenis_ok_ex' => 'required|string',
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
    
            $ppiIdo = PpiIdo::all()->pluck('id_trans')->toArray();
            $bulanTahun = explode('-', $request->bulan_tahun_ido_ex);
            $bulan = $bulanTahun[0];
            $tahun = $bulanTahun[1];
    
            if ($request->jenis_ok_ex == 'OK') {
                // $data = DB::connection('sqlsrv_bill')->select(DB::raw("SELECT * FROM VW_IDOOK_HASIL WHERE id_trans NOT IN ('".implode("','", $ppiIdo)."') AND MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun"));
                $data = DB::connection('sqlsrv_bill')->select(DB::raw("SELECT * FROM VW_IDOOK_HASIL WHERE id_trans NOT IN ('".implode("','", $ppiIdo)."') 
                AND tanggal IS NOT NULL 
                AND MONTH(tanggal) = $bulan 
                AND YEAR(tanggal) = $tahun"));
            } else if ($request->jenis_ok_ex == 'VK') {
                $data = DB::connection('sqlsrv_bill')->select(DB::raw("SELECT * FROM VW_IDOVK WHERE id_trans NOT IN ('".implode("','", $ppiIdo)."') AND MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun"));
            } else {
                $data = DB::connection('sqlsrv_bill')->select(DB::raw("SELECT * FROM VW_IDOPOLI WHERE id_trans NOT IN ('".implode("','", $ppiIdo)."') AND MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun"));
            }
    
            foreach ($data as $record) {
                // if (!in_array($record->id_trans, $ppiIdo)) {
                //     if ($request->jenis_ok_ex == 'VK' || $request->jenis_ok_ex == 'POLI') {
                //         $jam_mulai                          = $record->jam_mulai;
                //         $jam_akhir                          = $record->jam_akhir;
                //         list($jam_mulai_h, $jam_mulai_m)    = explode(":", $jam_mulai);
                //         $detik_mulai                        = $jam_mulai_h * 3600 + $jam_mulai_m * 60;
                //         list($jam_akhir_h, $jam_akhir_m)    = explode(":", $jam_akhir);
                //         $detik_akhir                        = $jam_akhir_h * 3600 + $jam_akhir_m * 60;
                //         $durasi_detik                       = $detik_akhir - $detik_mulai;
                //         $durasi_jam                         = sprintf('%02d:%02d', ($durasi_detik / 3600), ($durasi_detik / 60 % 60));
                //     } else {
                //         if (strpos($record->durasi, ',') !== false) {
                //             // Convert each comma-separated value to HH:MM format
                //             $durasi_jam = implode(',', array_map(function($value) {
                //                 return sprintf('%02d:00', $value);
                //             }, explode(',', $record->durasi)));
                //         } else {
                //             $durasi_jam = $record->durasi;
                //         }
                //     }
    
                    PpiIdo::create([
                        'asal_data'                     => $request->jenis_ok_ex,
                        'id_trans'                      => $record->id_trans,
                        'nama_pasien'                   => $record->nama_pasien,
                        'kd_pasien'                     => $record->kd_pasien,
                        'nama_dokter'                   => $record->nama_dokter,
                        'kd_dokter'                     => $record->kd_dokter,
                        'tanggal'                       => $record->tanggal,
                        'jam_mulai'                     => $record->jam_mulai,
                        'diagnosa'                      => $record->diagnosa,
                        'tindakan'                      => $record->tindakan,
                        'durasi'                        => $durasi_jam,
                        'jam_akhir'                     => $record->jam_akhir,
                        'antibiotik'                    => $record->antibiotik,
                        'KLASIFIKASILUKA'               => $record->KLASIFIKASILUKA ?? '-',
                        'created_by'                    => Auth::user()->username,
                    ]);
                }
            }
    
            $this->message = "Data berhasil export";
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
    

    public function insertExOk(Request $request)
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
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ],
                    'response' => $errors,
                ], $this->code);
            }

            DB::beginTransaction();

            $data = DB::connection('sqlsrv_bill')->select(DB::raw("SELECT * FROM VW_IDOOK_HASIL WHERE id_trans='".$request->id."'"));

            // Assuming $data is an array of objects, and using the first element for simplicity
            $record = $data[0];

            if (strpos($record->durasi, ',') !== false) {
                // Convert each comma-separated value to HH:MM format
                $durasi_jam = implode(',', array_map(function($value) {
                    return sprintf('%02d:00', $value);
                }, explode(',', $record->durasi)));
            } else {
                $durasi_jam = $record->durasi;
            }
 
            $this->response = PpiIdo::create([
                'asal_data'                 =>'OK',
                'id_trans'                  => $record->id_trans,
                'nama_pasien'               => $record->nama_pasien,
                'kd_pasien'                 => $record->kd_pasien,
                'nama_dokter'               => $record->nama_dokter,
                'kd_dokter'                 => $record->kd_dokter,
                'tanggal'                   => $record->tanggal,
                'jam_mulai'                 => $record->jam_mulai,
                'diagnosa'                  => $record->diagnosa,
                'tindakan'                  => $record->tindakan,
                'durasi'                    => $durasi_jam,
                'jam_akhir'                 => $record->jam_akhir,
                'antibiotik'                => $record->antibiotik,
                'KLASIFIKASILUKA'           => $record->KLASIFIKASILUKA,
                'created_by'                => Auth::user()->username,
            ]);

            $this->message = "Data berhasil export";
            DB::commit();
            $this->code = 200;

        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 202;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], $this->code);
    }

    public function insertExVk(Request $request)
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
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ],
                    'response' => $errors,
                ], $this->code);
            }

            DB::beginTransaction();
           

            $data = DB::connection('sqlsrv_bill')->select(DB::raw("SELECT * FROM VW_IDOVK WHERE id_trans='".$request->id."'"));

            $record         = $data[0];
            $jam_mulai      = $record->jam_mulai;
            $jam_akhir      = $record->jam_akhir;
            list($jam_mulai_h, $jam_mulai_m) = explode(":", $jam_mulai);
            $detik_mulai    = $jam_mulai_h * 3600 + $jam_mulai_m * 60;
            list($jam_akhir_h, $jam_akhir_m) = explode(":", $jam_akhir);
            $detik_akhir    = $jam_akhir_h * 3600 + $jam_akhir_m * 60;
            $durasi_detik   = $detik_akhir - $detik_mulai;
            $durasi_jam     = sprintf('%02d:%02d', ($durasi_detik / 3600), ($durasi_detik / 60 % 60));
        // dd($durasi_jam);
            $this->response = PpiIdo::createS([
                'asal_data'             =>'VK',
                'id_trans'              => $record->id_trans,
                'nama_pasien'           => $record->nama_pasien,
                'kd_pasien'             => $record->kd_pasien,
                'nama_dokter'           => $record->nama_dokter,
                'kd_dokter'             => $record->kd_dokter,
                'tanggal'               => $record->tanggal,
                'jam_mulai'             => $record->jam_mulai,
                'diagnosa'              => $record->diagnosa,
                'tindakan'              => $record->tindakan,
                'durasi'                => $durasi_jam,
                'jam_akhir'             => $record->jam_akhir,
                'antibiotik'            => $record->antibiotik,
                'KLASIFIKASILUKA'       => '-',
                'created_by'            => Auth::user()->username,
            ]);

            $this->message = "Data berhasil export";
            DB::commit();
            $this->code = 200;

        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 202;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], $this->code);
    }

    public function insertExRj(Request $request)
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
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ],
                    'response' => $errors,
                ], $this->code);
            }

            DB::beginTransaction();

            $data = DB::connection('sqlsrv_bill')->select(DB::raw("SELECT * FROM VW_IDOPOLI WHERE id_trans='".$request->id."'"));

            // Assuming $data is an array of objects, and using the first element for simplicity
            $record         = $data[0];
            $jam_mulai      = $record->jam_mulai;
            $jam_akhir = $record->jam_akhir;
            list($jam_mulai_h, $jam_mulai_m) = explode(":", $jam_mulai);
            $detik_mulai = $jam_mulai_h * 3600 + $jam_mulai_m * 60;
            list($jam_akhir_h, $jam_akhir_m) = explode(":", $jam_akhir);
            $detik_akhir = $jam_akhir_h * 3600 + $jam_akhir_m * 60;
            $durasi_detik = $detik_akhir - $detik_mulai;
            $durasi_jam = sprintf('%02d:%02d', ($durasi_detik / 3600), ($durasi_detik / 60 % 60));

            $this->response = PpiIdo::create([
                'asal_data'                 =>'POLI',
                'id_trans'                  => $record->id_trans,
                'nama_pasien'               => $record->nama_pasien,
                'kd_pasien'                 => $record->kd_pasien,
                'nama_dokter'               => $record->nama_dokter,
                'kd_dokter'                 => $record->kd_dokter,
                'tanggal'                   => $record->tanggal,
                'jam_mulai'                 => $record->jam_mulai,
                'diagnosa'                  => $record->diagnosa,
                'tindakan'                  => $record->tindakan,
                'durasi'                    => $durasi_jam,
                'jam_akhir'                 => $record->jam_akhir,
                'antibiotik'                => $record->antibiotik,
                'KLASIFIKASILUKA'           => '-',
                'created_by' => Auth::user()->username,
            ]);

            $this->message = "Data berhasil export";
            DB::commit();
            $this->code = 200;

        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 202;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], $this->code);
    }

    public function updateIdoStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_trans' => 'required|string',
            'ido' => 'required|in:1,0',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'metadata' => array(
                    'message' => errorValidasi($validator->errors()),
                    'code' => 202,
                ),
                'response' => $validator->errors(),
            ], 202);
        }
    
        try {
            $ppiIdo = PpiIdo::where('id_trans', $request->id_trans)->first();
            if ($ppiIdo) {
                $ppiIdo->ido = $request->ido;
                $ppiIdo->save();
    
                return response()->json([
                    'metadata' => array(
                        'message' => 'Status IDO berhasil diperbarui',
                        'code' => 200,
                    ),
                    'response' => $ppiIdo,
                ], 200);
            } else {
                return response()->json([
                    'metadata' => array(
                        'message' => 'Data tidak ditemukan',
                        'code' => 404,
                    ),
                    'response' => null,
                ], 404);
            }
        } catch (Exception $e) {
            return response()->json([
                'metadata' => array(
                    'message' => errorMessage($e->getMessage()),
                    'code' => 500,
                ),
                'response' => null,
            ], 500);
        }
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
        if($user->unit == 1 || $user->unit == 70||Auth::user()->group_id == 14||Auth::user()->group_id == 11){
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

    public function tableSejam(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $date = Carbon::createFromFormat('m-Y', $request->tgl);
        $month = $date->month;
        $year = $date->year;
        if( Auth::user()->unit==1||Auth::user()->unit=70||Auth::user()->group_id == 14||Auth::user()->group_id == 11){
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
        }
        else{
            $data = PpiTrnNilai::where('tindakan_nama', 'like', '%tajam%')
                        ->where('unit_id', Auth::user()->unit)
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

            ->addColumn('btn', function ($data) use ($request) {
                if(Auth::user()->unit == 1){
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm btn-edit">' .
                    '<i class="icofont icofont-ui-edit"></i>Edit' .
                    '</button>' .
                    '<a onclick="deleteData(\'' .$data->id. '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                    '</div>';
                        '</center>';
                }
                else{
                    $btn = '';
                }

                 return $btn;
            })

            ->rawColumns(['btn','unit_nama'])

            ->make(true);
    }

    public function tableIdo(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

       
        $data = [];
        $data = PpiIdo::all(); 

        return DataTables::of($data)
            ->addColumn('btn', function ($data)use ($request) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Pengisian IDO Pasien : ' . $data->nama_pasien . '"' .
                    ' data-post-id="' . $data->id_trans . '"' .
                    ' data-action-url="ppi/formIdo"' .
                    ' data-bs-target="#form-modal">' .
                    'Isi Control' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableExIdo(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $date = Carbon::createFromFormat('m-Y', $request->tgl);
        $month = $date->month;
        $year = $date->year;
        $data = [];
        $ppiIdo = PpiIdo::all()->pluck('id_trans')->toArray();

        if($request->jenis_ok=='OK')
        {
            $data = DB::connection('sqlsrv_bill')->select(DB::raw("
                        WITH CTE AS (
                            SELECT 
                                g.PRWIKD_PASIEN, 
                                k.FTNO_TRANSAKSI, 
                                m.FDFJBRGN,
                                l.FDTTGL_TRANSAKSI, 
                                l.UPDATERS, 
                                l.FDTNOMER,
                                ROW_NUMBER() OVER (PARTITION BY g.PRWIKD_PASIEN ORDER BY l.FDTTGL_TRANSAKSI) AS RowNum
                            FROM dbo.PASIENRAWATINAP AS g WITH (NOLOCK)
                            LEFT OUTER JOIN dbo.TRANSAKSIPASIENINAP AS k WITH (NOLOCK) 
                                ON g.PRWINO_TRANSAKSI = k.FTNO_TRANSAKSI
                            LEFT OUTER JOIN dbo.TRANSAKSIPASIENINAPD AS l WITH (NOLOCK) 
                                ON k.FTNO_TRANSAKSI = l.FDTNO_TRANSAKSI
                            LEFT OUTER JOIN dbo.FJINKOTAD AS m 
                                ON l.FDTNO_FAKTUR = m.FDFJBUKTI_ID
                            LEFT OUTER JOIN dbo.BARANG AS n 
                                ON m.FDFJBRG_ID = n.BARANGC
                            WHERE n.TTYPEC = 'SG036' AND MONTH(l.FDTTGL_TRANSAKSI) = ? AND YEAR(l.FDTTGL_TRANSAKSI) = ?
                        ), 
                        Aggregated AS (
                            SELECT 
                                PRWIKD_PASIEN, 
                                FTNO_TRANSAKSI,
                                FDTTGL_TRANSAKSI, 
                                UPDATERS, 
                                FDTNOMER,
                                STUFF(
                                    (SELECT ',' + CTE2.FDFJBRGN
                                    FROM CTE AS CTE2
                                    WHERE CTE2.PRWIKD_PASIEN = CTE1.PRWIKD_PASIEN
                                    FOR XML PATH(''), TYPE).value('.', 'NVARCHAR(MAX)'), 1, 1, '') AS FDFJBRGN
                            FROM CTE AS CTE1
                            WHERE RowNum = 1
                            GROUP BY PRWIKD_PASIEN, FTNO_TRANSAKSI, FDTTGL_TRANSAKSI, UPDATERS, FDTNOMER
                        )
                        SELECT
                            A.no_transaksi AS id_trans,
                            A.nama_pasien AS nama_pasien,
                            A.kd_pasien AS kd_pasien,
                            A.nama_dokter AS nama_dokter,
                            A.tanggal AS tanggal,
                            A.jam_mulai AS jam_mulai,
                            A.diagnosa AS diagnosa,
                            A.tindakan AS tindakan,
                            A.durasi AS durasi,
                            A.jam_akhir AS jam_akhir,
                            B.FTNO_TRANSAKSI AS FTNO_TRANSAKSI,
                            B.FDTTGL_TRANSAKSI AS FDTTGL_TRANSAKSI,
                            B.UPDATERS AS UPDATERS,
                            B.FDTNOMER AS FDTNOMER,
                            B.FDFJBRGN AS antibiotik
                        FROM (
                            SELECT 
                                dbo.OK_HASIL_OPERASI.OKHNo_Transaksi AS no_transaksi, 
                                dbo.PASIEN.NAMAPASIEN AS nama_pasien, 
                                dbo.PASIEN.KD_PASIEN AS kd_pasien, 
                                dbo.DOKTER.FMDDOKTERN AS nama_dokter, 
                                CONVERT(VARCHAR, dbo.OK_HASIL_OPERASI.OKHTgl_OP, 23) AS tanggal, 
                                CONVERT(VARCHAR, dbo.OK_HASIL_OPERASI.OKHTgl_OP, 8) AS jam_mulai, 
                                dbo.OK_HASIL_OPERASI.OKHDiagnosaPost AS diagnosa, 
                                dbo.OK_TINDAKAN_MEDIS.FMTOKTINDAKAN AS tindakan, 
                                dbo.OK_HASIL_OPERASI.OKHDurasi AS durasi, 
                                CONVERT(VARCHAR, DATEADD(minute, CAST(SUBSTRING(dbo.OK_HASIL_OPERASI.OKHDurasi, 1, 2) AS INT) * 60 + CAST(SUBSTRING(dbo.OK_HASIL_OPERASI.OKHDurasi, 4, 2) AS INT), dbo.OK_HASIL_OPERASI.OKHTgl_OP), 8) AS jam_akhir
                            FROM dbo.OK_HASIL_OPERASI 
                            INNER JOIN dbo.OK_JADWAL 
                                ON dbo.OK_HASIL_OPERASI.OKHNo_Transaksi = dbo.OK_JADWAL.FJOKNO_TRANSAKSI 
                            INNER JOIN dbo.PASIEN 
                                ON dbo.OK_JADWAL.FJOKKD_PASIEN = dbo.PASIEN.KD_PASIEN 
                            INNER JOIN dbo.DOKTER 
                                ON dbo.OK_HASIL_OPERASI.OKHDRBedahId = dbo.DOKTER.FMDDOKTER_ID 
                            INNER JOIN dbo.OK_TINDAKAN_MEDIS 
                                ON dbo.OK_JADWAL.FJOKKD_TINDAKAN = dbo.OK_TINDAKAN_MEDIS.FMTOKKD_TINDAKAN
                        ) AS A
                        INNER JOIN Aggregated AS B 
                            ON A.kd_pasien = B.PRWIKD_PASIEN
                    "), [$month, $year]);
        }
        else if($request->jenis_ok=='RJ'){
                    $data = DB::connection('sqlsrv_bill')->select(DB::raw("
                        SELECT *
                        FROM VW_IDOPOLI
                        WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?
                    "), [$month, $year]);
                    
        }
        else if($request->jenis_ok=='VK'){
            $data = DB::connection('sqlsrv_bill')->select(DB::raw("
            SELECT *
            FROM VW_IDOVK
            WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?
        "), [$month, $year]);
        }

       // return response()->json(['data' => $data]);

        return DataTables::of($data)
        ->addColumn('btn', function ($data) use ($request, $ppiIdo) {
                    $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">';
                    
                        if (!in_array($data->id_trans, $ppiIdo)) {
                            if ($request->jenis_ok == 'OK') {
                                $btn .= '<a onclick="insertExOk(\'' . $data->id_trans . '\')" class="btn btn-sm btn-success" title="Klik untuk Export"><center><i class="icofont icofont-exit"></i> Transfer</center></a>';
                            } else if ($request->jenis_ok == 'RJ') {
                                $btn .= '<a onclick="insertExRj(\'' . $data->id_trans . '\')" class="btn btn-sm btn-success" title="Klik untuk Export"><center><i class="icofont icofont-exit"></i> Transfer</center></a>';
                            } else if ($request->jenis_ok == 'VK') {
                                $btn .= '<a onclick="insertExVk(\'' . $data->id_trans . '\')" class="btn btn-sm btn-success" title="Klik untuk Export"><center><i class="icofont icofont-exit"></i> Transfer</center></a>';
                            }
                        }
                    
                    $btn .= '</div></center>';
                    return $btn;
                })
                ->rawColumns(['btn'])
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
                    ->join('pegawai', 'ppiTrnNilai.penanggung_jawab', '=', 'pegawai.id')
                    ->selectRaw('ppiTrnNilai.unit_id ,ppiTrnNilai.penanggung_jawab,ppiTrnNilai.tindakan_id,ppiTrnNilai.tanggal,ppiTrnNilai.jenis_pegawai_id,ppiTrnNilai.keterangan, ppiTrnNilai.tindakan_nama, pegawai.nama as penanggung_jawab_nama, SUM(ppiTrnNilai.nilai) as nilai')
                    ->groupBy('ppiTrnNilai.unit_id','ppiTrnNilai.penanggung_jawab','ppiTrnNilai.tindakan_id','ppiTrnNilai.tanggal', 'ppiTrnNilai.tindakan_nama', 'pegawai.nama','ppiTrnNilai.keterangan','ppiTrnNilai.jenis_pegawai_id')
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
                               '<button class="btn btn-danger btn-sm btn-delete-detail">' .
                                    'Hapus' .
                                '</button>' .
                               '</div>' .
                               '</center>';
                    }
                    
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

 

    public function tableDetailKontrol(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $table = PpiIdoKontrol::where('id_ido', $request->id)
            ->with(['PpiIdo'])
            ->select('*');
        
        return DataTables::of($table)
            ->addColumn('ket', function ($data) {
                $conditions = [
                    'demam' => $data->demam == 1 ? 'iya' : 'tidak',
                    'luka' => $data->luka == 1 ? 'tidak' : 'baik',
                    'pus' => $data->pus == 1 ? 'iya' : 'tidak',
                    'darah' => $data->darah == 1 ? 'iya' : 'tidak',
                    'bengkak' => $data->bengkak == 1 ? 'iya' : 'tidak',
                    'kemerahan' => $data->kemerahan == 1 ? 'iya' : 'tidak',
                    'jahitan' => $data->jahitan == 1 ? 'basah' : 'kering',
                ];
                
                $ket = implode(', ', array_map(
                    fn($key, $value) => "$key=$value",
                    array_keys($conditions),
                    $conditions
                ));
                
                return $ket;
            })
            ->addColumn('btn', function ($data) {
                return '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm btn-edit-detail">Edit</button>' .
                    '</div>' .
                    '</center>';
            })
            ->addColumn('image', function ($data) { 
                if (!empty($data->image)) {
                    $images = json_decode($data->image, true);
                    $imageHtml = '';
                    foreach ($images as $image) {
                        $url = asset("storage/ido/$image");
                        $imageHtml .= '<a href="#" data-bs-toggle="modal" data-title="View Gambar" data-post-id="' . $data->id . '" data-action-url="ppi/formGambarIdo" data-bs-target="#form-modal2">';
                        $imageHtml .= '<img src="' . $url . '" border="0" width="40" class="img-rounded" align="center" style="margin: 2px;" />';
                        $imageHtml .= '</a>';
                    }
                    return $imageHtml;
                } else {
                    $url = asset("storage/image/image-14.png");
                    return '<a href="#" data-bs-toggle="modal" data-title="View Gambar" data-post-id="' . $data->id . '" data-action-url="ppi/formGambarIdo" data-bs-target="#form-modal2">' .
                        '<img src="' . $url . '" border="0" width="40" class="img-rounded" align="center" style="margin: 2px;" />' .
                        '</a>';
                }
            })
            ->rawColumns(['btn', 'image'])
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



    public function barPpiSejam(Request $request)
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
                    dbo.ppiJenis.nama,
                    dbo.ppiTrnNilai.unit_id,
                    SUM(dbo.ppiTrnNilai.rata_rata) / COUNT(dbo.ppiTrnNilai.id) AS rata_rata
                FROM
                    dbo.ppiTrnNilai
                INNER JOIN dbo.barang_unit ON dbo.ppiTrnNilai.unit_id = dbo.barang_unit.id
                INNER JOIN dbo.ppiJenis ON dbo.ppiTrnNilai.jenis_id = dbo.ppiJenis.id
                WHERE
                    dbo.ppiTrnNilai.tindakan_nama LIKE '%tajam%'
                    AND dbo.ppiTrnNilai.unit_id = ?
                    AND MONTH(dbo.ppiTrnNilai.tanggal) = ?
                    AND YEAR(dbo.ppiTrnNilai.tanggal) = ?
                GROUP BY
                    DAY(dbo.ppiTrnNilai.tanggal),
                    MONTH(dbo.ppiTrnNilai.tanggal),
                    YEAR(dbo.ppiTrnNilai.tanggal),
                    dbo.ppiJenis.nama,
                    dbo.ppiTrnNilai.unit_id
            ", [$unitId, $date->month, $date->year]);

            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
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

    public function updateAntibiotik(Request $request)
    {
        $id_trans = $request->input('id_trans');
        $antibiotik = $request->input('antibiotik');

        // Perbaiki query untuk menggunakan id_trans
        $record = PpiIdo::where('id_trans', $id_trans)->first();
        if ($record) {
            $record->antibiotik = $antibiotik;
            $record->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }

    public function updateKlasifikasiLuka(Request $request)
    {
        $id_trans = $request->input('id_trans');
        $klasifikasiluka = $request->input('klasifikasiluka');

        // Perbaiki query untuk menggunakan id_trans
        $record = PpiIdo::where('id_trans', $id_trans)->first();
        if ($record) {
            $record->klasifikasiluka = $klasifikasiluka;
            $record->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }

    protected function uploadImage($id, $request)
    {
    //    dd($request->file('image'));
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file->isValid()) {
                $filename = 'Benjam-' . $id . '.' . $file->getClientOriginalExtension();
                $path = public_path('storage/bendaTajam');
                $file->move($path, $filename);
                if (file_exists($path . '/' . $filename)) {
                    PpiTrnNilai::where('id', $id)->update([
                        'image' => $filename,
                    ]);
                } else {
                    Log::error("Gagal memindahkan file ke path: $path/$filename");
                }
            } else {
                Log::error("File yang diunggah tidak valid.");
            }
        } else {
            Log::error("Tidak ada file gambar yang diunggah.");
        }
    }

    protected function uploadImageIdo($id, $request)
    {
        if ($request->hasFile('image')) {
            $filePaths = [];
            foreach ($request->file('image') as $index => $file) {
                if ($file->isValid()) {
                    $filename = 'ido-' . $id . '-' . ($index + 1) . '.' . $file->getClientOriginalExtension();
                    $path = public_path('storage/ido');
                    $file->move($path, $filename);
                    $filePaths[] = $filename;
                }
            }
            if (!empty($filePaths)) {
                PpiIdoKontrol::where('id', $id)->update([
                    'image' => json_encode($filePaths),
                ]);
            } else {
                Log::error("Tidak ada file gambar yang valid.");
            }
        } else {
            Log::error("Tidak ada file gambar yang diunggah.");
        }
    }

    
    public function deleteDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        }

        try {
            //dd($request->tindakan_id,$request->unit_id,$request->tanggal,$request->penanggung_jawab);
            // Retrieve the indikator record(s)
            $indikator = PpiTrnNilai::where('tindakan_id', '=', $request->tindakan_id)
                                    ->where('unit_id', '=', $request->unit_id)
                                    ->where('tanggal', '=', $request->tanggal)
                                    ->where('penanggung_jawab', '=', $request->penanggung_jawab)
                                    ->get();  

            if ($indikator->isEmpty()) {
                return response()->json([
                    'metadata' => [
                        'message' => 'Data tidak ditemukan.',
                        'code' => 404,
                    ]
                ]);
            }

            foreach ($indikator as $item) {
                $kode_id = $item->kode_id;
                ppiTrnNilaiDetail::where('kode_id', '=', $kode_id)->delete();
                $item->delete();
            }

            return response()->json([
                'metadata' => [
                    'message' => 'Data berhasil dihapus.',
                    'code' => 200,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'metadata' => [
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                    'code' => 500,
                ]
            ]);
        }
    }

    


    


    
}

    
