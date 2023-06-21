<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Listbarangaset;
use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class PenempatanruanganController extends Controller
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
        $group = Groups::where('id', $user->group_id)->first();
        if($group->name == 'Admin' || $group->name == 'Administrator'){
            $mutasiawal = 1;
        }
        else{
            $mutasiawal = 0;
        }

        return view('aset.penempatanruang.index', ['mutasiawal' => $mutasiawal,]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Listbarangaset::where('lbId', $request->id)->first();
        return view('aset.penempatanruang.form', [
            'url' => url('/penempatanruang/updateData'),
            'data' => $data,
            'editdata' => 1,
        ]);
    }
    
    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'lbId'                  => 'required|numeric',
                'lbUnit_hidden'         => 'required',
                'lbRuangan_hidden'      => 'required',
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

            $this->response = Listbarangaset::where('lbId', '=', $request->lbId)->update([
                'lbRuanganTemp'         => $request->lbRuangan,
                'lbRuanganTempNama'     => $request->lbRuanganNama,
                'lbApproval'            => 0,
                'lbApprovalKet'         => '-',
                'lbApprovalTanggal'     => date('Y-m-d'),
                'updated_by'            => Auth::user()->username,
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $user    = Auth::user();
        $group   = Groups::where('id', $user->group_id)->first();
        if($group->name == 'Admin' || $group->name == 'Administrator' || $group->name == 'Admin Aset' || $group->name == 'Aset & Logistik'){
            $data    = Listbarangaset::with(['barang']);
        }
        else{
            $data    = Listbarangaset::where('lbUnit', '=', Auth::user()->unit)->with(['barang']);
        }

        return DataTables::of($data)
            ->addColumn('ruangan', function ($data) {
                if($data->lbRuangan == ''){
                    $ruangan = '<center>' .
                                '<td>'.$data->lbRuanganTempNama.'</td>'.
                            '</center>';
                }
                else{
                    $ruangan = '<center>' .
                                '<td>'.$data->lbRuanganNama.'</td>'.
                            '</center>';
                }
                return $ruangan;
            })
            ->addColumn('status', function ($data) {
                if($data->lbApproval == 0){
                    $status = '<center>' .
                                '<td>Proses persetujuan aset</td>'.
                            '</center>';
                }
                else if($data->lbApproval == 1){
                    $status = '<center>' .
                                '<td>Telah disetujui aset, proses persetujuan kepala aset</td>'.
                            '</center>';
                }
                else if($data->lbApproval == 2){
                    $status = '<center>' .
                                '<td>Telah ditolak aset, alasan : '.$data->lbApprovalKet.'</td>'.
                            '</center>';
                }
                else if($data->lbApproval == 3){
                    $status = '<center>' .
                                '<td>Telah disetujui kepala aset, barang sudah ditempatkan di ruangan</td>'.
                            '</center>';
                }
                else if($data->lbApproval == 4){
                    $status = '<center>' .
                                '<td>Telah ditolak kepala aset, alasan : '.$data->lbApprovalKet.'</td>'.
                            '</center>';
                }
                else{
                    $status = '<center>' .
                                '<td>-</td>'.
                            '</center>';
                }
                
                return $status;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;"'.
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->lbId . '"' .
                    ' data-action-url="penempatanruang/formEdit/"' .
                    ' data-bs-target="#form-modal"><center><i class="icofont icofont-edit"></i></center></a>'.
                    // '<a onclick="deleteData(\'' . $data->lbId . '\');" style="color:red;"><center><i class="icofont icofont-trash"></i></center></a>'.
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['ruangan','status','btn'])
            ->make(true);
    }
}
