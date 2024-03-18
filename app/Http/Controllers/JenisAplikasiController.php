<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\ItTroubleJenisAplikasi;
use Exception;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class JenisAplikasiController extends Controller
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
        return view('master.jenis-aplikasi.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.jenis-aplikasi.form', [
            'url' => url('/jenis-aplikasi/insertData'),
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = ItTroubleJenisAplikasi::where('id', $request->id)->first();
        return view('master.jenis-aplikasi.form', [
            'url' => url('/jenis-aplikasi/updateData'),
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
                'nama_aplikasi'     => 'required',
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

            $this->response = ItTroubleJenisAplikasi::create([
                'nama'          => $request->nama_aplikasi,
                'aktif'        =>1,
                'created_by'    =>Auth::user()->name,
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
                'id'                => 'required|numeric',
                'nama_aplikasi'     => 'required',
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

            $this->response = ItTroubleJenisAplikasi::where('id', '=', $request->id)->update([
                'nama'          => $request->nama_aplikasi,
                'updated_by'   =>auth::user()->name,
                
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

    public function aktifData(Request $request)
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
            $this->response = ItTroubleJenisAplikasi::where('id', '=', $request->id)->update([
                'aktif'         => 1,
                'updated_by'   =>auth::user()->name,
                
            ]);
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

    public function nonaktifData(Request $request)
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
            $this->response = ItTroubleJenisAplikasi::where('id', '=', $request->id)->update([
                'aktif'         => 0,
                'updated_by'   =>auth::user()->name,
                
            ]);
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
        $data = ItTroubleJenisAplikasi::all();;
        return DataTables::of($data)
            ->addColumn('status', function ($data) {
                if($data->aktif==1){
                    $status = 'Aktif';
                }
                else{
                    $status= 'Non Aktif';
                }
                
                return $status;
            })

            ->addColumn('btn', function ($data) {
                
                    if($data->aktif==1){
                        $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Edit Data"' .
                        ' data-post-id="' . $data->id . '"' .
                        ' data-action-url="jenis-aplikasi/formEdit"' .
                        ' data-bs-target="#form-modal">' .
                        'Edit' .
                        '</button>'.
                        '<button class="btn btn-danger btn-sm"' .
                        'onclick="nonaktifData(\'' . $data->id . '\');">' .
                        'Non Aktifkan' .
                        '</button>' .
                        '</div>' .
                        '</center>';
                    }
                    else{
                        $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="jenis-aplikasi/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '</button>'.
                        '<button class="btn btn-danger btn-sm"' .
                        'onclick="aktifData(\'' . $data->id . '\');">' .
                        'Aktifkan' .
                        '</button>' .
                        '</div>' .
                        '</center>';
                    }
                    
                return $btn;
            })
            ->rawColumns(['btn','status'])
            ->make(true);
    }
}
