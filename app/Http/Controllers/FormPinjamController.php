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

class FormPinjamController extends Controller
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

        return view('aset.formpinjam.index', [
            'validasi' => $validasi,
        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $user = Auth::user();
        if($user->group_id == 1 || $user->group_id == 2 || $user->group_id == 3 || $user->group_id == 6){
            $barang = Listbarangaset::all();
        }
        else{
            $barang = Listbarangaset::where('lbUnit', '=', $user->unit)->get();
        }
        return view('aset.formpinjam.form', [
            'url' => url('/formpinjam/insertData'),
            'brg' => $barang,
            'editdata'   => 0,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Pinjambarang::where('pinjId', $request->id)->first();
        return view('aset.formpinjam.form', [
            'url' => url('/formpinjam/updateData'),
            'data' => $data,
            'editdata' => 1,
        ]);
    }

    public function formValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Pinjambarang::where('pinjApproval', '=', 0)->get();
        return view('aset.formpinjam.validasi', [
            'url' => url('/formpinjam/validasiData'),
            'idaset'=> '', 
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'pinjKdBrgMutasi'   => 'required',
                'pinjNmBarang'      => 'required',
                'pinjUnit'          => 'required',
                'pinjUnitNama'      => 'required',
                'pinjIdListBrg'     => 'required',
                'pinjUnitTujuanNama'=> 'required',
                'pinjUnitTujuan'    => 'required',
                'pinjTanggal'       => 'required',
                'pinjKodePinjam'    => 'required',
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
            $this->response = Pinjambarang::create([
                'pinjKdBrgMutasi'         => $request->pinjKdBrgMutasi,
                'pinjNmBarang'            => $request->pinjNmBarang,
                'pinjUnit'                => $request->pinjUnit,
                'pinjUnitNama'            => $request->pinjUnitNama,
                'pinjIdListBrg'           => $request->pinjIdListBrg,
                'pinjUnitTujuanNama'      => $request->pinjUnitTujuanNama,
                'pinjUnitTujuan'          => $request->pinjUnitTujuan,
                'pinjTanggal'             => $request->pinjTanggal,
                'pinjKodePinjam'          => $request->pinjKodePinjam,
                'pinjStatusKembali'       => 0,
                'pinjApproval'            => 0,
                'created_by'              => Auth::user()->username,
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
            $this->response = Pinjambarang::where('pinjId', '=', $request->id)->delete();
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
        $user    = Auth::user();
        if($user->group_id == 1 || $user->group_id == 2 || $user->group_id == 3 || $user->group_id == 6){
            $data = Pinjambarang::with(['listbarang']);
        }
        else{
            $data    = Pinjambarang::where('pinjUnit', '=', Auth::user()->unit)->with(['listbarang']);
        }
        
        return DataTables::of($data)
            ->addColumn('status', function ($data) {
                if($data->pinjApproval == 0){
                    $status = '<center>' .
                                '<td>Proses persetujuan aset</td>'.
                            '</center>';
                }
                else if($data->pinjApproval == 1){
                    $status = '<center>' .
                                '<td>Telah disetujui aset, proses persetujuan kepala aset</td>'.
                            '</center>';
                }
                else if($data->pinjApproval == 2){
                    $status = '<center>' .
                                '<td>Telah ditolak aset, alasan : '.$data->pinjApprovalKet.'</td>'.
                            '</center>';
                }
                else if($data->pinjApproval == 3){
                    $status = '<center>' .
                                '<td>Telah disetujui kepala aset, barang sudah dipinjamkan ke unit '.$data->pinjUnitTujuanNama.'</td>'.
                            '</center>';
                }
                else if($data->pinjApproval == 4){
                    $status = '<center>' .
                                '<td>Telah ditolak kepala aset, alasan : '.$data->pinjApprovalKet.'</td>'.
                            '</center>';
                }
                
                return $status;
            })
            ->rawColumns(['status'])
            ->make(true);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $kdpj = !empty($request->kdpj) ? substr($request->kdpj, 0, strrpos($request->kdpj, '-')) : 'ITKSH3SMG';
        $data = Pinjambarang::where('pinjKodePinjam', 'like', '%'.$kdpj.'%');
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-danger btn-sm" ' .
                    'onclick="deleteDataForm(\'' . $data->pinjId . '\');">'.
                    'Hapus' .
                    '</button>' .
                    '</div>' .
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
        $data = Pinjambarang::whereIn('pinjApproval', [0,1])->with(['listbarang']);
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                if($data->pinjApproval == 0){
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
                    'pinjApproval'      => 1,
                    'pinjApprovalKet'   => '-',
                    'pinjApprovalTgl'   => date('Y-m-d'),
                    'updated_by'        => Auth::user()->username,
                ]);
            }
            else{
                $this->response = Pinjambarang::where('pinjId', '=', $request->id)->update([
                    'pinjApproval'       => 3,
                    'pinjApprovalKet'    => '-',
                    'pinjApprovalTgl'   => date('Y-m-d'),
                    'updated_by'        => Auth::user()->username,
                ]);

                $getdata        = Pinjambarang::where('pinjId', '=', $request->id)->first();
                $this->response = Listbarangaset::where('lbId', '=', $request->idlist)->update([
                    'lbStatusPinjam'    => 1,
                    'lbPinjamUnit'      => $getdata->pinjUnitTujuan,
                    'lbPinjamUnitNama'  => $getdata->pinjUnitTujuanNama,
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
                    'pinjApproval'        => 2,
                    'pinjApprovalKet'     => $request->ket,
                    'pinjApprovalTgl'     => date('Y-m-d'),
                    'updated_by'          => Auth::user()->username,
                ]);
            }
            else{
                $this->response = Pinjambarang::where('pinjId', '=', $request->id)->update([
                    'pinjApproval'        => 4,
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
