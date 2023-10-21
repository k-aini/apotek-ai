<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\GiziStock;
use App\Models\GiziStockView;
use App\Models\GiziBahanOut;
use App\Models\BarangSatuan;
use App\Models\GiziBahanInput;
use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class GiziOutBahanController extends Controller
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
        if($group->id == 13 || $group->id == 1 ){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        

        return view('gizi.out-gizi-bahan.index', [
            'validasi'              => $validasi,
            'pembayaran'            => $this->pembayaran,
            'satuan'                => BarangSatuan::all(),
            'url'                  => url('/gizi-out/insertData'),

        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizi.out-gizi-bahan.form', [
            'satuan'                => BarangSatuan::all(),
            'url'                  => url('/gizi-out/insertData'),

        ]);
    }


    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziBahanOut::where('id', $request->id)->first();
        return view('gizi.out-gizi-bahan.form', [
            'url' => url('/gizi-out/updateData'),
            'data' => $data,
        ]);
    }


    public function formValidasi(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $data = GiziBahanOut::where('validasi', '=', 0)->get();
            return view('gizi.out-gizi-bahan.validasi', [
                'url' => url('/gizi-out/validasiData'),
        ]);
    }

    public function listGiziStok(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizi.out-gizi-bahan.formListGiziStok', [
            'url' => url('/gizi-out/validasiData'),
        ]);
        // return view('gizi.out-gizi-bahan.formListGiziStok');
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
                'satuan'                     => 'required',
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
           
           
            
               

            $cek  =GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->first();
            $cekInput  =GiziBahanInput::where('id', '=', $request->input_id)->first();
                    //dd($request->input_id,$cekInput->qty_sisa,$request->qty);
                $this->response = GiziBahanOut::create([
                    'no_trans'                  => CodeGenerator::generateKodeGiziOut(),
                    'gizibahan_sub_id'          => $request->gizibahan_sub_id,               
                    'gizibahan_id'              => $request->gizibahan_id,
                    'nama'                      => $request->nama,
                    'qty'                       => $request->qty,
                    'satuan_id'                 => $request->satuan,
                    'total_harga'               => $request->totalHrg,
                    'tgl_keluar'                => date('Y-m-d'),
                    'keterangan'                => $request->keterangan,
                    'validasi'                  => 0,
                    'created_by'                => Auth::user()->username,
                ]);   
                    
                            $stocksisa = ($cek->stock - $request->qty);
                            $stockkeluar=($cek->stock_keluar + $request->qty);
                            $qty_sisa=($cekInput->qty_sisa - $request->qty );
                            
                        
                        $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->update([
                            'stock'                    => $stocksisa,
                            'stock_keluar'             => $stockkeluar,
                            'updated_by'               => Auth::user()->username,
                        ]);
                        $this->response = GiziBahanInput::where('id', '=', $request->input_id)->update([
                            'qty_sisa'                 => $qty_sisa,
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
                            ->where('stock_masuk', '=', 0)
                            ->where('stock', '=', 0)
                            ->first();

           if(!$cek){
            $this->response = GiziBahanOut::where('id', '=', $request->id)->delete();
            $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->id2)->delete();
           }
           else{
            $stockBlm = ($cek->stock_blmValidasi - $request->qty);
                    $this->response = GiziStock::where('id', '=', $request->id2)->update([
                        'stock_blmValidasi'        => $stockBlm,
                        'updated_by'               => Auth::user()->username,
                    ]);

           }
          
            $this->response = GiziBahanOut::where('id', '=', $request->id)->delete();
            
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
            $this->response = GiziBahanOut::where('id', '=', $request->id)->update([
                'validasi' => 1,
                'updated_by'  => Auth::user()->username,
            ]);
   
                 //cek stock di tabel stock bahan
                    $datastockBlm = GiziStock::select('stock_masuk','stock_blmValidasi','stock')
                    ->whereRaw(" gizibahan_sub_id  ='".$request->id2."'")
                    ->first();
                //cek stock di bahan masuk
                    $datastockmasuk = GiziBahanOut::select('qty')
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

        $data = GiziBahanOut::selectRaw('*,GiziBahanOut.nama as NamaBahan,GiziBahanOut.id as idb,GiziBahanOut.total_harga as harga') 
                            ->where ('validasi',0)                
                            ->with(['stok','jenis']);
              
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
                        ' data-action-url="gizi-out/formEdit"' .
                        ' data-bs-target="#form-modal">' .
                        'Edit' .
                        '</button>' .
                        '<button class="btn btn-danger btn-sm"' .
                        ' onclick="deleteData(\'' . $data->idb . '\',\''.$data->gizibahan_sub_id.'\',\''.$data->qty.'\');">' .
                        'Hapus' .
                        '</button>' .
                        '</div>' .
                        '</center>';


                    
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

       
        $data = GiziBahanOut::where('validasi', '=', 0)
                ->with(['jenis', 'stok', 'satuan'])
                ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->id . '\',\''.$data->gizibahan_sub_id.'\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i></center></a>'.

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
