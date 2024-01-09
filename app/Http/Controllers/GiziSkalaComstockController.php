<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\GiziComstock;
use App\Models\RE_ERM_REQ_GIZI;
use App\Models\RE_ERM_REQ_GIZI_STATUS;
use App\Models\GiziBahanInput;
use App\Models\BarangSatuan;

use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class GiziSkalaComstockController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $pembayaran;

    public function __construct()
    {
        $this->middleware('auth');
        $this->pembayaran = [
            'Jatuh Tempo',
            'Cash',
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)->first();
        if($group->id == 13 || $group->id == 1 ||$group->id == 8){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        

        return view('gizi.skala-gizi-comstock.index', [
            'validasi'              => $validasi,
            'pembayaran'            => $this->pembayaran,
            'satuan'                => BarangSatuan::all(),
            'url'                  => url('/gizi-skala-comstock/insertData'),

        ]);
    }


    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziComstock::where('id', $request->id)->first();
        return view('gizi.skala-gizi-comstock.form', [
            'url' => url('/gizi-skala-comstock/updateComstock'),
            'data' => $data,
            //'waktumakan'        =>
            'editdata' => 1,
        ]);
    }


    public function formValidasi(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $data = GiziBahanInput::where('validasi', '=', 0)->get();
            return view('gizi.skala-gizi-comstock.validasi', [
                'url' => url('/gizi-skala-comstock/validasiData'),
        ]);
    }

    public function listGiziStok(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizi.skala-gizi-comstock.formListGiziStok', [
            'url' => url('/gizi-skala-comstock/validasiData'),
        ]);
        // return view('gizi.skala-gizi-comstock.formListGiziStok');
    }


    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'gizibahan_sub_id'          => 'required',
                'pembayaran'                => 'required',
                'qty'                       => 'required',
                'satuan_id'                 => 'required',
                'harga'                     => 'required',
                'supplier_id'               => 'required',
                'tgl_beli'                  => 'required',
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
           
            //dd($request->tgl_beli);
            if ($request->id) 
            {
               // dd($request->tgl_beli);
                $tgl_beli1 = $request->tgl_beli;
                    $parts = explode('-', $tgl_beli1);
                    if (count($parts) === 3) {
                        $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                        $tgl = date_create_from_format('Y-d-m', $formattedTgl); // Corrected format here
                        if ($tgl !== false) {
                            $formattedTglForDatabase = $tgl->format('Y-m-d');
                            // Your code when the date is successfully created
                        } else {
                            // Handle the case when the date creation fails
                            $tgl = $request->tgl_beli; // or provide a default value
                        }
                    } else {
                        $tgl = $request->tgl_beli;
                    }
                
                // Now $tgl should be in the format 'Y-m-d' and can be used in your database queries.
                
                $total=($request->harga)*($request->qty);
                    $this->response = GiziBahanInput::where('id', '=', $request->id)->update([
                        'qty'                   => $request->qty,
                        'qty_sisa'              => $request->qty,
                        'nama'                  => $request->nama,               
                        'gizibahan_id'          => $request->gizibahan_id,
                        'gizibahan_sub_id'      => $request->gizibahan_sub_id,
                        'supplier_id'           => $request->supplier_id,
                        'pembayaran'            => $request->pembayaran,
                        'satuan'                => $request->satuan_id,
                        'harga'                 => $request->harga,
                        'total_harga'           => $total,
                        'keterangan'            =>$request->keterangan,
                        'tgl_beli'              => $tgl,
                        'updated_by'            => Auth::user()->username,
                    ]);

                $cek  =GiziComstock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->first();
                    $stockBlm = (($cek->stock_blmValidasi + $request->qty)-$request->qtylama);
                    $this->response = GiziComstock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->update([
                        'stock_blmValidasi'        => $stockBlm,
                        'updated_by'               => Auth::user()->username, 
                    ]);
            } 
                    else {
            
                $tgl_beli1 = $request->tgl_beli;
                $parts = explode('-', $tgl_beli1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                $total=($request->harga)*($request->qty);


                $this->response = GiziBahanInput::create([
                    'no_trans'                  => CodeGenerator::generateKodeBahanGizi(),
                    'gizibahan_sub_id'          => $request->gizibahan_sub_id,               
                    'gizibahan_id'              => $request->gizibahan_id,
                    'nama'                      => $request->nama,
                    'qty'                       => $request->qty,
                    'qty_sisa'                  => $request->qty,
                    'satuan'                    => $request->satuan_id,
                    'harga'                     => $request->harga,
                    'total_harga'               => $total,
                    'tgl_beli'                  => $tgl,
                    'pembayaran'                => $request->pembayaran,
                    'keterangan'                => $request->keterangan,
                    'validasi'                  => 0,
                    'supplier_id'               =>$request->supplier_id,
                    'created_by'                => Auth::user()->username,
                ]);   
                    $cek  =GiziComstock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->first();
                    if(!$cek){
                        $this->response = GiziComstock::create([
                            'gizibahan_sub_id'          => $request->gizibahan_sub_id,
                            'gizibahan_id'              => $request->gizibahan_id,
                            'nama'                      => $request->nama,
                            //'stock_masuk'               => $request->qty,
                            'stock_blmValidasi'         => $request->qty,
                            'created_by'                => Auth::user()->username,
                            'satuan_id'                 => $request->satuan_id,
                        ]);
                    }
                    else
                    {  
                            $stockBlm = ($cek->stock_blmValidasi + $request->qty);
                        
                        $this->response = GiziComstock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->update([
                            'stock_blmValidasi'       => $stockBlm,
                            'updated_by'               => Auth::user()->username,
                        ]);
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
           
       

            $cek = GiziComstock::where('gizibahan_sub_id', '=', $request->id2)
                            ->first();
                            //dd($request->qty);

           if($cek->stock_masuk=0){
            $this->response = GiziBahanInput::where('id', '=', $request->id)->delete();
            $this->response = GiziComstock::where('gizibahan_sub_id', '=', $request->id2)->delete();
           }
           else{
           
            $stockBlm = ($cek->stock_blmValidasi - $request->qty);
           // dd($stockBlm);
                    $this->response = GiziComstock::where('gizibahan_sub_id', '=', $request->id2)->update([
                        'stock_blmValidasi'        => $stockBlm,
                        'updated_by'               => Auth::user()->username,
                    ]);

           }
          
            $this->response = GiziBahanInput::where('id', '=', $request->id)->delete();
            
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

    public function exportData(Request $request)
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
           

            $cek = DB::connection('sqlsrv_ri')
            ->table('RE_ERM_REQ_GIZI')
            ->join('KSHSEMARANG.dbo.PASIEN', 'RE_ERM_REQ_GIZI.KD_PASIEN', '=', 'KSHSEMARANG.dbo.PASIEN.KD_PASIEN')
            ->select(
                'RE_ERM_REQ_GIZI.PASIEN',
                'RE_ERM_REQ_GIZI.TRANS',
                'RE_ERM_REQ_GIZI.ORDER_ID',
                
                'RE_ERM_REQ_GIZI.STATUS',
                'RE_ERM_REQ_GIZI.TANGGAL_PERMINTAAN',
                'RE_ERM_REQ_GIZI.RUANG_ID',
                'RE_ERM_REQ_GIZI.DETAIL',
                DB::raw("CASE WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 1 THEN 'BH Cincang' 
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 2 THEN 'Bubur Halus' 
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 3 THEN 'Bubur Saring' 
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 4 THEN 'BUSUI'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 5 THEN 'Cair Susu'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 6 THEN 'Cair Tidak Susu'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 7 THEN 'Cincang'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 8 THEN 'Kentang Kukus'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 9 THEN 'Lunak'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 10 THEN 'Lunak Cincang'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 11 THEN 'MP-ASI'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 12 THEN 'Nasi'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 13 THEN 'Nasi Tim'
                            ELSE '-' END AS BENTUK_DIET"),
                DB::raw("CASE WHEN RE_ERM_REQ_GIZI.WAKTU_MAKAN = 1 THEN 'Pagi' 
                            WHEN RE_ERM_REQ_GIZI.WAKTU_MAKAN = 2 THEN 'Siang' 
                            WHEN RE_ERM_REQ_GIZI.WAKTU_MAKAN = 3 THEN 'Malam' 
                            ELSE '-' END AS WAKTU_MAKAN"),
                DB::raw("CASE WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 1 THEN 'Busui' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 2 THEN 'DM' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 3 THEN 'Hepar' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 4 THEN 'Jantung' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 5 THEN 'Lambung'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 6 THEN 'Nasi untuk Keluarga' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 7 THEN 'Rendah Garam'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 8 THEN 'Rendah Lemak' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 9 THEN 'Rendah Protein'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 10 THEN 'Rendah Purin'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 11 THEN 'Rendah Serat'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 12 THEN 'Tinggi Protein'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 13 THEN 'Tinggi Serat'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 14 THEN 'TKTP'
                            ELSE '-' END AS JENIS_DIET"),
                'RE_ERM_REQ_GIZI.KD_PASIEN',
                'RE_ERM_REQ_GIZI.KODE_ASAL',
                'KSHSEMARANG.dbo.PASIEN.TGL_LAHIR',
                DB::raw("CASE WHEN KSHSEMARANG.dbo.PASIEN.JENIS_KELAMIN = 1 THEN 'Laki-Laki' 
                            WHEN KSHSEMARANG.dbo.PASIEN.JENIS_KELAMIN = 2 THEN 'Perempuan' 
                            ELSE '-' END AS JENIS_KELAMIN")
            )
            ->where('RE_ERM_REQ_GIZI.KODE_ASAL', '=', $request->id)
                            ->first();
                            //dd($request->qty);

           
          
            $this->response = GiziComstock::create([
                    'kd_pasien'             =>$cek->KD_PASIEN
                    ,'kd_asal'              =>$cek->KODE_ASAL
                    ,'pasien'               =>$cek->PASIEN
                    ,'jenis_kelamin'        =>$cek->JENIS_KELAMIN
                    ,'tgl_lahir'            =>$cek->TGL_LAHIR
                    ,'tgl_permintaan'       =>$cek->TANGGAL_PERMINTAAN
                    ,'ruang_id'             =>$cek->RUANG_ID
                    ,'bentuk_diet'          =>$cek->BENTUK_DIET
                    ,'jenis_diet'           =>$cek->JENIS_DIET
                    ,'waktu_makan'          =>$cek->WAKTU_MAKAN
                    ,'detail'               =>$cek->DETAIL
                    ,'created_by'           => Auth::user()->username,
                            ]); 
            $this->response = RE_ERM_REQ_GIZI::where('KODE_ASAL', '=', $request->id)->update([
                    'STATUS'                   => 4,
                            ]);
            $this->response = RE_ERM_REQ_GIZI_STATUS::create([
                    'TRANS'                 =>$cek->TRANS
                    ,'KODE_ASAL'            =>$cek->KODE_ASAL
                    ,'ORDER_ID'             =>$cek->ORDER_ID+1
                    ,'STATUS'               =>4
                    ,'DETAIL'               =>'sudah di export'
                    ,'CREATED'              =>now()
                    ,'CREATED_BY'           =>Auth::user()->name
                    ,'detail'               =>$cek->DETAIL
                    ,'created_by'           => Auth::user()->username,
                            ]); 
            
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

    public function exportDataHarian(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
           
            DB::beginTransaction();
           

            $data = DB::connection('sqlsrv_ri')
            ->table('RE_ERM_REQ_GIZI')
            ->where('RE_ERM_REQ_GIZI.STATUS', '=', 3)
            ->join('KSHSEMARANG.dbo.PASIEN', 'RE_ERM_REQ_GIZI.KD_PASIEN', '=', 'KSHSEMARANG.dbo.PASIEN.KD_PASIEN')
            ->select(
                'RE_ERM_REQ_GIZI.PASIEN',
                'RE_ERM_REQ_GIZI.TRANS',
                'RE_ERM_REQ_GIZI.ORDER_ID',
                
                'RE_ERM_REQ_GIZI.STATUS',
                'RE_ERM_REQ_GIZI.TANGGAL_PERMINTAAN',
                'RE_ERM_REQ_GIZI.RUANG_ID',
                'RE_ERM_REQ_GIZI.DETAIL',
                DB::raw("CASE WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 1 THEN 'BH Cincang' 
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 2 THEN 'Bubur Halus' 
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 3 THEN 'Bubur Saring' 
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 4 THEN 'BUSUI'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 5 THEN 'Cair Susu'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 6 THEN 'Cair Tidak Susu'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 7 THEN 'Cincang'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 8 THEN 'Kentang Kukus'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 9 THEN 'Lunak'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 10 THEN 'Lunak Cincang'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 11 THEN 'MP-ASI'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 12 THEN 'Nasi'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 13 THEN 'Nasi Tim'
                            ELSE '-' END AS BENTUK_DIET"),
                DB::raw("CASE WHEN RE_ERM_REQ_GIZI.WAKTU_MAKAN = 1 THEN 'Pagi' 
                            WHEN RE_ERM_REQ_GIZI.WAKTU_MAKAN = 2 THEN 'Siang' 
                            WHEN RE_ERM_REQ_GIZI.WAKTU_MAKAN = 3 THEN 'Malam' 
                            ELSE '-' END AS WAKTU_MAKAN"),
                DB::raw("CASE WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 1 THEN 'Busui' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 2 THEN 'DM' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 3 THEN 'Hepar' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 4 THEN 'Jantung' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 5 THEN 'Lambung'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 6 THEN 'Nasi untuk Keluarga' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 7 THEN 'Rendah Garam'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 8 THEN 'Rendah Lemak' 
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 9 THEN 'Rendah Protein'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 10 THEN 'Rendah Purin'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 11 THEN 'Rendah Serat'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 12 THEN 'Tinggi Protein'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 13 THEN 'Tinggi Serat'
                            WHEN RE_ERM_REQ_GIZI.JENIS_DIET = 14 THEN 'TKTP'
                            ELSE '-' END AS JENIS_DIET"),
                'RE_ERM_REQ_GIZI.KD_PASIEN',
                'RE_ERM_REQ_GIZI.KODE_ASAL',
                'KSHSEMARANG.dbo.PASIEN.TGL_LAHIR',
                DB::raw("CASE WHEN KSHSEMARANG.dbo.PASIEN.JENIS_KELAMIN = 1 THEN 'Laki-Laki' 
                            WHEN KSHSEMARANG.dbo.PASIEN.JENIS_KELAMIN = 2 THEN 'Perempuan' 
                            ELSE '-' END AS JENIS_KELAMIN")
            )
            ->whereDate('RE_ERM_REQ_GIZI.TANGGAL_PERMINTAAN', '=', now()->toDateString())
            // ->where('RE_ERM_REQ_GIZI.TANGGAL_PERMINTAAN', '=', now()->toDateString())
                            ->get();
                            //dd($request->qty);
                // if ($data->count() > 0) {
                //     foreach ($data as $cek) {
            
                //         $this->response = GiziComstock::create([
                //                 'kd_pasien'             =>$cek->KD_PASIEN
                //                 ,'kd_asal'              =>$cek->KODE_ASAL
                //                 ,'pasien'               =>$cek->PASIEN
                //                 ,'jenis_kelamin'        =>$cek->JENIS_KELAMIN
                //                 ,'tgl_lahir'            =>$cek->TGL_LAHIR
                //                 ,'tgl_permintaan'       =>$cek->TANGGAL_PERMINTAAN
                //                 ,'ruang_id'             =>$cek->RUANG_ID
                //                 ,'bentuk_diet'          =>$cek->BENTUK_DIET
                //                 ,'jenis_diet'           =>$cek->JENIS_DIET
                //                 ,'waktu_makan'          =>$cek->WAKTU_MAKAN
                //                 ,'detail'               =>$cek->DETAIL
                //                 ,'created_by'           => Auth::user()->username,
                //                         ]); 
                //         $this->response = RE_ERM_REQ_GIZI::whereDate('TANGGAL_PERMINTAAN', '=', now()->toDateString())
                //                                             ->where('STATUS', '=', 3) 
                //                                             ->update([
                //                 'STATUS'                   => 4,
                //                         ]);
                //         $this->response = RE_ERM_REQ_GIZI_STATUS::create([
                //                 'TRANS'                 =>$cek->TRANS
                //                 ,'KODE_ASAL'            =>$cek->KODE_ASAL
                //                 ,'ORDER_ID'             =>3
                //                 ,'STATUS'               =>4
                //                 ,'DETAIL'               =>'sudah di export'
                //                 ,'CREATED'              =>now()
                //                 ,'CREATED_BY'           =>Auth::user()->name
                //                 ,'detail'               =>$cek->DETAIL
                //                 ,'created_by'           => Auth::user()->username,
                //                         ]);
                //     }
                //     $this->message = "Data berhasil export";
                // } else {
                //         $this->message = "Tidak ada data untuk diekspor hari ini.";
                // }
                if ($data->count() > 0) {
                    foreach ($data as $cek) {

                        // Update RE_ERM_REQ_GIZI record
                        RE_ERM_REQ_GIZI::whereBetween(DB::raw('CONVERT(date, TANGGAL_PERMINTAAN)'), [
                            now()->startOfDay()->format('Y-m-d H:i:s'),
                            now()->endOfDay()->format('Y-m-d H:i:s'),
                        ])
                        ->where('STATUS', '=', 3)
                        ->where('KODE_ASAL', '=', $cek->KODE_ASAL)
                        ->update([
                            'STATUS' => 4,
                        ]);

                        // Create GiziComstock record
                        GiziComstock::create([
                            'kd_pasien'     => $cek->KD_PASIEN,
                            'kd_asal'      => $cek->KODE_ASAL,
                            'pasien'       => $cek->PASIEN,
                            'jenis_kelamin'=> $cek->JENIS_KELAMIN,
                            'tgl_lahir'    => $cek->TGL_LAHIR,
                            'tgl_permintaan'=> $cek->TANGGAL_PERMINTAAN,
                            'ruang_id'     => $cek->RUANG_ID,
                            'bentuk_diet'  => $cek->BENTUK_DIET,
                            'jenis_diet'   => $cek->JENIS_DIET,
                            'waktu_makan'  => $cek->WAKTU_MAKAN,
                            'detail'       => $cek->DETAIL,
                            'created_by'   => Auth::user()->username,
                        ]);
                
                        
                        
                
                        // Create RE_ERM_REQ_GIZI_STATUS record
                        RE_ERM_REQ_GIZI_STATUS::create([
                            'TRANS'         => $cek->TRANS,
                            'KODE_ASAL'     => $cek->KODE_ASAL,
                            'ORDER_ID'      => 3,
                            'STATUS'        => 4,
                            'DETAIL'        => 'sudah di export',
                            'CREATED'       => now(),
                            'CREATED_BY'    => Auth::user()->name,
                            'detail'        => $cek->DETAIL,
                            'created_by'    => Auth::user()->username,
                        ]);
                    }
                    $this->message = "Data berhasil export";
                } else {
                    $this->message = "Tidak ada data untuk diekspor hari ini.";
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

    public function updateComstock(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'pokok'     => 'required',
                'hewani'    => 'required',
                'nabati'    => 'required',
                'sayur'     => 'required',
                'id_asal'   => 'required',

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


           
            $this->response = GiziComstock::where('kd_asal', '=', $request->id_asal)->update([
                'sisa_pokok'            => $request->pokok,
                'sisa_hewani'           => $request->hewani ,
                'sisa_nabati'           => $request->nabati ,
                'sisa_sayur'            => $request->sayur ,
                'status'                => 1 ,
                'comstock_by'           => Auth::user()->name ,
                'comstock_at'           => now(),
                'updated_by'            => Auth::user()->username,
            ]);


            $this->message = "Data berhasil disimpan";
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

        $data = GiziComstock::selectRaw('*') 
                        ->where ('comstock_by',NULL)
                        ;
              
        
        return DataTables::of($data) 

        ->addColumn('status', function ($data) {
            if($data->validasi == 0){
                $status = '<center>' .
                            '<td>Belum di validasi K.Unit</td>'.
                         '</center>';  
            }
            else if($data->validasi == 1){
                $status = '<center>' .
                            '<td>Sudah Validasi</td>'.
                        '</center>';
            }
            return $status;
            
        })


            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="gizi-skala-comstock/formEdit/"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                '</div>';
                    '</center>';


                    
                return $btn;
            })
            ->rawColumns(['image','status','btn'])

            ->make(true);
    }

    public function tableExport(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
       
            $data = DB::connection('sqlsrv_ri')
            ->table('RE_ERM_REQ_GIZI')
            ->join('KSHSEMARANG.dbo.PASIEN', 'RE_ERM_REQ_GIZI.KD_PASIEN', '=', 'KSHSEMARANG.dbo.PASIEN.KD_PASIEN')
            ->where('RE_ERM_REQ_GIZI.STATUS', '=', 3)
            ->select(
                'RE_ERM_REQ_GIZI.PASIEN',
                'RE_ERM_REQ_GIZI.STATUS',
                'RE_ERM_REQ_GIZI.KODE_ASAL',
                'RE_ERM_REQ_GIZI.TANGGAL_PERMINTAAN',
                DB::raw("CASE WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 1 THEN 'BH Cincang' 
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 2 THEN 'Bubur Halus' 
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 3 THEN 'Bubur Saring' 
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 4 THEN 'BUSUI'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 5 THEN 'Cair Susu'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 6 THEN 'Cair Tidak Susu'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 7 THEN 'Cincang'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 8 THEN 'Kentang Kukus'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 9 THEN 'Lunak'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 10 THEN 'Lunak Cincang'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 11 THEN 'MP-ASI'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 12 THEN 'Nasi'
                            WHEN RE_ERM_REQ_GIZI.BENTUK_DIET = 13 THEN 'Nasi Tim'
                            ELSE '-' END AS BENTUK_DIET"),
                DB::raw("CASE WHEN RE_ERM_REQ_GIZI.WAKTU_MAKAN = 1 THEN 'Pagi' 
                            WHEN RE_ERM_REQ_GIZI.WAKTU_MAKAN = 2 THEN 'Siang' 
                            WHEN RE_ERM_REQ_GIZI.WAKTU_MAKAN = 3 THEN 'Malam' 
                            ELSE 'Unknown' END AS WAKTU_MAKAN"),
                'RE_ERM_REQ_GIZI.KD_PASIEN',
                'RE_ERM_REQ_GIZI.KODE_ASAL',
                'KSHSEMARANG.dbo.PASIEN.TGL_LAHIR',
                DB::raw("CASE WHEN KSHSEMARANG.dbo.PASIEN.JENIS_KELAMIN = 1 THEN 'Laki-Laki' 
                            WHEN KSHSEMARANG.dbo.PASIEN.JENIS_KELAMIN = 2 THEN 'Perempuan' 
                            ELSE 'Unknown' END AS JENIS_KELAMIN")
            )
            
            // ->whereRaw(" RE_ERM_REQ_GIZI.TANGGAL_PERMINTAAN BETWEEN '". dateconvert($request->tgl_mulai) ."' AND '". dateconvert($request->tgl_selesai) ."'")
            // ->whereRaw("RE_ERM_REQ_GIZI.WAKTU_MAKAN IN ($request->waktu_makan)") 
            ->get();
        
        
        return DataTables::of($data) 

        

            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .   
                '<a onclick="exportData(\'' . $data->KODE_ASAL . '\');" style="color:white;" class="btn btn-success"><center><i class="icofont icofont-exit"></i>Export data</center></a>' .
                '</div>';
                    '</center>';


                    
                return $btn;
            })
            ->rawColumns(['btn'])

            ->make(true);
    }

   

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
             
        }

       
        $data = GiziBahanInput::where('validasi', '=', 0)
                ->with(['jenis', 'stok', 'satuan'])
                ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->id . '\',\''.$data->gizibahan_sub_id.'\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i> Validasi</center></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

   


}
