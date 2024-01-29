<?php

namespace App\Http\Controllers;
use App\CustomClass\CodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\CekPerangkat;
use App\Models\JenisCek;
use Exception;
use Yajra\DataTables\DataTables;

class MaintenaceController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $stat;

    public function __construct()
    {
        $this->middleware('auth');
        $this->stat = [
            'Aktif',
            'Tidak',
        ];
    }

    public function index()
    {
        return view('it.maintenace.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = DB::table('vwmaintenance')
                ->where('brgId', $request->id)->first();
        return view('it.maintenace.form', [
            'url' => url('/maintenace/insertData'),
            'data' => $data,
            'id'    =>$data->brgId,
            'nama'  =>$data->brgNama,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = JenisCek::where('id', $request->id)->first();
        return view('it.maintenace.form', [
            'url' => url('/maintenace/updateData'),
            'data' => $data,
        ]);
    }

    public function formSubMenu(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('it.maintenace.formSubMenu', [
            'url'       => url('/maintenace/submitSubMenu'),
            'jenis_id'  => $request->id,
            'stat' => $this->stat,
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama'     => 'required',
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

            $this->response = JenisCek::create([
                'nama'                  => $request->nama,
                'user_input'            => Auth::user()->name,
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
                'id'      => 'required|numeric',
                'nama'    => 'required',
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

            $this->response = JenisCek::where('id', '=', $request->id)->update([
                'nama'                      => $request->nama,
                'user_update'               => Auth::user()->name,
               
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

    public function submitSubMenu(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama'      => 'required|string|unique:itCekPerangkat',
                'stat'    => 'required',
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
            $exist = CekPerangkat::where('id', $request->id)->first();
            if($exist){
                $this->response = CekPerangkat::where('id', $request->id)
                ->update([
                    'jenis_id'          => $request->jenis_id,
                    'nama'              => $request->nama,
                    'status'            => $request->stat,
                    'user_input'        => Auth::user()->name,
                ]);
                $this->message = "Data berhasil diupdate";
            }else{
                 //dd($request->satuan);
                $this->response = CekPerangkat::create([
                    'jenis_id'          => $request->jenis_id,
                    'nama'              => $request->nama,
                    'status'            => $request->stat,
                    'user_input'        => Auth::user()->name,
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


    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = DB::table('vwmaintenance')
                    ->get();
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Mantenance "' .
                    ' data-post-id="' . $data->brgId . '"' .
                    ' data-action-url="maintenace/formAdd"' .
                    ' data-bs-target="#form-modal">' .
                    'Maintenance' .
                    '</button>' .
                    '<button class="btn btn-success btn-sm"' .
                    ' onclick="approvalData(\'' . $data->id . '\');">' .
                    'Approval' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        // $table = DB::table('itJenisBersih')
        //         ->where('nama', $request->nama)       
        //         ->get();

        $table = DB::table('vwmaintenance')
                ->where('brgId', $request->id)
                ->get();
      
     
        return DataTables::of($table)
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
            ->addColumn('stat', function ($data) {
                $status = $data->status == 1 ? 'Aktif' : 'Tidak Aktif';
                return $status;
            })
            ->rawColumns(['btn', 'stat'])
            ->make(true);

    }

}
