<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Pinjambarang;
use App\Models\Listbarangaset;
use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class FormKembaliController extends Controller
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
        if($user->group_id == 1 || $user->group_id == 2 || $user->group_id == 3){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }

        return view('aset.formkembali.index', [
            'validasi' => $validasi,
        ]);
    }

    public function formValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Pinjambarang::where('pinjApproval', '=', 0)->get();
        return view('aset.formkembali.validasi', [
            'url' => url('/formkembali/validasiData'),
            'idaset'=> '', 
        ]);
    }

    public function triggerKembali(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'   => 'required',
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
            $this->response = Pinjambarang::where('pinjId', '=', $request->id)->update([
                'pinjApproval'      => 5,
                'pinjApprovalKet'   => '-',
                'pinjApprovalTgl'   => date('Y-m-d'),
                'updated_by'        => Auth::user()->username,
            ]);

            $this->message = "Data berhasil diproses";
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
        $user    = Auth::user();
        if($user->group_id == 1 || $user->group_id == 2 || $user->group_id == 3 || $user->group_id == 6){
            $data = Pinjambarang::whereIn('pinjApproval', [3,5,6,7,8,9])->with(['listbarang']);
        }
        else{
            $data    = Pinjambarang::whereIn('pinjApproval', [3,5,6,7,8,9])->where('pinjUnitTujuan', '=', Auth::user()->unit)->with(['listbarang']);
        }
        
        return DataTables::of($data)
            ->addColumn('status', function ($data) {
                if($data->pinjApproval == 3){
                    $status = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<button class="btn btn-info" ' .
                            'onclick="TriggerKembali(\'' . $data->pinjId . '\');">'.
                            'Kembalikan' .
                            '</button>' .
                            '</div>' .
                            '</center>';
                }
                else if($data->pinjApproval == 5){
                    $status = '<center>' .
                                '<td>Proses persetujuan aset</td>'.
                            '</center>';
                }
                else if($data->pinjApproval == 6){
                    $status = '<center>' .
                                '<td>Telah disetujui aset, proses persetujuan kepala aset</td>'.
                            '</center>';
                }
                else if($data->pinjApproval == 7){
                    $status = '<center>' .
                                '<td>Telah ditolak aset, alasan : '.$data->pinjApprovalKet.'</td>'.
                            '</center>';
                }
                else if($data->pinjApproval == 8){
                    $status = '<center>' .
                                '<td>Telah disetujui kepala aset, barang sudah dikembalikan ke unit '.$data->pinjUnitNama.'</td>'.
                            '</center>';
                }
                else if($data->pinjApproval == 9){
                    $status = '<center>' .
                                '<td>Telah ditolak kepala aset, alasan : '.$data->pinjApprovalKet.'</td>'.
                            '</center>';
                }
                
                return $status;
            })
            ->rawColumns(['status'])
            ->make(true);
    }

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Pinjambarang::whereIn('pinjApproval', [5,6])->with(['listbarang']);
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                if($data->pinjApproval == 5){
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a onclick="approvedata(\'' . $data->pinjId . '\', 1, \'' . $data->pinjIdListBrg . '\');" style="color:green;margin-right:10px;font-size:20px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                        '<a onclick="rejectdata(\'' . $data->pinjId . '\', 1, \'' . $data->pinjIdListBrg . '\');" style="color:red;font-size:20px;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                    '</div>' .
                    '</center>';
                    return $btn;
                }
                else{
                    return '';
                }
                
            })
            ->addColumn('btn2', function ($data) {
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->pinjId . '\', 2, \'' . $data->pinjIdListBrg . '\');" style="color:green;margin-right:10px;font-size:20px;" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->pinjId . '\', 2, \'' . $data->pinjIdListBrg . '\');" style="color:red;font-size:20px;" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn', 'btn2'])
            ->make(true);
    }

    public function approveData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();
            if($request->role == 1){
                $this->response = Pinjambarang::where('pinjId', '=', $request->id)->update([
                    'pinjApproval'      => 6,
                    'pinjApprovalKet'   => '-',
                    'pinjApprovalTgl'   => date('Y-m-d'),
                    'updated_by'        => Auth::user()->username,
                ]);
            }
            else{
                $this->response = Pinjambarang::where('pinjId', '=', $request->id)->update([
                    'pinjApproval'       => 8,
                    'pinjApprovalKet'    => '-',
                    'pinjApprovalTgl'   => date('Y-m-d'),
                    'updated_by'        => Auth::user()->username,
                ]);

                $getdata        = Pinjambarang::where('pinjId', '=', $request->id)->first();
                $this->response = Listbarangaset::where('lbId', '=', $request->idlist)->update([
                    'lbStatusPinjam'    => 0,
                    'lbPinjamUnit'      => 0,
                    'lbPinjamUnitNama'  => '-',
                    'updated_by'        => Auth::user()->username,
                ]);
            }
            
            $this->message = "Data berhasil diterima";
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

    public function rejectData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();
            if($request->role == 1){
                $this->response = Pinjambarang::where('pinjId', '=', $request->id)->update([
                    'pinjApproval'        => 7,
                    'pinjApprovalKet'     => $request->ket,
                    'pinjApprovalTgl'     => date('Y-m-d'),
                    'updated_by'          => Auth::user()->username,
                ]);
            }
            else{
                $this->response = Pinjambarang::where('pinjId', '=', $request->id)->update([
                    'pinjApproval'        => 9,
                    'pinjApprovalKet'     => $request->ket,
                    'pinjApprovalTgl'     => date('Y-m-d'),
                    'updated_by'          => Auth::user()->username,
                ]);
            }
            
            $this->message = "Data berhasil ditolak";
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
