<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Ruangan;
use Exception;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class RuanganController extends Controller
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
        return view('master.ruangan.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        if($user->group_id == 1 ||$user->group_id == 8 || $user->group_id == 2 || $user->group_id == 3 || $user->group_id == 6){
            $editable = 1;
            $unit     = '';
        }
        else{
            $editable = 0;
            $unit     = Auth::user()->unit;
        }

        return view('master.ruangan.form', [
            'editdata' => 0,
            'editable' => $editable,
            'unit'     => $unit,
            'url'      => url('/ruangan/insertData'),
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        if($user->group_id == 1 ||$user->group_id == 8 || $user->group_id == 2 || $user->group_id == 3 || $user->group_id == 6){
            $editable = 1;
            $unit     = '';
        }
        else{
            $editable = 0;
            $unit     = Auth::user()->unit;
        }
        $data = Ruangan::where('id', $request->id)->first();
        return view('master.ruangan.form', [
            'url' => url('ruangan/updateData'),
            'editdata' => 1,
            'editable' => $editable,
            'data' => $data,
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama_ruangan'     => 'required',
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

            $this->response = Ruangan::create([
                'nama'    => $request->nama_ruangan,
                'user_input' => Auth::user()->name,
                'unit_id'   =>$request->unit,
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
                'id_ruangan'      => 'required|numeric',
                'nama_ruangan'    => 'required',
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

            $this->response = Ruangan::where('id', '=', $request->id_ruangan)->update([
                'nama'    => $request->nama_ruangan,
                'user_edit' => Auth::user()->name,
                'unit_id'   =>$request->unit,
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
                'id_ruangan' => 'required|string',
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
            $this->response = Ruangan::where('id', '=', $request->id_ruangan)->delete();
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
       // $data = Ruangan::all();
       $user    = Auth::user();
        if($user->group_id == 1 || $user->group_id == 2 || $user->group_id == 3 || $user->group_id == 6){
            $data = Ruangan::join('barang_unit', 'ruangan.unit_id', '=', 'barang_unit.id')
                ->select('ruangan.*', 'barang_unit.nama as namaunit');
        }
        else{
            $data = Ruangan::join('barang_unit', 'ruangan.unit_id', '=', 'barang_unit.id')
                ->select('ruangan.*', 'barang_unit.nama as namaunit')->where('ruangan.unit_id', '=', Auth::user()->unit);
        }

        
                

        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="ruangan/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteData(\'' . $data->id . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }
}
