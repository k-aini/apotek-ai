<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Logistik_keluar;
use App\Models\Mutasilogistik;
use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class PenempatanLogistikController extends Controller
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
        return view('logistik.penempatanruang.index', []);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Logistik_keluar::where('id', $request->id)->first();
        return view('logistik.penempatanruang.form', [
            'url' => url('/penempatanlogistik/updateData'),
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
                'lbId'              => 'required|numeric',
                'lbUnit_hidden'     => 'required',
                'lbRuangan_hidden'  => 'required',
                'harga'              => 'required',
                'qty'              => 'required',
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
            $getlogistik = Logistik_keluar::where('id', '=', $request->lbId)->first();

            $this->response = Logistik_keluar::where('id', '=', $request->lbId)->update([
                'ApprovalKet'       => '-',
                'updated_by'        => Auth::user()->name,
                'qty'               =>($getlogistik->qty)-($request->qty), 
                'brgHarga'          =>($getlogistik->brgHarga)-($request->harga),
            ]);
            
            $this->response = Logistik_keluar::create([
                'idMutasi'          =>$getlogistik->idMutasi,
                'brgKode'           =>$getlogistik->brgKode,
                'status'            =>1,
                'unitAwal'          =>$getlogistik->unitAwal,
                'unitTujuan'        =>$getlogistik->unitTujuan,
                'ruangan'           =>$request->lbRuangan,
                'qty'               =>$request->qty,
                'tgl_mutasi'        =>date('Y-m-d'),
                'approval'          =>0,
                'brgHarga'          =>$request->harga,
                'ApprovalKet'       =>'-',
                'd_masuk'           =>$getlogistik->id_masuk,
                'created_by'        =>auth::user()->name,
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
        if($user->group_id == 1 || $user->group_id == 3|| $user->group_id == 4 || $user->group_id == 6){
            $data    = Mutasilogistik::select('*')
                        ->where('statusid','=',1)
                        // ->where('approvalid','=',3)
                        ->where('qty','>',0);
        }
        else{
            $data    = Mutasilogistik::where('unitTujuan', '=', Auth::user()->unit)
            ->where('statusid','=',1)
            // ->where('approvalid','=',3)
            ->where('qty','>',0);
        }

        return DataTables::of($data)
            
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;"'.
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="penempatanlogistik/formEdit"' .
                    ' data-bs-target="#form-modal"><center><i class="icofont icofont-edit"></i></center></a>'.
                    // '<a onclick="deleteData(\'' . $data->lbId . '\');" style="color:red;"><center><i class="icofont icofont-trash"></i></center></a>'.
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }
}
