<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\LinenStock;
use App\Models\LinenMusgan;
use App\Models\LinenBeritaMusnah;
use App\Models\BarangSatuan;
use App\Models\BarangUnit;
use App\Models\Manager;
use Carbon\Carbon;
use App\Models\Groups;
use App\Models\linenStockUnit;
use Exception;
use PHPUnit\Framework\Constraint\IsNull;
use Session;
use Yajra\DataTables\DataTables;
use Mpdf\Mpdf; 

class LinenMusganController extends Controller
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
        if($group->id == 13 || $group->id == 1 || $group->id == 8 ){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        

        return view('linen.musgan.index', [
            'validasi'              => $validasi,
            'pembayaran'            => $this->pembayaran,
            'satuan'                => BarangSatuan::all(),
            'url'                  => url('/linen-musgan/insertData'),

        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        if(Auth::user()->unit == 1 || Auth::user()->unit == 36 ){ 
            $unit_id = 36;
        }
        else{
            $unit_id = 0;
        }

        $data = LinenBeritaMusnah::where('id', $request->id)->first();
        return view('linen.musgan.form', [
            'url'                   => url('/linen-musgan/insertData'),
            'data'                  => $data,
            'id'                    => $request->id,
            'unit_id'               => $unit_id
        ]);
    }

    public function formAddNota(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $noBerita = CodeGenerator::generateNoBeritaLinen();
        return view('linen.musgan.formNota', [
            'manager'               =>Manager::where('manager', 'Umum')
                                                ->where('is_active', 1)
                                                ->first(),
            'url'                   => url('/linen-musgan/insertDataNota'),
            'noBerita'              => $noBerita,
            
        ]);
    }

    public function formAddNotaGanti(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $noBerita = CodeGenerator::generateNoBeritaLinen();
        return view('linen.musgan.formNota', [
            'manager'               =>Manager::where('manager', 'Umum')
                                                ->where('is_active', 1)
                                                ->first(),
            'url'                   => url('/linen-musgan/insertDataNotaGanti'),
            'noBerita'              => $noBerita,
            
        ]);
    }

    public function formAddPenggantian(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user(); 
        $unit = $user->unit == 1 ? BarangUnit::all() : $user->unit;
        

        $data = LinenBeritaMusnah::where('id', $request->id)->first();
        return view('linen.musgan.formGanti', [
            'url'                   => url('/linen-musgan/insertDataGanti'),
            'data'                  => $data,
            'id'                    => $request->id,
            'unit'                  => $unit
        ]);

    }


    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LinenMusgan::where('id', $request->id)->first();
        return view('linen.musgan.form', [
            'url' => url('/linen-musgan/updateData'),
            'data' => $data,
        ]);
    }


    public function formDetail(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LinenBeritaMusnah::where('id', $request->id)->first();
        return view('linen.musgan.detail', [
            'data' => $data,
            'id' => $request->id,
        ]);
    }

    public function formGambar(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LinenMusgan::where('id', $request->id)->first();
        
    
        return view('linen.musgan.formGambar', [
            
            'data' => $data,
        ]);
    }

    
    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'NmBahan'                    => 'required',
                'qty'                        => 'required',
                'ukuran'                     => 'required',
                'totalHrg'                   => 'required',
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
           
           
                $tgl_keluar1 = $request->tgl_keluar;
                $parts = explode('-', $tgl_keluar1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
               

            $cek  =LinenStock::where('jenis_sub_id', '=', $request->jenis_sub_id)->first();
            $cekInput  =linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id)
                                        ->where('unit_id', '=', $request->unit_id)
                                        ->first();
                                       // dd($request->id);
                $this->response = LinenMusgan::create([
                    'no_trans'                  => $request->id,
                    'no_berita'                 => $request->no_berita, 
                    'jenis_nama_sub'            => $request->jenis_nama_sub, 
                    'jenis_sub_id'              =>$request->jenis_sub_id,     
                    'jenis_id'                  => $request->jenis_id,
                    'nama'                      => $request->nama,
                    'qty'                       => $request->qty,
                    'status'                    =>0,
                    'ukuran'                    => $request->ukuran,
                    'total_harga'               => $request->totalHrg,
                    'tgl_musnah'                => $tgl,
                    'keterangan'                => $request->keterangan,
                    'unit_id'                   => $request->unit_id,
                    'created_by'                => Auth::user()->username,
                ]);   
                    
                            $stocksisa = ($cek->stock - $request->qty);
                            $stockkeluar=($cek->stock_rusak + $request->qty);
                            $qty_sisa=($cekInput->qty - $request->qty );
                            
                        
                        $this->response = LinenStock::where('jenis_sub_id', '=', $request->jenis_sub_id)->update([
                            'stock'                    => $stocksisa,
                            'stock_rusak'              => $stockkeluar,
                            'updated_by'               => Auth::user()->username,
                        ]);
                        $this->response = linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id)
                                                        ->where('unit_id', '=', $request->unit_id)
                                                            ->update([
                            'qty'                 => $qty_sisa,
                            'updated_by'               => Auth::user()->username,
                        ]);
                    
                $this->message = "Data berhasil disimpan";
            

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
    public function insertDataGanti(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'NmBahan'                    => 'required',
                'qty'                        => 'required',
                'ukuran'                     => 'required',
                'totalHrg'                   => 'required',
            ]);

            $stock = $request->stock; 
            $qty = $request->qty;     
        
            $validator->after(function ($validator) use ($stock, $qty) {
                if ($qty > $stock) {
                    $validator->errors()->add('qty', 'Jumlah yang di input melebihi stok yang tersedia!');
                }
            });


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
           
           
                $tgl_keluar1 = $request->tgl_keluar;
                $parts = explode('-', $tgl_keluar1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
               

            $cek  =LinenStock::where('jenis_sub_id', '=', $request->jenis_sub_id)->first();
            $cekInput  =linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id)
                                        ->where('unit_id', '=', $request->unit_id)
                                        ->first();
                                       // dd($request->id);
                $this->response = LinenMusgan::create([
                    'no_trans'                  => $request->id,
                    'no_berita'                 => $request->no_berita, 
                    'jenis_nama_sub'            => $request->jenis_nama_sub, 
                    'jenis_sub_id'              =>$request->jenis_sub_id,     
                    'jenis_id'                  => $request->jenis_id,
                    'nama'                      => $request->nama,
                    'qty'                       => $request->qty,
                    'status'                    => 1,
                    'ukuran'                    => $request->ukuran,
                    'total_harga'               => $request->totalHrg,
                    'tgl_musnah'                => $tgl,
                    'keterangan'                => $request->keterangan,
                    'unit_id'                   => $request->unit_id,
                    'created_by'                => Auth::user()->username,
                ]);   
                $this->uploadImage($this->response->id, $request);
                    
                            $stocksisa = ($cek->stock - $request->qty);
                            $stockkeluar=($cek->stock_rusak + $request->qty);
                            $qty_sisa=($cekInput->qty - $request->qty );
                            
                        
                        $this->response = LinenStock::where('jenis_sub_id', '=', $request->jenis_sub_id)->update([
                            'stock'                    => $stocksisa,
                            'stock_rusak'              => $stockkeluar,
                            'updated_by'               => Auth::user()->username,
                        ]);
                        $this->response = linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id)
                                                        ->where('unit_id', '=', $request->unit_id)
                                                            ->update([
                            'qty'                 => $qty_sisa,
                            'updated_by'               => Auth::user()->username,
                        ]);
                    
                $this->message = "Data berhasil disimpan";
            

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

    public function insertDataNota(Request $request)
    { 
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'no_berita'                     => 'required',
                'koor_linen'                    => 'required',
                'pj_unit'                       => 'required',
                'manager'                       => 'required',
                'tgl_berita'                    => 'required',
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
           
        //    dd($request->status);
                $tgl_keluar1 = $request->tgl_berita;
                $parts = explode('-', $tgl_keluar1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
               

                $this->response = LinenBeritaMusnah::create([
                    'no_berita'                 => $request->no_berita,                
                    'koor_linen'                => $request->koor_linen,
                    'manager'                   => $request->manager,
                    'pj_unit'                   => $request->pj_unit,
                    'tgl_berita'                => $tgl,
                    'validasi_by'               => Auth::user()->username,
                    'keterangan'                => $request->keterangan,
                    'validasi'                  => 0,
                    'status'                    => 0,
                    'unit_id'                   =>Auth::user()->unit,
                    'created_by'                => Auth::user()->username,
                ]);   
                    
                          
                    
                $this->message = "Data berhasil disimpan";
            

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

    public function insertDataNotaGanti(Request $request)
    { 
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'no_berita'                     => 'required',
                'koor_linen'                    => 'required',
                'pj_unit'                       => 'required',
                'manager'                       => 'required',
                'tgl_berita'                    => 'required',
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
           
        //    dd($request->status);
                $tgl_keluar1 = $request->tgl_berita;
                $parts = explode('-', $tgl_keluar1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
               

                $this->response = LinenBeritaMusnah::create([
                    'no_berita'                 => $request->no_berita,                
                    'koor_linen'                => $request->koor_linen,
                    'manager'                   => $request->manager,
                    'pj_unit'                   => $request->pj_unit,
                    'tgl_berita'                => $tgl,
                    'validasi_by'               => Auth::user()->username,
                    'keterangan'                => $request->keterangan,
                    'validasi'                  => 0,
                    'status'                    => 1,
                    'unit_id'                   => Auth::user()->unit,
                    'created_by'                => Auth::user()->username,
                ]);   
                    
                          
                    
                $this->message = "Data berhasil disimpan";
            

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
            $cekIn = linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id) 
                            ->first();
                            
            $stokIn=($cekIn->qty_sisa + $request->qty);
            $stock = ($cek->stock + $request->qty);
            
          
            

                    $this->response = LinenStock::where('jenis_sub_id', '=', $request->id2)->update([
                        'stock'              => $stock,
                        'stock_rusak'        =>($cek->stock_rusak - $request->qty),
                        'updated_by'         => Auth::user()->username,
                    ]);

                    $this->response = linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id)->update([
                        'qty_sisa'           => $stokIn,
                        'updated_by'         => Auth::user()->username,
                    ]);

           
          
            $this->response = LinenMusgan::where('id', '=', $request->id)->delete();
            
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

    public function validasiData(Request $request)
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


           
            $this->response = LinenBeritaMusnah::where('id', '=', $request->id)->update([
                'validasi' => 1,
                'tgl_validasi'=>date('Y-m-d'),
                'validasi_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);

            $this->response = LinenMusgan::where('no_trans', '=', $request->id)->update([
                'validasi' => 1,
                'tgl_validasi'=>date('Y-m-d'),
                'validasi_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);
            $this->message = "Data berhasil divalidasi";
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

    public function validasiDataPenggantian(Request $request)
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


           
            $this->response = LinenBeritaMusnah::where('id', '=', $request->id)->update([
                'validasi' => 1,
                'tgl_validasi'=>date('Y-m-d'),
                'validasi_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);

            $this->response = LinenMusgan::where('no_trans', '=', $request->id)->update([
                'validasi' => 1,
                'tgl_validasi'=>date('Y-m-d'),
                'validasi_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);
            $this->message = "Data berhasil divalidasi";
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
    public function validasiDataPenggantianLinen(Request $request)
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


           
            $this->response = LinenBeritaMusnah::where('id', '=', $request->id)->update([
                'validasi' => 2,
                'validasiLinen_at'=>date('Y-m-d H:i:s'),
                'validasiLinen_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);

            $this->response = LinenMusgan::where('no_trans', '=', $request->id)->update([
                'validasi' => 2,
                'tgl_validasi'=>date('Y-m-d'),
                'validasi_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);
            $this->message = "Data berhasil divalidasi";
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
    public function validasiDataPenggantianSpi(Request $request)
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


           
            $this->response = LinenBeritaMusnah::where('id', '=', $request->id)->update([
                'validasi' => 3,
                'validasiSpi_at'=>date('Y-m-d H:i:s'),
                'validasiSpi_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);

            $this->response = LinenMusgan::where('no_trans', '=', $request->id)->update([
                'validasi' => 3,
                'tgl_validasi'=>date('Y-m-d'),
                'validasi_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);
            $this->message = "Data berhasil divalidasi";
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
    public function validasiDataPenggantianKeu(Request $request)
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


           
            $this->response = LinenBeritaMusnah::where('id', '=', $request->id)->update([
                'validasi' => 4,
                'validasiKeu_at'=>date('Y-m-d H:i:s'),
                'validasiKeu_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);

            $this->response = LinenMusgan::where('no_trans', '=', $request->id)->update([
                'validasi' => 4,
                'tgl_validasi'=>date('Y-m-d'),
                'validasi_by'   =>Auth::user()->username,
                'updated_by'  => Auth::user()->username,
            ]);
            $this->message = "Data berhasil divalidasi";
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

        $data = LinenBeritaMusnah::selectRaw('*, no_berita as noberita')
                         ->where('status', 0)
                         ->get();
              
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
                $user = Auth::user();
                $group = Groups::where('id', $user->group_id)->first();
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' ;
                       
                                if($data->validasi == 1)
                            {
                                $btn.= 
                                '<button class="btn btn-info active">' .
                                    '<a href="' . url('linen-musgan/cetakBerita/' . $data->id) . '" target="_blank">' .
                                    '<i class="icofont icofont-print"></i> Cetak' .
                                    '</a>' .
                                '</button>';
                                
                            }
                            else{
                                
                            $btn.= '<button class="btn btn-info btn-sm"' .
                                        ' data-bs-toggle="modal"' .
                                        ' data-title="Edit Data"' .
                                        ' data-post-id="' . $data->id . '"' .
                                        ' data-action-url="linen-musgan/formAdd"' .
                                        ' data-bs-target="#form-modal">' .
                                        '<i class="icofont icofont-ui-edit"></i> Edit' .
                                        '</button>' ;
                                    if ($user->unit == 1 || $user->unit == 36 ) {
                                        $btn .= '<button class="btn btn-success btn-sm"' .
                                            ' onclick="validasiData(\'' . $data->id . '\');">' .
                                            '<i class="icofont icofont-check"></i> Validasi' .
                                            '</button>';
                                    } else {
                                                $btn.='';
                                            }
                                            
                            }
                            $btn.= 
                            '<button class="btn btn-info btn-sm"' .
                                        ' data-bs-toggle="modal"' .
                                        ' data-title="Detail Data"' .
                                        ' data-post-id="' . $data->id . '"' .
                                        ' data-action-url="linen-musgan/formDetail"' .
                                        ' data-bs-target="#form-modal">' .
                                        '<i class="icofont icofont-eye-alt"></i> Detail' .
                                        '</button>' .
                         '</div>' .
                        '</center>';
                    
                return $btn;
            })
            ->rawColumns(['image','status','btn'])

            ->make(true);
    }

    // public function tablePenggantian(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     if(Auth::user()->unit==1||Auth::user()->unit==36||Auth::user()->unit==59||Auth::user()->unit==24){
    //         $data = LinenBeritaMusnah::selectRaw('*, no_berita as noberita')
    //         ->where('status', 1)
    //         ->get();
    //     }
    //     else{
    //         $data = LinenBeritaMusnah::selectRaw('*, no_berita as noberita')
    //                                 ->where('status', 1)
    //                                 ->where('unit_id',Auth::user()->unit)
    //                                 ->get();
    //     }
        
              
    //     return DataTables::of($data) 
    //             ->addColumn('image', function ($data) {
    //                 $url = !empty($data->image) ? asset("storage/LinenMusgan/$data->image") : asset("storage/image/image-14.png");
    //                 $image = '<a href="#" data-bs-toggle="modal" data-title="View Gambar" data-post-id="' . $data->id . '" data-action-url="linen-musgan/formGambar" data-bs-target="#form-modal">';
    //                 $image .= '<img src="' . $url . '" border="0" width="40" class="img-rounded" align="center" />';
    //                 $image .= '</a>';
    //                 return $image;
    //             })

    //             ->addColumn('status', function ($data) {
    //                 if($data->validasi == 0){
    //                     $status = '<center>' .
    //                                 '<td>Pengajuan</td>'. 
    //                             '</center>';
    //                 }
    //                 else if($data->validasi == 1){
    //                     $status = '<center>' .
    //                                 '<td>Pengajuan ke Linen</td>'.
    //                             '</center>';
    //                 }
    //                 else if($data->validasi == 2){
    //                     $status = '<center>' .
    //                                 '<td>Pengajuan ke Spi</td>'.
    //                             '</center>';
    //                 }
    //                 else if($data->validasi == 3){
    //                     $status = '<center>' .
    //                                 '<td>Pengajuan ke Keuangan</td>'.
    //                             '</center>';
    //                 }
    //                 else{
    //                     $status = '<center>' .
    //                                 '<td>Selesai</td>'.
    //                             '</center>';
    //                 }
    //                 return $status;
                    
    //             })


    //             ->addColumn('btn', function ($data) {
    //                 $user = Auth::user();
                    
    //                     if ($user->unit==1){
    //                         $btn = '<center>' .
    //                                 '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">'. 
    //                                 '<button class="btn btn-info btn-sm"' .
    //                                 ' data-bs-toggle="modal"' .
    //                                 ' data-title="Edit Data"' .
    //                                 ' data-post-id="' . $data->id . '"' .
    //                                 ' data-action-url="linen-musgan/formAddPenggantian"' .
    //                                 ' data-bs-target="#form-modal">' .
    //                                 '<i class="icofont icofont-ui-edit"></i> Edit' .
    //                                 '</button>' ;
    //                                         if($data->validasi==0){
    //                                             //user input
    //                                             $btn.='<button class="btn btn-success btn-sm"' .
    //                                             ' onclick="validasiDataPenggantian(\'' . $data->id . '\');">' .
    //                                             '<i class="icofont icofont-check"></i> Validasi' .
    //                                             '</button>';
    //                                         }
    //                                         else if($data->validasi==1){
    //                                             //linen
    //                                             $btn.='<button class="btn btn-success btn-sm"' .
    //                                             ' onclick="validasiDataPenggantianLinen(\'' . $data->id . '\');">' .
    //                                             '<i class="icofont icofont-check"></i> Validasi Linen' .
    //                                             '</button>';
    //                                         }
    //                                         else if($data->validasi==2) {
    //                                             //spi
    //                                             $btn.='<button class="btn btn-success btn-sm"' .
    //                                             ' onclick="validasiDataPenggantianSpi(\'' . $data->id . '\');">' .
    //                                             '<i class="icofont icofont-check"></i> Validasi SPI' .
    //                                             '</button>';
    //                                         }
                                            
    //                                         else if($data->validasi==3){
    //                                             //keuangan
    //                                             $btn.='<button class="btn btn-success btn-sm"' .
    //                                             ' onclick="validasiDataPenggantianKeu(\'' . $data->id . '\');">' .
    //                                             '<i class="icofont icofont-check"></i> Validasi Keu' .
    //                                             '</button>';
    //                                         }
    //                                         else{
    //                                             $btn.= 
    //                                             '<button class="btn btn-info active">' .
    //                                                 '<a href="' . url('linen-musgan/cetakBeritaPenggantian/' . $data->id) . '" target="_blank">' .
    //                                                 '<i class="icofont icofont-print"></i> Cetak' .
    //                                                 '</a>' .
    //                                             '</button>';
    //                                         }
                                
    //                     }
    //                     else if($user->unit==36){
    //                         if($data->validasi==0){
    //                             if($data->unit_id==Auth::user()->unit){
    //                                 $btn='<button class="btn btn-success btn-sm"' .
    //                                 ' onclick="validasiDataPenggantian(\'' . $data->id . '\');">' .
    //                                 '<i class="icofont icofont-check"></i> Validasi' .
    //                                 '</button>';
    //                             }
    //                             //user input
    //                             $btn='Pengajuan Unit';
    //                         }
    //                         else if($data->validasi==1){
    //                             //linen
    //                             $btn='<button class="btn btn-success btn-sm"' .
    //                             ' onclick="validasiDataPenggantianLinen(\'' . $data->id . '\');">' .
    //                             '<i class="icofont icofont-check"></i> Validasi Linen' .
    //                             '</button>';
    //                         }
    //                         else if($data->validasi==2) {
    //                             //spi
    //                             $btn='Menunggu SPI';
    //                         }
                            
    //                         else if($data->validasi==3){
    //                             //keuangan
    //                             $btn='Menunggu Keuangan';
    //                         }
    //                         else{
    //                             $btn= 
    //                             '<button class="btn btn-info active">' .
    //                                 '<a href="' . url('linen-musgan/cetakBeritaPenggantian/' . $data->id) . '" target="_blank">' .
    //                                 '<i class="icofont icofont-print"></i> Cetak' .
    //                                 '</a>' .
    //                             '</button>';
    //                         }

    //                     }
    //                     else if($user->unit==59){
    //                         if($data->validasi==0){
    //                             //user input
    //                             $btn='Pengajuan Unit';
    //                         }
    //                         else if($data->validasi==1){
    //                             //linen
    //                             $btn='menunggu Linen';
    //                         }
    //                         else if($data->validasi==2) {
    //                             //spi
    //                             $btn='<button class="btn btn-success btn-sm"' .
    //                             ' onclick="validasiDataPenggantianSpi(\'' . $data->id . '\');">' .
    //                             '<i class="icofont icofont-check"></i> Validasi SPI' .
    //                             '</button>';
    //                         }
                            
    //                         else if($data->validasi==3){
    //                             //keuangan
    //                             $btn='Menunggu Keuangan';
    //                         }
    //                         else{
    //                             $btn= 
    //                             '<button class="btn btn-info active">' .
    //                                 '<a href="' . url('linen-musgan/cetakBeritaPenggantian/' . $data->id) . '" target="_blank">' .
    //                                 '<i class="icofont icofont-print"></i> Cetak' .
    //                                 '</a>' .
    //                             '</button>';
    //                         }

    //                     }
    //                     else if($user->unit==24){
    //                         if($data->validasi==0){
    //                             //user input
    //                             $btn='Pengajuan Unit';
    //                         }
    //                         else if($data->validasi==1){
    //                             //linen
    //                             $btn='Menunggu Linen';
    //                         }
    //                         else if($data->validasi==2) {
    //                             //spi
    //                             $btn='Menunggu SPI';
    //                         }
                            
    //                         else if($data->validasi==3){
    //                             //keuangan
    //                             $btn='<button class="btn btn-success btn-sm"' .
    //                             ' onclick="validasiDataPenggantianKeu(\'' . $data->id . '\');">' .
    //                             '<i class="icofont icofont-check"></i> Validasi Keu' .
    //                             '</button>';
    //                         }
    //                         else{
    //                             $btn= 
    //                             '<button class="btn btn-info active">' .
    //                                 '<a href="' . url('linen-musgan/cetakBeritaPenggantian/' . $data->id) . '" target="_blank">' .
    //                                 '<i class="icofont icofont-print"></i> Cetak' .
    //                                 '</a>' .
    //                             '</button>';
    //                         }

    //                     }
    //                     else{

                        
    //                     $btn = '<center>' .
    //                             '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' ;
                            
    //                                     if($data->validasi == 1)
    //                                 {
    //                                     $btn.= 
    //                                     '<button class="btn btn-info active">' .
    //                                         '<a href="' . url('linen-musgan/cetakBeritaPenggantian/' . $data->id) . '" target="_blank">' .
    //                                         '<i class="icofont icofont-print"></i> Cetak' .
    //                                         '</a>' .
    //                                     '</button>';
                                        
    //                                 }
    //                                 else{
                                        
    //                                 $btn.= '<button class="btn btn-info btn-sm"' .
    //                                             ' data-bs-toggle="modal"' .
    //                                             ' data-title="Edit Data"' .
    //                                             ' data-post-id="' . $data->id . '"' .
    //                                             ' data-action-url="linen-musgan/formAddPenggantian"' .
    //                                             ' data-bs-target="#form-modal">' .
    //                                             '<i class="icofont icofont-ui-edit"></i> Edit' .
    //                                             '</button>' ;
    //                                         if ($user->unit == 1 || $user->unit == 36 ) {
    //                                             $btn .= '<button class="btn btn-success btn-sm"' .
    //                                                 ' onclick="validasiDataPenggantian(\'' . $data->id . '\');">' .
    //                                                 '<i class="icofont icofont-check"></i> Validasi' .
    //                                                 '</button>';
    //                                         } else {
    //                                                     $btn.='';
    //                                                 }
                                                    
    //                                 }
    //                                 $btn.= 
    //                                 '<button class="btn btn-info btn-sm"' .
    //                                             ' data-bs-toggle="modal"' .
    //                                             ' data-title="Detail Data"' .
    //                                             ' data-post-id="' . $data->id . '"' .
    //                                             ' data-action-url="linen-musgan/formDetailPenggantian"' .
    //                                             ' data-bs-target="#form-modal">' .
    //                                             '<i class="icofont icofont-eye-alt"></i> Detail' .
    //                                             '</button>' .
    //                             '</div>' .
    //                             '</center>';
    //                     }
    //                     $btn.= '<button class="btn btn-info btn-sm"' .
    //                             ' data-bs-toggle="modal"' .
    //                             ' data-title="Detail Data"' .
    //                             ' data-post-id="' . $data->id . '"' .
    //                             ' data-action-url="linen-musgan/formDetail"' .
    //                             ' data-bs-target="#form-modal">' .
    //                             '<i class="icofont icofont-eye-alt"></i> Detail' .
    //                             '</button>' .
    //                             '</div>' .
    //                             '</center>';
    //                 return $btn;
    //             })
    //         ->rawColumns(['image','status','btn'])

    //         ->make(true);
    // }

    public function tablePenggantian(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        if(Auth::user()->unit==1 || Auth::user()->unit==36 || Auth::user()->unit==59 || Auth::user()->unit==24){
            $data = LinenBeritaMusnah::selectRaw('*, no_berita as noberita')
                ->where('status', 1)
                ->get();
        }
        else{
            $data = LinenBeritaMusnah::selectRaw('*, no_berita as noberita')
                ->where('status', 1)
                ->where('unit_id', Auth::user()->unit)
                ->get();
        }
        
        return DataTables::of($data) 
            ->addColumn('image', function ($data) {
                $url = !empty($data->image) ? asset("storage/LinenMusgan/$data->image") : asset("storage/image/image-14.png");
                $image = '<a href="#" data-bs-toggle="modal" data-title="View Gambar" data-post-id="' . $data->id . '" data-action-url="linen-musgan/formGambar" data-bs-target="#form-modal">';
                $image .= '<img src="' . $url . '" border="0" width="40" class="img-rounded" align="center" />';
                $image .= '</a>';
                return $image;
            })
            ->addColumn('status', function ($data) {
                switch($data->validasi) {
                    case 0: return '<center><td>Pengajuan</td></center>';
                    case 1: return '<center><td>Pengajuan ke Linen</td></center>';
                    case 2: return '<center><td>Pengajuan ke Spi</td></center>';
                    case 3: return '<center><td>Pengajuan ke Keuangan</td></center>';
                    default: return '<center><td>Selesai</td></center>';
                }
            })
            ->addColumn('btn', function ($data) {
                $user = Auth::user();
                $btn = '<center><div class="btn-group btn-group-sm" role="group" aria-label="Button Group">';
            
                // Additional condition for disabling validation button
                $disabledCondition = empty($data->unit_id) ? 'disabled' : '';
            
                if ($user->unit == 1) {
                    $btn .= '<button class="btn btn-info btn-sm" data-bs-toggle="modal" data-title="Edit Data" data-post-id="' . $data->id . '" data-action-url="linen-musgan/formAddPenggantian" data-bs-target="#form-modal"><i class="icofont icofont-ui-edit"></i> Edit</button>';
                    switch ($data->validasi) {
                        case 0:
                            $btn .= '<button class="btn btn-success btn-sm" onclick="validasiDataPenggantian(\'' . $data->id . '\');" ' . $disabledCondition . '><i class="icofont icofont-check"></i> Validasi</button>';
                            break;
                        case 1:
                            $btn .= '<button class="btn btn-success btn-sm" onclick="validasiDataPenggantianLinen(\'' . $data->id . '\');" ' . $disabledCondition . '><i class="icofont icofont-check"></i> Validasi Linen</button>';
                            break;
                        case 2:
                            $btn .= '<button class="btn btn-success btn-sm" onclick="validasiDataPenggantianSpi(\'' . $data->id . '\');" ' . $disabledCondition . '><i class="icofont icofont-check"></i> Validasi SPI</button>';
                            break;
                        case 3:
                            $btn .= '<button class="btn btn-success btn-sm" onclick="validasiDataPenggantianKeu(\'' . $data->id . '\');" ' . $disabledCondition . '><i class="icofont icofont-check"></i> Validasi Keu</button>';
                            break;
                        default:
                            $btn .= '<button class="btn btn-info active"><a href="' . url('linen-musgan/cetakBeritaPenggantian/' . $data->id) . '" target="_blank"><i class="icofont icofont-print"></i> Cetak</a></button>';
                            break;
                    }
                } else if ($user->unit == 36) {
                    if ($data->unit_id == Auth::user()->unit) {
                        switch ($data->validasi) {
                            case 0:
                                $btn .= '<button class="btn btn-success btn-sm" onclick="validasiDataPenggantian(\'' . $data->id . '\');" ' . $disabledCondition . '><i class="icofont icofont-check"></i> Validasi</button>';
                                break;
                            case 1:
                                $btn .= '<button class="btn btn-success btn-sm" onclick="validasiDataPenggantianLinen(\'' . $data->id . '\');" ' . $disabledCondition . '><i class="icofont icofont-check"></i> Validasi Linen</button>';
                                break;
                            case 2:
                                $btn .= 'Menunggu SPI';
                                break;
                            case 3:
                                $btn .= 'Menunggu Keuangan';
                                break;
                            default:
                                $btn .= '<button class="btn btn-info active"><a href="' . url('linen-musgan/cetakBeritaPenggantian/' . $data->id) . '" target="_blank"><i class="icofont icofont-print"></i> Cetak</a></button>';
                                break;
                        }
                    } else {
                        switch ($data->validasi) {
                            case 0:
                                $btn .= 'Pengajuan Unit';
                                break;
                            case 1:
                                $btn .= '<button class="btn btn-success btn-sm" onclick="validasiDataPenggantianLinen(\'' . $data->id . '\');" ' . $disabledCondition . '><i class="icofont icofont-check"></i> Validasi Linen</button>';
                                break;
                            case 2:
                                $btn .= 'Menunggu SPI';
                                break;
                            case 3:
                                $btn .= 'Menunggu Keuangan';
                                break;
                            default:
                                $btn .= '<button class="btn btn-info active"><a href="' . url('linen-musgan/cetakBeritaPenggantian/' . $data->id) . '" target="_blank"><i class="icofont icofont-print"></i> Cetak</a></button>';
                                break;
                        }
                    }
                } else if ($user->unit == 59) {
                    switch ($data->validasi) {
                        case 0:
                            $btn .= 'Pengajuan Unit';
                            break;
                        case 1:
                            $btn .= 'Pengajuan Linen';
                            break;
                        case 2:
                            $btn .= '<button class="btn btn-success btn-sm" onclick="validasiDataPenggantianSpi(\'' . $data->id . '\');" ' . $disabledCondition . '><i class="icofont icofont-check"></i> Validasi SPI</button>';
                            break;
                        case 3:
                            $btn .= 'Menunggu Keuangan';
                            break;
                        default:
                            $btn .= '<button class="btn btn-info active"><a href="' . url('linen-musgan/cetakBeritaPenggantian/' . $data->id) . '" target="_blank"><i class="icofont icofont-print"></i> Cetak</a></button>';
                            break;
                    }
                } else if ($user->unit == 24) {
                    switch ($data->validasi) {
                        case 0:
                            $btn .= 'Pengajuan Unit';
                            break;
                        case 1:
                            $btn .= 'Pengajuan Linen';
                            break;
                        case 2:
                            $btn .= 'Pengajuan SPI';
                            break;
                        case 3:
                            $btn .= '<button class="btn btn-success btn-sm" onclick="validasiDataPenggantianKeu(\'' . $data->id . '\');" ' . $disabledCondition . '><i class="icofont icofont-check"></i> Validasi Keu</button>';
                            break;
                        default:
                            $btn .= '<button class="btn btn-info active"><a href="' . url('linen-musgan/cetakBeritaPenggantian/' . $data->id) . '" target="_blank"><i class="icofont icofont-print"></i> Cetak</a></button>';
                            break;
                    }
                } else {
                    // Adjust button logic for other units
                }
                
                // Add the Detail button always
                $btn .= '<button class="btn btn-info btn-sm" data-bs-toggle="modal" data-title="Detail Data" data-post-id="' . $data->id . '" data-action-url="linen-musgan/formDetail" data-bs-target="#form-modal"><i class="icofont icofont-eye-alt"></i> Detail</button></div></center>';
            
                return $btn;
            })
            
            ->rawColumns(['image', 'status', 'btn'])
            ->make(true);
    }


    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = LinenMusgan::where('no_trans', $request->id)
                                ->select(['*']);


        return DataTables::of($table)
            ->addColumn('image', function ($data) {
                $url = !empty($data->image) ? asset("storage/LinenMusgan/$data->image") : asset("storage/image/image-14.png");
                $image = '<a href="#" data-bs-toggle="modal" data-title="View Gambar" data-post-id="' . $data->id . '" data-action-url="linen-musgan/formGambar" data-bs-target="#form-modal2">';
                $image .= '<img src="' . $url . '" border="0" width="40" class="img-rounded" align="center" />';
                $image .= '</a>';
                return $image;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-danger btn-sm btn-delete-detail">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['image','btn'])
            ->make(true);
    }

   

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = LinenBeritaMusnah::where('validasi', '=', 0)
                ->with(['jenis', 'stok'])
                ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->id . '\',\''.$data->jenis_sub_id.'\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i></center></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    public function tableListBahanLinen(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $currentMonth = Carbon::now()->month;
        $data = LinenMusgan::where('validasi', '=', 1)
                ->whereMonth('tgl_keluar', '=', $currentMonth)
                ->with(['jenis', 'stok'])
                ->get();



        return DataTables::of($data)
            ->make(true);
    }

    public function deleteSub(Request $request)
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
           
      
            
            $cek = LinenStock::where('jenis_sub_id', '=', $request->jenis_sub_id) 
                            ->first();
            $cekIn = linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id) 
                                    ->where('unit_id', '=', $request->unit_id)
                            ->first();
                            
            $stokIn=($cekIn->qty + $request->qty);
            $stock = ($cek->stock + $request->qty);
          
         

                    $this->response = LinenStock::where('jenis_sub_id', '=', $request->jenis_sub_id)->update([
                        'stock'              => $stock,
                        'stock_rusak'        =>($cek->stock_rusak - $request->qty),
                        'updated_by'         => Auth::user()->username,
                    ]);

                    $this->response = linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id)
                                                    ->where('unit_id', '=', $request->unit_id)
                                                    ->update([
                        'qty'           => $stokIn,
                        'updated_by'         => Auth::user()->username,
                    ]);

           
          
            $this->response = LinenMusgan::where('id', '=', $request->id)->delete();
            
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


    public function cetakBerita($id)
    {

        $data = DB::table('linenBeritaMusnah')
        ->select('*'
        )
        ->where('id', $id)
        // ->first();
         ->get();

         $tabel = DB::table('linenMusgan')
        ->select('*')
        ->where('no_trans', $id)
         ->get();

      

        $title = 'Cetak Berita Pemusnahan';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $mpdf->setTitle($title);
        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'A4';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->Image(public_path('storage/image/kop_atas.jpg'), 10, 0, 200, 25);
        $mpdf->WriteHTML(view('linen.musgan.cetak-berita', [
            'data'          => $data,
            'tabel'         =>$tabel,
           
        ]));
        $mpdf->Image(public_path('storage/image/kop_bawah.jpg'), 5, 270, 200, 15);


        $mpdf->Output();
    }

    public function cetakBeritaPenggantian ($id)
    {

        $data = DB::table('linenBeritaMusnah')
        ->select('*'
        )
        ->where('id', $id)
        // ->first();
         ->get();

         $tabel = DB::table('linenMusgan')
        ->select('*')
        ->where('no_trans', $id)
         ->get();

      

        $title = 'Cetak Berita Penggantian';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $mpdf->setTitle($title);
        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'A4';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->Image(public_path('storage/image/kop_atas.jpg'), 10, 0, 200, 25);
        $mpdf->WriteHTML(view('linen.musgan.cetak-berita-Penggantian', [
            'data'          => $data,
            'tabel'         =>$tabel,
           
        ]));
        $mpdf->Image(public_path('storage/image/kop_bawah.jpg'), 5, 270, 200, 15);


        $mpdf->Output();
    }
    protected function uploadImage($id, $request)
    {
        if ($request->hasFile('image')) {
            if ($request->file('image')->isValid()) {
                $image = NULL;
                if ($request->file('image')->isValid()) {
                    $file       = $request->file('image');
                    $filename   = 'musgan-'. $id .'.'. $file->getClientOriginalExtension();
                    $image      = $filename;
                    $path       = public_path('storage/linenMusgan'); 
                    $file->move($path, $filename);
                }

                LinenMusgan::where('id', '=', $id)->update([
                    'image' =>  $image,
                ]);
            }
        }
    }

}
