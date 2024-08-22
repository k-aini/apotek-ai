<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\MutuJenis;
use App\Models\MutuTipe;
use App\Models\MutuJenisSub;
use App\Models\BarangSatuan;
use App\Models\MutuUnit;
use Yajra\DataTables\DataTables;
use Exception;
use Illuminate\Validation\Rule;

class MutuMasterController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $res_code = 200;
    protected $code = 202;
    protected $response = array();
    protected $stat;
    protected $satuan;

    public function __construct()
    {
        $this->middleware('auth');
        $this->stat = [
            'Aktif',
            'Tidak',
        ];
        $this->satuan = [
            'Ml',
            'Gr',
        ];
    }
    

    public function index()
    {
        return view('master.mutu.index', []);
    }

    public function formAdd(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.mutu.form', [
            'url' => url('/mutu_master/insertData'),
            'stat' => $this->stat,
            'satuan' => BarangSatuan::all(),
        ]);
    }

    public function formAddTipe(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.mutu.formTipe', [
            'url' => url('/mutu_master/insertDataTipe'),
            'stat' => $this->stat,
            'satuan' => BarangSatuan::all(),
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = MutuJenis::where('id', $request->id)->first();
        return view('master.mutu.form', [
            'url' => url('/mutu_master/updateData'),
            'stat' => $this->stat,
            'data' => $data,
        ]);
    }

    public function formEditTipe(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = MutuTipe::where('id', $request->id)->first();
        return view('master.mutu.formTipe', [
            'url' => url('/mutu_master/updateDataTipe'),
            'stat' => $this->stat,
            'data' => $data,
        ]);
    }


    public function formAddUnit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.mutu.formUnit', [
            'url' => url('/mutu_master/insertDataUnit'),
        ]);
    }

    public function formEditUnit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = MutuUnit::where('id', $request->id)->first();
        return view('master.mutu.formUnit', [
            'url' => url('/mutu_master/updateDataUnit'),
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
                'nama' => 'required|string|unique:mutuJenis',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->res_code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], 200);
            }
            
            DB::beginTransaction();
                if($request->stat=='Aktif'){
                    $status=1;
                }
                else{
                    $status=0;
                }
            $this->response = MutuJenis::create([
                'nama'              => $request->nama,
                'aktif'             => $status,
                'created_by'        => Auth::user()->name,
            ]);

            $this->message = "Data berhasil disimpan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
            
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], 200);
    }

    public function insertDataTipe(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|unique:mutuTipe',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->res_code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], 200);
            }
            
            DB::beginTransaction();
                if($request->stat=='Aktif'){
                    $status=1;
                }
                else{
                    $status=0;
                }
            $this->response = MutuTipe::create([
                'nama'              => $request->nama,
                'aktif'             => $status,
                'created_by'        => Auth::user()->name,
            ]);

            $this->message = "Data berhasil disimpan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
            
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], 200);
    }

    public function insertDataUnit(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama'                  => 'required|string|unique:mutuUnit',
                // 'nama_unit_barang'      => 'required',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->res_code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], 200);
            }
            DB::beginTransaction();

            $this->response = MutuUnit::create([
                'nama'    => $request->nama,
                'user_input'=>Auth::user()->name,
                'created_unit'  =>auth::user()->unit,
            ]);

            $this->message = "Data berhasil disimpan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
            
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], 200);
    }


    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama' => ['required', 'string', 'max:255', Rule::unique('mutuJenis')->ignore($request->id)],
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->res_code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], 200);
            }
            DB::beginTransaction();
            if($request->stat=='Aktif'){
                $status=1;
            }
            else{
                $status=0;
            }

            $this->response = MutuJenis::where('id', '=', $request->id)->update([
                'nama'                  => $request->nama,
                'aktif'                 => $status,
                'updated_by'            =>Auth::user()->name,
            ]);

            $this->message = "Data berhasil diupdate";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
            
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], 200);
    }

    public function updateDataTipe(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama' => ['required', 'string', 'max:255', Rule::unique('mutuTipe')->ignore($request->id)],
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->res_code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], 200);
            }
            DB::beginTransaction();
            if($request->stat=='Aktif'){
                $status=1;
            }
            else{
                $status=0;
            }

            $this->response = MutuTipe::where('id', '=', $request->id)->update([
                'nama'                  => $request->nama,
                'aktif'                 => $status,
                'updated_by'            =>Auth::user()->name,
            ]);

            $this->message = "Data berhasil diupdate";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
            
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], 200);
    }

    public function updateDataUnit(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id_unit_barang'        => 'required|numeric',
                'nama'                  => 'required|string|unique:mutuUnit',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->res_code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], 200);
            }
            DB::beginTransaction();

            $this->response = MutuUnit::where('id', '=', $request->id_unit_barang)->update([
                'nama'    => $request->nama,
                'user_edit'=>auth::user()->name,
            ]);

            $this->message = "Data berhasil diupdate";
            DB::commit();
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
            
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], 200);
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
                $this->res_code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], $this->res_code);
            }
            
            DB::beginTransaction();
            $this->response = MutuJenis::where('id', '=', $request->id)->update([
                 'aktif'        =>0
                ,'updated_by'   =>auth::user()->name
            ]);

            $this->message = "Data berhasil dinonaktifkan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], $this->res_code);
    }

    public function nonaktifDataTipe(Request $request)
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
                $this->res_code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], $this->res_code);
            }
            
            DB::beginTransaction();
            $this->response = MutuTipe::where('id', '=', $request->id)->update([
                 'aktif'        =>0
                ,'updated_by'   =>auth::user()->name
            ]);

            $this->message = "Data berhasil dinonaktifkan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], $this->res_code);
    }

    public function deleteDataUnit(Request $request)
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
            $this->response = MutuUnit::where('id', '=', $request->id)->delete();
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

 

    public function aktifkanData(Request $request)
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
                $this->res_code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], $this->res_code);
            }
            
            DB::beginTransaction();
            $this->response = MutuJenis::where('id', '=', $request->id)->update([
                 'aktif'        =>1
                ,'updated_by'   =>auth::user()->name
            ]);

            $this->message = "Data berhasil Diaktifkan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], $this->res_code);
    }

    public function aktifkanDataTipe(Request $request)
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
                $this->res_code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], $this->res_code);
            }
            
            DB::beginTransaction();
            $this->response = MutuTipe::where('id', '=', $request->id)->update([
                 'aktif'        =>1
                ,'updated_by'   =>auth::user()->name
            ]);

            $this->message = "Data berhasil Diaktifkan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], $this->res_code);
    }

  

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = MutuJenis::all();
        return DataTables::of($table)
            ->addColumn('status', function($data) {
                return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .

                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="mutu_master/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>';

                if($data->aktif==1){
                    $btn .= '<button class="btn btn-danger btn-sm"' .
                        ' onclick="nonaktifData(\'' . $data->id . '\');">' .
                        'Non Aktifkan' .
                        '</button>';
                } else {
                    $btn .= '<button class="btn btn-success btn-sm"' .
                        ' onclick="aktifkanData(\'' . $data->id . '\');">' .
                        'Aktifkan' .
                        '</button>';
                }

                $btn .= '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn','status'])
            ->make(true);
    }

    public function tableMainTipe(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = MutuTipe::all();
        return DataTables::of($table)
            ->addColumn('status', function($data) {
                return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="mutu_master/formEditTipe"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>';

                if($data->aktif==1){
                    $btn .= '<button class="btn btn-danger btn-sm"' .
                        ' onclick="nonaktifDataTipe(\'' . $data->id . '\');">' .
                        'Non Aktifkan' .
                        '</button>';
                } else {
                    $btn .= '<button class="btn btn-success btn-sm"' .
                        ' onclick="aktifkanDataTipe(\'' . $data->id . '\');">' .
                        'Aktifkan' .
                        '</button>';
                }

                $btn .= '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn','status'])
            ->make(true);
    }

    public function tableMainUnit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = MutuUnit::all();
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="mutu_master/formEditUnit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteDataUnit(\'' . $data->id . '\');">' .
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
