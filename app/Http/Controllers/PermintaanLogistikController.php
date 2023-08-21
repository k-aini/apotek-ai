<?php

namespace App\Http\Controllers;
use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LogistikPermintaan;
use App\Models\Logistik_keluar;
use App\Models\Inputlogistik;
use App\Models\Logistik_masuk;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class PermintaanLogistikController extends Controller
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
        $user = Auth::user();         
        return view('logistik.permintaan-logistik.index', [
            'url'           => url('/permintaanlogistik/insertData'),
            'unitname'      => Auth::user()->unit_name,
            'unit'          => Auth::user()->unit,
        ]);
    }

    public function formPermintaan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.permintaan-logistik.form', [
            'url' => url('/permintaanlogistik/insertBaru'),
            'username'   => Auth::user()->username,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LogistikPermintaan::where('id', $request->id)->first();
        return view('logistik.permintaan-logistik.formEdit', [
            'url'           => url('/permintaanlogistik/updateData'),
            'data'          => $data,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
            'username'   => Auth::user()->username,
            'user'          =>Auth::user()->name,
            'editdata'      => 1,
        ]);
    }

  

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'jumlah'     => 'required',
                'kodeBarang'       => 'required',
                'hargaBarang'    => 'required',
                'NoPermintaan'       => 'required',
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
            $bl = LogistikPermintaan::where('permintaan_id', $request->NoPermintaan)
                        ->first();

            if ($request->id) {
                $exist = LogistikPermintaan::where('id', $request->id)->first();
                
                LogistikPermintaan::where('id', $request->id)->update([
                    'nama'                  => $request->nmBarang,
                    'barang_id'            => $request->barang_id,
                    'qty'                   => $request->jumlah,
                    'perkiraan_harga'       => $request->hargaBarang,
                    'harga_satuan'          => $request->hargaSatuan,
                    'updated_by'            => Auth::user()->name,
                    'status_barang'         => 'LAMA',
                    
                ]);
                $this->message = "Data berhasil diubah";
            } else {

                $this->response = LogistikPermintaan::create([
                    'permintaan_id'         => $request->NoPermintaan,
                    'pic'                   => Auth::user()->name,
                    'tgl'                   => date('Y-m-d'),
                    'kUnit'                 => 'K '.Auth::user()->unit_name,
                    'nama'                  => $request->nmBarang,
                    'barang_id'             => $request->barang_id,
                    'barang_kode'           => $request->kodeBarang,
                    'qty'                   => $request->jumlah,
                    'spesifikasi'           => $request->spesifikasi,
                    'perkiraan_harga'       => $request->hargaBarang,
                    'harga_satuan'          => $request->hargaSatuan,
                    'created_by'            => Auth::user()->name,
                    'status_barang'         => 'LAMA',
                    'unit'                  => Auth::user()->unit,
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

    public function insertBaru(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $requestData = json_decode($request->input('data'), true);

            DB::beginTransaction();
            foreach ($requestData['detail'] as $detailData) { 
                $this->response = LogistikPermintaan::create([

                    'permintaan_id'         => $detailData['noPermintaan'],
                    'pic'                   => Auth::user()->unit_name,
                    'qty'                   => $detailData['qty'],  
                    'spesifikasi'           => $detailData['spes'],
                    'tgl'                   => date('Y-m-d'),
                    'kUnit'                 => 'K '.Auth::user()->unit_name,    
                    'nama'                  => $detailData['nmLogistik'],
                    'barang_id'             => 0,
                    'perkiraan_harga'       => $detailData['perkiraan_harga'],
                    'approval'              => 0,
                    'status_barang'         =>'BARU',
                    'created_by'            => Auth::user()->unit_name,
                    'unit'                  => Auth::user()->unit,
                   
                ]);

            }
            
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
                'noPermintaan'  => 'required|numeric',
                'nmLogistik'    => 'required',
                'qty'           => 'required',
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

            $this->response = LogistikPermintaan::where('id', '=', $request->id)->update([
                    'pic'                   => Auth::user()->unit_name,
                    'qty'                   => $request->qty,  
                    'spesifikasi'           => $request->spes,
                    'kUnit'                 => 'K '.Auth::user()->unit_name,    
                    'nama'                  => $request->nmLogistik,
                    'perkiraan_harga'       => $request->perkiraan_harga,
                    'updated_by'            => Auth::user()->unit_name,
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
            $this->response = LogistikPermintaan::where('id', $request->id)
                ->update([
                    'approval'              => 1,
                    'tgl_approval'          => date('Y-m-d H:i:s'),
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

    public function approvedata2(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                'qty_approval'  => 'required',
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
            if ($request->status_barang=='BARU'){
                $this->response = LogistikPermintaan::where('id', $request->id)
                ->update([
                    'approval'              => 3,
                    'qty_approval'          => $request->qty_approval,
                    'tgl_approval'          => date('Y-m-d H:i:s'),
                    'updated_by'            => Auth::user()->name,
                    'perkiraan_harga'       => ($request->qty_approval * $request->brgHarga)
                ]);
            }else {
                    DB::beginTransaction();

                    $unit  = Auth::user()->unit;
                        $bln   = date('m'); 
                        $tgl3  = date('d'); 
                        $thn   = date('Y');
                    
                        $idMutasi = $unit .'-'. $bln . $tgl3 . $thn;
                        $qty_approval = (float) $request->qty_approval;
                        $brgHarga1 = (float) $request->brgHarga;
                        $brgHarga   = $qty_approval * $brgHarga1;
                        $this->response = Logistik_keluar::create([
                            'idMutasi'          => $idMutasi, 
                            'brgKode'           => $request->brgKode,
                            'qty'               => $request->qty_approval,  
                            'tgl_mutasi'        =>  date('Y-m-d'),
                            'unitAwal'          => 0,
                            'unitTujuan'        => Auth::user()->unit,
                            'brgHarga'          => $brgHarga1,
                            'status'            => 1,
                            'approval'          => 3,
                            'approval2_by'      => Auth::user()->name,
                            'approval2_at'      => date('Y-m-d'),
                            'ApprovalKet'       => '-',
                            'created_by'        => Auth::user()->name,
                            'id_asal'           => 0,
                        ]);

                    $this->response = LogistikPermintaan::where('id', $request->id)
                        ->update([
                            'approval'              => 3,
                            'qty_approval'          => $request->qty_approval,
                            'tgl_approvalKL'        => date('Y-m-d H:i:s'),
                            'updated_by'            => Auth::user()->name,
                            'perkiraan_harga'       => ((float)$request->qty_approval * (float)$request->brgHarga)
                        ]);

                        
                        $cekInputLogistik = Inputlogistik::where('brgKode', $request->brgKode)->first();
                        $qtyBrgStock    = $cekInputLogistik['brgStok'] - $request->qty_approval;
                        $qtyKeluar      = $cekInputLogistik['qtyKeluar'] + $request->qty_approval;

                    $this->response = Inputlogistik::where('brgKode', '=', $request->brgKode)
                            ->update([
                                'brgStok'       => $qtyBrgStock,
                                'qtyKeluar'     => $qtyKeluar,
                                'updated_by'    => $request->username,  
                            ]);

                    }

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

    public function approvedata(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                'qty_approval'  => 'required',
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
            $this->response = LogistikPermintaan::where('id', $request->id)
                ->update([
                    'approval'              => 2,
                    'alasan_tolak'          => $request->alasan_tolak,
                    'tgl_approval'          => date('Y-m-d H:i:s'),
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

    public function batalApprove2(Request $request)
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
            $this->response = LogistikPermintaan::where('id', $request->id)
                ->update([
                    'approval'                => 4,
                    'alasan_tolak'              => $request->alasan_tolak,
                    'tgl_approvalKL'            => date('Y-m-d H:i:s'),
                    'updated_by'                => Auth::user()->name,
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
        $user    = Auth::user();
        $oneMonthAgo = Carbon::now()->subMonth();
        if($user->group_id == 1||$user->group_id == 8){
            $table = DB::table('logistik_permintaan')
                    ->select('logistik_permintaan.*')
                    ->where('tgl', '>=', $oneMonthAgo)
                    ->whereIn('approval', [0, 1, 2, 3]);
        }
        else{
            $table = DB::table('logistik_permintaan')
                    ->select('logistik_permintaan.*')
                    ->where('tgl', '>=', $oneMonthAgo)
                    ->where('unit', '>=', $user->unit)
                    ->whereIn('approval', [0, 1, 2, 3]);
        }
        
        return DataTables::of($table)
            ->addColumn('keterangan', function ($data) {
            
                if ($data->approval == 0) {
                    $keterangan = '<center>' .
                        '<td>Belum di ACC logistik</td>' .
                        '</center>';
                } else if ($data->approval == 1) {
                    $keterangan = '<center>' .
                        '<td>ACC Admin</td>' .
                        '</center>';
                }
                else if ($data->approval == 2) {
                    $keterangan = '<center>' .
                        '<td>Tolak Admin Logistik </td>' .
                        '</center>';
                }
                else if ($data->approval == 3) {
                    $keterangan = '<center>' .
                        '<td>ACC Kepala Logistik </td>' .
                        '</center>';
                }
                
                else {
                    $keterangan = '<center><td> Tolak K Logistik</td></center>';
                }
                return $keterangan;
            })
            ->addColumn('qty_approval', function ($data) {
                $user    = Auth::user();
                    if($user->group_id == 1 || $user->group_id == 3 || $user->group_id == 4 || $user->group_id == 6 || $user->group_id == 8){
                            if($data->approval == 0 ||$data->approval == 1)
                        {
                        $qty_approval = '<center>' .
                                    '<td><input type="text" class="form-control" id="qty_approval'.$data->id.'" value='.$data->qty.' name="qty_approval'.$data->id.'" placeholder="Qty Approval" required></td>'.
                                '</center>';
                        }
                        else{
                            $qty_approval='<center>' .
                            '<td><input type="text" class="form-control" id="qty_approval'.$data->id.'" value='.$data->qty.' name="qty_approval'.$data->id.'" placeholder="Qty Approval" required readonly></td>'.
                                '</center>';
                        }
                    }
                    else{
                        $qty_approval='<center>'.$data->qty_approval.'</center>';
                    }
                   
                
                return $qty_approval;
            })

            ->addColumn('btn', function ($data) {
                $user    = Auth::user();
                if( $user->group_id == 3 || $user->group_id == 4 ){
                    if($data->approval < 1){
                        $btn = '<center>' .
                                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                        '<a onclick="approvedata(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve Admin"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                                        '<a onclick="batalApprove(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                                    '</div>' .
                                '</center>';
                            return $btn;
                        } else {
                            $btn = '';
                        }
                }
                else if ( $user->group_id == 6 ) {

                    if($data->approval < 1){
                    $btn = '<center>' .
                        'Admin Logistik' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a onclick="approvedata(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve Admin"><center><i class="icofont icofont-verification-check"></i></center></a>' .
                        '<a onclick="batalApprove(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                        '</div>' .
                        '</center>' .
                        
                        '<center>' .
                        'Kepala logistik' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a onclick="approvedata2(\'' . $data->id . '\', \'' . $data->harga_satuan . '\', \'' . $data->barang_kode . '\', \'' . $data->status_barang . '\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check"></i></center></a>'.

                        '<a onclick="batalApprove2(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak K Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                        '</div>' .
                        '</center>';
                   
                    }
                    else if($data->approval== 1 || $data->approval == 2) {
                        $btn = 
                        '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a onclick="approvedata2(\'' . $data->id . '\', \'' . $data->harga_satuan . '\', \'' . $data->barang_kode . '\', \'' . $data->status_barang . '\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check"></i></center></a>'.

                        '<a onclick="batalApprove2(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak K Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                        '</div>' .
                        '</center>';
                    }
                    else{
                        $btn = '';
                    }
                    return $btn;
                }
                else if($user->group_id == 1  ) {
                 
                    if($data->approval < 1){
                        if ($data->status_barang == 'BARU') {
                            $btn = '<center>'.
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a style="color:white;"' .
                                ' data-bs-toggle="modal"' .
                                ' data-title="Edit Data"' .
                                ' data-post-id="' . $data->id . '"' .
                                ' data-action-url="permintaanlogistik/formEdit"' .
                                ' data-bs-target="#form-modal" class="btn btn-sm btn-success"> Edit</a>'.
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<button class="btn btn-danger btn-sm"' .
                                ' onclick="deleteData(\'' . $data->id . '\');">' .
                                'Batal' .
                                '</button>' .
                                '</div></center> <br/>' .
                                
                                
                                '<center>' .
                                'Admin Logistik' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve Admin"><center><i class="icofont icofont-verification-check"></i></center></a>' .
                                '<a onclick="batalApprove(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                                '</div>' .
                                '</center>' .
                                
                                '<center>' .
                                'Kepala logistik' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata2(\'' . $data->id . '\', \'' . $data->harga_satuan . '\', \'' . $data->barang_kode . '\', \'' . $data->status_barang . '\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check"></i></center></a>'.

                                '<a onclick="batalApprove2(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak K Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                                '</div>' .
                                '</center>';
                        } else {
                            $btn = '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<button class="btn btn-info btn-sm btn-edit">' .
                                'Edit' .
                                '</button>' .
                                '<button class="btn btn-danger btn-sm"' .
                                ' onclick="deleteData(\'' . $data->id . '\');">' .
                                'Batal' .
                                '</button>' .
                                '</div>' .
                                '</center>'.
                                '<center>' .
                                'Admin Logistik' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve Admin"><center><i class="icofont icofont-verification-check"></i></center></a>' .
                                '<a onclick="batalApprove(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                                '</div>' .
                                '</center>' .
                                
                                '<center>' .
                                'Kepala logistik' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata2(\'' . $data->id . '\', \'' . $data->harga_satuan . '\', \'' . $data->barang_kode . '\', \'' . $data->status_barang . '\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check"></i></center></a>'.

                                '<a onclick="batalApprove2(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak K Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                                '</div>' .
                                '</center>';
                        }
                        
                    }
                    else if($data->approval== 1 || $data->approval == 2) {
                        $btn = '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<button class="btn btn-info btn-sm btn-edit">' .
                                'Edit' .
                                '</button>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<button class="btn btn-danger btn-sm"' .
                                ' onclick="deleteData(\'' . $data->id . '\');">' .
                                'Batal' .
                                '</button>' .
                                '</div>' .
                                '</center>'.
                                '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata2(\'' . $data->id . '\', \'' . $data->harga_satuan . '\', \'' . $data->barang_kode . '\', \'' . $data->status_barang . '\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check"></i></center></a>'.

                                '<a onclick="batalApprove2(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak K Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                                '</div>' .
                                '</center>';
                    }
                    else {
                        $btn = '';
                    }
            
                    return $btn;
                }
                
                else{
                    if (in_array($data->approval, [0])) {
                        if ($data->status_barang == 'BARU') {
                            $btn = '<a style="color:white;"' .
                                ' data-bs-toggle="modal"' .
                                ' data-title="Edit Data"' .
                                ' data-post-id="' . $data->id . '"' .
                                ' data-action-url="permintaanlogistik/formEdit"' .
                                ' data-bs-target="#form-modal" class="btn btn-sm btn-success"> Edit</a>';
                        } else {
                            $btn = '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<button class="btn btn-info btn-sm btn-edit">' .
                                'Edit' .
                                '</button>' .
                                '</div>' .
                                '</center>';
                        }
                    } else {
                        $btn = '';
                    }
            
                    $btn .= '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-danger btn-sm"' .
                        ' onclick="deleteData(\'' . $data->id . '\');">' .
                        'Batal' .
                        '</button>' .
                        '</div>' .
                        '</center>';
            
                    return $btn;
                }
            })

            
            
            ->rawColumns(['qty_approval','btn','keterangan'])
            ->make(true);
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
            $this->response = LogistikPermintaan::where('id', '=', $request->id)->delete();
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

    

    

  
}
