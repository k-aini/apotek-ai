<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use App\Models\Orderpesanan;
use Exception;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class PesanMakananController extends Controller
{
     //
     protected $message = 'Data berhasil di proses';
     protected $code = 200;
     protected $response = array();
 
     public function __construct()
     {
         $this->middleware('auth');
     }
 
     public function index()
     {
         return view('order.pesanmakanan.index', []);
     }
 
     public function formAdd(Request $request)
     {
         if (!$request->ajax()) {
             return redirect('');
         }
         return view('order.pesanmakanan.form', [
             'url' => url('/pesanmakanan/insertData'),
         ]);
     }
 
     public function formEdit(Request $request)
     {
         if (!$request->ajax()) {
             return redirect('');
         }
         $data = Orderpesanan::where('id', $request->id)->first();
         return view('order.pesanmakanan.form', [
             'url' => url('/pesanmakanan/updateData'),
             'data' => $data,
         ]);
     }

     public function getList(Request $request){
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id' => 'required|string',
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
            $this->response = Orderpesanan::where('idPesan', '=', $request->id)->first();
            $this->message = "Data berhasil didapat";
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

     public function doneList(Request $request)
     {
         try {
             if (!$request->ajax()) {
                 return redirect('');
             }
             $validator = Validator::make($request->all(), [
                 'id'      => 'required',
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
 
             $this->response = Orderpesanan::where('idPesan', '=', $request->id)->update([
                 'statuspesanan'    => 3, // 3 siap di print, 0 baru masuk, 1 verif pembayaran, 2 proses masak
                 'last_updated'     => now(),
                 'last_by'          => auth::user()->name,
             ]);
 
             $this->message = "Data berhasil diupdate";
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
 
     public function insertData(Request $request)
     {
         try {
             if (!$request->ajax()) {
                 return redirect('');
             }
             $validator = Validator::make($request->all(), [
                 'nama_unit_barang'     => 'required',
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
 
             $this->response = Orderpesanan::create([
                 'nama'    => $request->nama_unit_barang,
                 'user_input'=>Auth::user()->name,
                 'created_unit'  =>auth::user()->unit,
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
 
     public function updateData(Request $request)
     {
         try {
             if (!$request->ajax()) {
                 return redirect('');
             }
             $validator = Validator::make($request->all(), [
                 'id_unit_barang'      => 'required|numeric',
                 'nama_unit_barang'    => 'required',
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
 
             $this->response = Orderpesanan::where('id', '=', $request->id_unit_barang)->update([
                 'nama'    => $request->nama_unit_barang,
                 'user_edit'=>auth::user()->name,
             ]);
 
             $this->message = "Data berhasil diupdate";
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
 
     public function deleteData(Request $request)
     {
        try {
             if (!$request->ajax()) {
                 return redirect('');
             }
             $validator = Validator::make($request->all(), [
                 'id' => 'required|string',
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
             $this->response = Orderpesanan::where('id', '=', $request->id)->delete();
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
         $data = Orderpesanan::all();
         return DataTables::of($data)
             ->addColumn('btn', function ($data) {
                if($data->statuspesanan == 0){
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' onclick="showList(\'' . $data->idPesan . '\');">' .
                    'List' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="doneList(\'' . $data->idPesan . '\');">' .
                    'Selesai' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                }
                else{
                    $btn = '<center>-</center>';
                }
                 
                 return $btn;
             })
             ->rawColumns(['btn'])
             ->make(true);
     }

}
