<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\GiziPermintaanKs;
use App\Models\GiziStockView;
use App\Models\GiziBahanInput;
use App\Models\BarangSatuan;

use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class GiziPermintaanKsController extends Controller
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
        

        return view('gizi.permintaan-ks-mart.index', [
            'validasi'              => $validasi,
            'pembayaran'            => $this->pembayaran,
            'satuan'                => BarangSatuan::all(),
            'url'                  => url('/giziPermintaanKs/insertData'),

        ]);
    }


    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziPermintaanKs::where('id_masuk', $request->id)->first();
        $data2 = GiziPermintaanKs::where('brgId', $request->id2)->first();
        return view('gizi.permintaan-ks-mart.form', [
            'url' => url('/giziPermintaanKs/updateData'),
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
            return view('gizi.permintaan-ks-mart.validasi', [
                'url' => url('/giziPermintaanKs/validasiData'),
        ]);
    }

    public function listGiziStok(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizi.permintaan-ks-mart.formListGiziStok', [
            'url' => url('/giziPermintaanKs/validasiData'),
        ]);
        // return view('gizi.permintaan-ks-mart.formListGiziStok');
    }


    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'gizimenu_id'          => 'required',
                'tanggal'              => 'required',
                'qty'                  => 'required',
                'harga_jual'                => 'required',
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
           
            $tgl1 = $request->tanggal;
                    $parts = explode('-', $tgl1);
                    if (count($parts) === 3) {
                        $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                        $tgl = date_create_from_format('Y-d-m', $formattedTgl); // Corrected format here
                        if ($tgl !== false) {
                            $tgl = $tgl->format('Y-m-d');
                        } else {
                            $tgl = $request->tgl1;
                        }
                    } else {
                        $tgl = $request->tgl1;
                    }
            if ($request->id) 
            {
                    $this->response = GiziPermintaanKs::where('id', '=', $request->id)->update([
                        'transaksi_id'              => date('Ymd'),
                        'menu'                      => $request->nama,               
                        'menu_id'                   => $request->gizimenu_id,
                        'qty'                       => $request->qty,
                        'keterangan'                => $request->keterangan,
                        'aktif'                     => 1,
                        'harga'                     => $request->harga_jual,
                        'status'                    => 0,
                        'total_harga'               => $request->harga_jual*$request->qty,
                        'tanggal'                   => $tgl,
                        'updated_by'            => Auth::user()->username,
                    ]);

               
            } 
                    else {
                        //dd($tgl);
                $this->response = GiziPermintaanKs::create([
                    'transaksi_id'              => date('Ymd'),
                    'menu'                      => $request->nama,               
                    'menu_id'                   => $request->gizimenu_id,
                    'qty'                       => $request->qty,
                    'keterangan'                => $request->keterangan,
                    'aktif'                     => 1,
                    'harga'                     => $request->harga,
                    'status'                    => 0,
                    'total_harga'               => $request->harga*$request->qty,
                    'tanggal'                   => $tgl,
                    'created_by'                => Auth::user()->username,
                ]);   
                   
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
           
                    $this->response = GiziPermintaanKs::where('id', '=', $request->id)->update([
                        'updated_by'            => Auth::user()->name,
                        'aktif'                 => 0,
                    ]);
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


    public function approveData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                'qty_acc'           => 'required',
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
                        
                    $this->response = GiziPermintaanKs::where('id', $request->id)
                        ->update([
                            'status'                => 1,
                            'qty_acc'               => $request->qty_approval,
                            'approve_at'            => date('Y-m-d H:i:s'),
                            'approve_by'            => Auth::user()->name,
                            'updated_by'            => Auth::user()->name,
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

    public function batalApprove(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                'alasan_tolak'  => 'required',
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
            $this->response = GiziPermintaanKs::where('id', $request->id)
                ->update([

                    'status'                => 2,
                    'qty_acc'               => 0,
                    'approve_at'            => date('Y-m-d H:i:s'),
                    'approve_by'            => Auth::user()->name,
                    'updated_by'            => Auth::user()->name,
                    'alasan_tolak'          => $request->alasan_tolak,
                    'aktif'                 => 1,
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        

        $data = GiziPermintaanKs::selectRaw('*') 
                        ->where('aktif', 1)
                        //->whereMonth('tanggal', '=', date('m'))
                        ->orderBy('tanggal', 'desc')
                        ->get();

              
        
        return DataTables::of($data) 
       
        ->addColumn('status', function ($data) {
            if($data->status == 0){
                $status = '<center>' .
                            '<td>Belum di validasi Gizi</td>'.
                         '</center>';
            }
            else if($data->status == 1){
                $status = '<center>' .
                            '<td>Sudah Validasi</td>'.
                        '</center>';
            }
            else{
                $status = '<center>' .
                            '<td>Tolak Gizi</td>'.
                        '</center>';
            }
            return $status;
            
        })
       
        ->addColumn('qty_acc', function ($data) {
            $user    = Auth::user();
                if($user->unit == 1 || $user->group_id == 17 ){
                        if($data->status == 0 )
                    {
                        if ($data->qty_acc==NULL){
                            $qty_acc = '<center>' .
                            '<td><input type="text" class="form-control" id="qty_acc'.$data->id.'" value='.$data->qty.' name="qty_acc'.$data->id.'" placeholder="Qty Approval" required></td>'.
                        '</center>';
                        }
                        else{
                         $qty_acc = '<center>' .
                                '<td><input type="text" class="form-control" id="qty_acc'.$data->id.'" value='.$data->qty_acc.' name="qty_acc'.$data->id.'" placeholder="Qty Approval" required></td>'.
                            '</center>';
                        }
                    }
                    
                    else{
                        $qty_acc='<center>' .
                        '<td><input type="text" class="form-control" id="qty_acc'.$data->id.'" value='.$data->qty.' name="qty_acc'.$data->id.'" placeholder="Qty Approval" required readonly></td>'.
                            '</center>';
                    }
                }
                else{
                    $qty_acc='<center>'.$data->qty_acc.'</center>';
                }
               
            
            return $qty_acc;
        })

            ->addColumn('btn', function ($data) {
                $user    = Auth::user();
                if($user->unit == 1 || $user->group_id == 17 )
                {
                    if($data->status == 0 )
                    {
                        $btn = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<button class="btn btn-info btn-sm btn-edit">' .
                            '<i class="icofont icofont-ui-edit"></i>Edit' .
                            '</button>' .
                            '<a onclick="deleteData(\'' . $data->id . '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                            '</div>'.
                            '<center>' .
                            'Gizi Admin' .
                            '<br/> <div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approveData(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve Admin"><center><i class="icofont icofont-verification-check"></i></center></a>' .
                            '<a onclick="batalApprove(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                            '</div>' 
                            ;
                    }
                    else if($data->status == 1 ){
                        $btn='';
                    }
                    else{
                        $btn =$data->alasan_tolak;
                    }
                }
                else{
                    if($data->status == 0 )
                    {
                        $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm btn-edit">' .
                        '<i class="icofont icofont-ui-edit"></i>Edit' .
                        '</button>' .
                        '<a onclick="deleteData(\'' . $data->id . '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                        '</div>'.
                        '<center>' .
                                        'Gizi Admin' .
                                        '<br/> <div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                        '<a onclick="approveData(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve Admin"><center><i class="icofont icofont-verification-check"></i></center></a>' .
                                        '<a onclick="batalApprove(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                                        '</div>' .
                            '</center>';
                    }
                    else if($data->status == 1 ){
                        $btn='';
                    }
                    else{
                        $btn =$data->alasan_tolak;
                    }
                }   
                return $btn;
            })
            ->rawColumns(['qty_acc','status','btn'])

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
