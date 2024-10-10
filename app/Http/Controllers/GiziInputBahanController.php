<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\GiziStock;
use App\Models\GiziStockView;
use App\Models\GiziBahanInput;
use App\Models\BarangSatuan;

use App\Models\User;
use App\Models\Groups;
use DateTime;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class GiziInputBahanController extends Controller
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
        

        return view('gizi.input-gizi-bahan.index', [
            'validasi'              => $validasi,
            'pembayaran'            => $this->pembayaran,
            'satuan'                => BarangSatuan::all(),
            'url'                  => url('/gizi-input/insertData'),
            'urlEdit'              => url('/gizi-input/editData'),

        ]);
    }


    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziStock::where('id_masuk', $request->id)->first();
        $data2 = GiziStock::where('brgId', $request->id2)->first();
        return view('gizi.input-gizi-bahan.form', [
            'url' => url('/gizi-input/updateData'),
            'data' => $data,
            'data2' => $data2,
            'editdata' => 1,
        ]);
    }


    public function formValidasi(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $data = GiziBahanInput::where('validasi', '=', 0)->get();
            return view('gizi.input-gizi-bahan.validasi', [
                'url' => url('/gizi-input/validasiData'),
        ]);
    }

    public function listGiziStok(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizi.input-gizi-bahan.formListGiziStok', [
            'url' => url('/gizi-input/validasiData'),
        ]);
        // return view('gizi.input-gizi-bahan.formListGiziStok');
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
                        'total_harga'           => $request->total_harga,
                        'keterangan'            => $request->keterangan,
                        'tgl_beli'              => $tgl,
                        'updated_by'            => Auth::user()->username,
                    ]);

                $cek  =GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->first();
                    $stockBlm = (($cek->stock_blmValidasi + $request->qty)-$request->qtylama);
                    $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->update([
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
                    'total_harga'               => $request->total_harga,
                    'tgl_beli'                  => $tgl,
                    'pembayaran'                => $request->pembayaran,
                    'keterangan'                => $request->keterangan,
                    'validasi'                  => 0,
                    'supplier_id'               =>$request->supplier_id,
                    'created_by'                => Auth::user()->username,
                ]);   
                    $cek  =GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->first();
                    if(!$cek){
                        $this->response = GiziStock::create([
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
                        
                        $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->update([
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

    public function editData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'gizibahan_sub_id2'          => 'required',
                'pembayaran2'                => 'required',
                'qty2'                       => 'required',
                'satuan_id2'                 => 'required',
                'harga2'                     => 'required',
                'supplier_id2'               => 'required',
                'tgl_beli2'                  => 'required',
                'id2'                        => 'required',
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
           
            $tgl_beli1 = $request->tgl_beli2;


            if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $tgl_beli1)) {
                $tgl = DateTime::createFromFormat('d-m-Y', $tgl_beli1);
                if ($tgl !== false) {
                    $tgl = $tgl->format('Y-m-d');
                } else {
                    $tgl = $tgl_beli1; 
                }
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_beli1)) {
                $tgl = $tgl_beli1;
            } else {
                $tgl = $tgl_beli1; 
            }
            
            
                
                //dd($tgl,$request->id2,$request->gizibahan_sub_id2,$request->qty2);
                
                    $this->response = GiziBahanInput::where('id', '=', $request->id2)->update([
                        'qty'                   => $request->qty2,
                        'qty_sisa'              => $request->qty2,
                        'nama'                  => $request->nama2,               
                        'gizibahan_id'          => $request->gizibahan_id2,
                        'gizibahan_sub_id'      => $request->gizibahan_sub_id2,
                        'supplier_id'           => $request->supplier_id2,
                        'pembayaran'            => $request->pembayaran2,
                        'satuan'                => $request->satuan_id2,
                        'harga'                 => $request->harga2,
                        'total_harga'           => $request->total_harga2,
                        'keterangan'            => $request->keterangan2,
                        'tgl_beli'              => $tgl,
                        'updated_by'            => Auth::user()->username,
                    ]);

                $cek  =GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id2)->first();
                    $stockBlm = (($cek->stock + $request->qty2)-$request->qtylama2);
                    $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id2)->update([
                        'stock'                     => $stockBlm,
                        'stock_masuk'               => $cek->stock_masuk - $request->qty,
                        'updated_by'                => Auth::user()->username, 
                    ]);

                    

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
           
       

            $cek = GiziStock::where('gizibahan_sub_id', '=', $request->id2)
                            ->first();
                            //dd($request->qty);

           if($cek->stock_masuk=0){
            $this->response = GiziBahanInput::where('id', '=', $request->id)->delete();
            $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->id2)->delete();
           }
           else{
           
            $stockBlm = ($cek->stock_blmValidasi - $request->qty);
           // dd($stockBlm);
                    $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->id2)->update([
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

    public function deleteDataEdit(Request $request)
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
           
       

            $cek = GiziStock::where('gizibahan_sub_id', '=', $request->id2)
                            ->first();
            $stockBlm = ($cek->stock - $request->qty);
            //dd($cek->stock,$request->qty);
                    $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->id2)->update([
                        'stock'                     => $stockBlm,
                        'stock_masuk'               =>$cek->stock_masuk - $request->qty,
                        'updated_by'                => Auth::user()->username,
                    ]);
          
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


            //update validasi Gizi bahan masuk
            $this->response = GiziBahanInput::where('id', '=', $request->id)->update([
                'validasi' => 1,
                'updated_by'  => Auth::user()->username,
            ]);
   
                 //cek stock di tabel stock bahan
                    $datastockBlm = GiziStock::select('stock_masuk','stock_blmValidasi','stock')
                    ->whereRaw(" gizibahan_sub_id  ='".$request->id2."'")
                    ->first();
                //cek stock di bahan masuk
                    $datastockmasuk = GiziBahanInput::select('qty')
                    ->whereRaw(" id  ='".$request->id."'")
                    ->first(); 
            
                    $stockBlmVal = $datastockBlm->stock_blmValidasi - $datastockmasuk->qty;
                    $stockmasuk  = $datastockBlm->stock_masuk+$datastockmasuk->qty;
                    $stockbahan  = $datastockBlm->stock+$datastockmasuk->qty;
        //dd($stockBlmVal,$stockmasuk);
            $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->id2)->update([
                'stock_masuk'               => $stockmasuk,
                'stock'                     => $stockbahan,
                'stock_blmValidasi'         => $stockBlmVal ,
                'updated_by'    => Auth::user()->username,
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

        $data = GiziBahanInput::selectRaw('*,GiziBahanInput.nama as nama,GiziBahanInput.id as idb,GiziBahanInput.harga as harga') 
                        ->with(['stok','jenis','satuan'])
                        ->where ('validasi',0)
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
                '<button class="btn btn-info btn-sm btn-edit">' .
                '<i class="icofont icofont-ui-edit"></i>Edit' .
                '</button>' .
                '<a onclick="deleteData(\'' . $data->idb . '\', \'' . $data->gizibahan_sub_id . '\', \'' . $data->qty . '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                '</div>';
                    '</center>';


                    
                return $btn;
            })
            ->rawColumns(['image','status','btn'])

            ->make(true);
    }

    public function tableMain2(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = GiziBahanInput::selectRaw('*,GiziBahanInput.nama as nama,GiziBahanInput.id as idb,GiziBahanInput.harga as harga') 
                        ->with(['stok','jenis','satuan'])
                        ->where ('validasi',1)
                        ->whereColumn('qty', 'qty_sisa');
              
        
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
                    if(Auth::user()->group_id == 1  ){
                        $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm btn-edit">' .
                        '<i class="icofont icofont-ui-edit"></i>Edit' .
                        '</button>' .
                        '<a onclick="deleteDataEdit(\'' . $data->idb . '\', \'' . $data->gizibahan_sub_id . '\', \'' . $data->qty . '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                        '</div>';
                            '</center>';
                    }
                    else if(Auth::user()->group_id == 12|| Auth::user()->group_id == 14){
                            $btn = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<button class="btn btn-info btn-sm btn-edit">' .
                            '<i class="icofont icofont-ui-edit"></i>Edit' .
                            '</button>' .
                            '</div>';
                                '</center>';
                    }
            
                    else{
                        $btn='';
                    }
                
                        
                    return $btn;
                })
            ->rawColumns(['image','status','btn'])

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

    public function tableListBahanGizi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = GiziStockView::select('*');



        return DataTables::of($data)
            ->make(true);
    }


}
