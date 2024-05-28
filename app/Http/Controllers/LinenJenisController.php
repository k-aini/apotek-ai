<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\LinenJenis;
use App\Models\LinenBahan;
use App\Models\LinenFormula;
use App\Models\LinenMesin;
use App\Models\LinenJenisSub;
use App\Models\LinenBahanSub;
use App\Models\LinenFormulaSub;
use App\Models\BarangSatuan;
use App\Models\LinenGolongan;
use Yajra\DataTables\DataTables;
use Exception;
use Illuminate\Validation\Rule;

class LinenJenisController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $res_code = 200;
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
        return view('master.linen-jenis.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.linen-jenis.form', [
            'url' => url('/linenJenis/insertData'),
            'stat' => $this->stat,
            'satuan' => BarangSatuan::all(),
        ]);
    }

    public function formAddBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.linen-jenis.formBahan', [
            'url' => url('/linenJenis/insertDataBahan'),
            'stat' => $this->stat,
            'satuan' => BarangSatuan::all(),
        ]);
    }

    public function formAddFormula(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.linen-jenis.formFormula', [
            'url' => url('/linenJenis/insertDataFormula'),
            'stat' => $this->stat,
            'satuan' => BarangSatuan::all(),
        ]);
    }

    public function formAddMesin(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.linen-jenis.formMesin', [
            'url' => url('/linenJenis/insertDataMesin'),
            'stat' => $this->stat,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LinenJenis::where('kode', $request->id)->first();
        return view('master.linen-jenis.form', [
            'url' => url('/linenJenis/updateData'),
            'stat' => $this->stat,
            'data' => $data,
        ]);
    }

    public function formEditBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LinenBahan::where('kode', $request->id)->first();
        return view('master.linen-jenis.formBahan', [
            'url' => url('/linenJenis/updateDataBahan'),
            'stat' => $this->stat,
            'data' => $data,
        ]);
    }

    public function formEditFormula(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LinenFormula::where('kode', $request->id)->first();
        return view('master.linen-jenis.formFormula', [
            'url' => url('/linenJenis/updateDataFormula'),
            'stat' => $this->stat,
            'data' => $data,
        ]);
    }

    public function formEditMesin(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LinenMesin::where('mesin_kode', $request->id)->first();
        return view('master.linen-jenis.formMesin', [
            'url' => url('/linenJenis/updateDataMesin'),
            'stat' => $this->stat,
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
                'jenis_nama' => 'required|string|unique:linenJenis',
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
            $this->response = LinenJenis::create([
                'jenis_nama'      => $request->jenis_nama,
                'kode'            => now()->format('Ymd-His'),
                'aktif'           => $status,
                'created_by'      => Auth::user()->name,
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

    public function insertDataBahan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'bahan_nama' => 'required|string|unique:linenBahan',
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
            $this->response = LinenBahan::create([
                'bahan_nama'      => $request->bahan_nama,
                'kode'            => now()->format('Ymd-His'),
                'aktif'           => $status,
                'created_by'      => Auth::user()->name,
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

    public function insertDataFormula(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'formula_nama' => 'required|string|unique:linenFormula',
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
            $this->response = LinenFormula::create([
                'formula_nama'    => $request->formula_nama,
                'kode'            => now()->format('Ymd-His'),
                'aktif'           => $status,
                'created_by'      => Auth::user()->name,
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

    public function insertDataMesin(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'mesin_nama' => 'required|string|unique:linenMesin',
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
            $this->response = LinenMesin::create([
                'mesin_nama'            => $request->mesin_nama,
                'mesin_kode'            => now()->format('Ymd-His'),
                'aktif'                 => $status,
                'created_by'            => Auth::user()->name,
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
                // 'kode' => ['required', 'string', 'max:10', Rule::unique('gizimenu')->ignore($request->id)],
                'jenis_nama' => ['required', 'string', 'max:255', Rule::unique('linenJenis')->ignore($request->id)],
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

            $this->response = LinenJenis::where('id', '=', $request->id)->update([
                'jenis_nama'          => $request->jenis_nama,
                'aktif'                => $status,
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

    public function updateDataBahan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'bahan_nama' => ['required', 'string', 'max:255', Rule::unique('linenBahan')->ignore($request->id)],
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

            $this->response = LinenBahan::where('id', '=', $request->id)->update([
                'bahan_nama'          => $request->bahan_nama,
                'aktif'                => $status,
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

    public function updateDataFormula(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'formula_nama' => ['required', 'string', 'max:255', Rule::unique('linenFormula')->ignore($request->id)],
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

            $this->response = LinenFormula::where('id', '=', $request->id)->update([
                'formula_nama'          => $request->formula_nama,
                'aktif'                => $status,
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

    public function updateDataMesin(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                // 'kode' => ['required', 'string', 'max:10', Rule::unique('gizimenu')->ignore($request->id)],
                'mesin_nama' => ['required', 'string', 'max:255', Rule::unique('linenMesin')->ignore($request->id)],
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

            $this->response = LinenMesin::where('id', '=', $request->id)->update([
                'mesin_nama'          => $request->mesin_nama,
                'aktif'                => $status,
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
            $this->response = LinenJenis::where('kode', '=', $request->id)->update([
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

    public function nonaktifDataBahan(Request $request)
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
            $this->response = LinenBahan::where('kode', '=', $request->id)->update([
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

    public function nonaktifDataFormula(Request $request)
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
            $this->response = LinenFormula::where('kode', '=', $request->id)->update([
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

    public function nonaktifDataMesin(Request $request)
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
            $this->response = LinenMesin::where('mesin_kode', '=', $request->id)->update([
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
            $this->response = LinenJenis::where('kode', '=', $request->id)->update([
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

    public function aktifkanDataBahan(Request $request)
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
            $this->response = LinenBahan::where('kode', '=', $request->id)->update([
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

    public function aktifkanDataFormula(Request $request)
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
            $this->response = LinenFormula::where('kode', '=', $request->id)->update([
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

    public function aktifkanDataMesin(Request $request)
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
            $this->response = LinenMesin::where('mesin_kode', '=', $request->id)->update([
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
        $table = LinenJenis::all();
        return DataTables::of($table)
            ->addColumn('status', function($data) {
                return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Sub Jenis Linen : ' . $data->jenis_nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="linenJenis/formSubMenu"' .
                    ' data-bs-target="#form-modal">' .
                    'Sub Menu' .
                    '</button>' .

                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->jenis_nama . '"' .
                    ' data-post-id="' . $data->kode . '"' .
                    ' data-action-url="linenJenis/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>';

                if($data->aktif==1){
                    $btn .= '<button class="btn btn-danger btn-sm"' .
                        ' onclick="nonaktifData(\'' . $data->kode . '\');">' .
                        'Non Aktifkan' .
                        '</button>';
                } else {
                    $btn .= '<button class="btn btn-success btn-sm"' .
                        ' onclick="aktifkanData(\'' . $data->kode . '\');">' .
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

    public function tableMainBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = LinenBahan::all();
        return DataTables::of($table)
            ->addColumn('status', function($data) {
                return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Sub Bahan Linen : ' . $data->bahan_nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="linenJenis/formSubBahan"' .
                    ' data-bs-target="#form-modal">' .
                    'Sub Menu' .
                    '</button>' .

                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->bahan_nama . '"' .
                    ' data-post-id="' . $data->kode . '"' .
                    ' data-action-url="linenJenis/formEditBahan"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>';

                if($data->aktif==1){
                    $btn .= '<button class="btn btn-danger btn-sm"' .
                        ' onclick="nonaktifDataBahan(\'' . $data->kode . '\');">' .
                        'Non Aktifkan' .
                        '</button>';
                } else {
                    $btn .= '<button class="btn btn-success btn-sm"' .
                        ' onclick="aktifkanDataBahan(\'' . $data->kode . '\');">' .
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

    public function tableMainFormula(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = LinenFormula::all();
        return DataTables::of($table)
            ->addColumn('status', function($data) {
                return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Sub Formula Linen : ' . $data->formula_nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="linenJenis/formSubFormula"' .
                    ' data-bs-target="#form-modal">' .
                    'Sub Menu' .
                    '</button>' .

                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->formula_nama . '"' .
                    ' data-post-id="' . $data->kode . '"' .
                    ' data-action-url="linenJenis/formEditFormula"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>';

                if($data->aktif==1){
                    $btn .= '<button class="btn btn-danger btn-sm"' .
                        ' onclick="nonaktifDataFormula(\'' . $data->kode . '\');">' .
                        'Non Aktifkan' .
                        '</button>';
                } else {
                    $btn .= '<button class="btn btn-success btn-sm"' .
                        ' onclick="aktifkanDataFormula(\'' . $data->kode . '\');">' .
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

    public function tableMainMesin(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = LinenMesin::all();
        return DataTables::of($table)
            ->addColumn('status', function($data) {
                return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->mesin_nama . '"' .
                    ' data-post-id="' . $data->mesin_kode . '"' .
                    ' data-action-url="linenJenis/formEditMesin"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>';

                if($data->aktif==1){
                    $btn .= '<button class="btn btn-danger btn-sm"' .
                        ' onclick="nonaktifDataMesin(\'' . $data->mesin_kode . '\');">' .
                        'Non Aktifkan' .
                        '</button>';
                } else {
                    $btn .= '<button class="btn btn-success btn-sm"' .
                        ' onclick="aktifkanDataMesin(\'' . $data->mesin_kode . '\');">' .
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


    // Sub Spesialis
    public function formSubMenu(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('master.linen-jenis.formSubMenu', [
            'url'           => url('/linenJenis/submitSubMenu'),
            'stat'          => $this->stat,
            'jenis_id'      => $request->id,
            'golongan_id'   => LinenGolongan::all(),
        ]);
    }

    public function formSubBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('master.linen-jenis.formSubBahan', [
            'url'       => url('/linenJenis/submitSubBahan'),
            'stat'      => $this->stat,
            'bahan_id'  => $request->id
        ]);
    }

    public function formSubFormula(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('master.linen-jenis.formSubFormula', [
            'url'           => url('/linenJenis/submitSubFormula'),
            'stat'          => $this->stat,
            'satuan'        => $this->satuan,
            'formula_id'    => $request->id
        ]);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $table = LinenJenisSub::where('linenJenis_kode', $request->id)
        ->with(['jenis'])
        ->select([
            '*',      
        ]);
     


        return DataTables::of($table)

            ->addColumn('status', function($data) {
                    return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
                })
           ->addColumn('btn', function ($data) {
               
                    if(Auth::user()->unit==1){
                        $btn='<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm btn-edit-detail" >' .
                        'Edit' .
                        '</button>'.
                        '<button class="btn btn-danger btn-sm btn-delete-detail">' .
                        'Hapus' .
                        '</button>' .
                        '</div>' .
                        '</center>';
                    }
                    else{
                        $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm btn-edit-detail" >' .
                        'Edit' .
                        '</button>' ;
                    }
                    
                return $btn;
            })
            ->rawColumns(['btn','status'])
            ->make(true);
    }

    public function tableDetailBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $table = LinenBahanSub::where('linenBahan_kode', $request->id)
        ->with(['jenis'])
        ->select([
            '*',      
        ]);
     


        return DataTables::of($table)

            ->addColumn('status', function($data) {
                    return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
                })
           ->addColumn('btn', function ($data) {
                
                    if(Auth::user()->unit==1){ 
                        $btn=
                        '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm btn-edit-detail-bahan" >' .
                        'Edit' .
                        '</button>'.
                        '<button class="btn btn-danger btn-sm btn-delete-detail-bahan">' .
                        'Hapus' .
                        '</button>' .
                        '</div>' .
                        '</center>';
                    }
                    else{
                        $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm btn-edit-detail" >' .
                        'Edit' .
                        '</button>' ;
                    }
                return $btn;
            })
            ->rawColumns(['btn','status'])
            ->make(true);
    }

    public function tableDetailFormula(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $table = LinenFormulaSub::where('linenFormula_kode', $request->id)
        ->with(['jenis'])
        ->select([
            '*',      
        ]);
     


        return DataTables::of($table)

            ->addColumn('status', function($data) {
                    return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
                })
           ->addColumn('btn', function ($data) {
                
                    if(Auth::user()->unit==1){
                        $btn=
                        '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm btn-edit-detail-formula" >' .
                        'Edit' .
                        '</button>'.
                        '<button class="btn btn-danger btn-sm btn-delete-detail-formula">' .
                        'Hapus' .
                        '</button>' .
                        '</div>' .
                        '</center>';
                    }
                    else{
                        $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm btn-edit-detail" >' .
                        'Edit' .
                        '</button>' ;
                    }
                    
                return $btn;
            })
            ->rawColumns(['btn','status'])
            ->make(true);
    }

    public function submitSubMenu(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            
            $validator = Validator::make($request->all(), [
                'jenis_nama_sub'    => 'required|string',
                'golongan_id'       =>'required',
                
                'jenis_nama_sub' => Rule::unique('linenJenisSub')->where(function ($query) use ($request) {
                    $ukuran = $request->filled('ukuran') ? $request->ukuran : 'one size';
                    return $query->where('ukuran', $ukuran);
                }),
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

            if($request->ukuran==''){
                $ukuran='one size';
            }
            else{
                $ukuran=$request->ukuran;
            }
            $exist = LinenJenisSub::where('id', $request->id)->first();
            
            if($exist){
                $this->response = LinenJenisSub::where('id', $request->id)
                ->update([
                    'linenJenis_kode'  =>$request->jenis_id
                    ,'ukuran'           =>$ukuran
                    ,'jenis_nama_sub'   =>$request->jenis_nama_sub
                    ,'keterangan'       =>$request->keterangan
                    ,'aktif'            =>$status
                    ,'golongan_id'      =>$request->golongan_id
                    ,'updated_by'       => Auth::user()->name,
                ]);
                $this->message = "Data berhasil diupdate";
            }else{
                 //dd($request->satuan);
                $this->response = LinenJenisSub::create([
                    'kode_sub'          => now()->format('Ymd-His')
                    ,'linenJenis_kode'  =>$request->jenis_id
                    ,'ukuran'           =>$ukuran
                    ,'jenis_nama_sub'   =>$request->jenis_nama_sub
                    ,'keterangan'       =>$request->keterangan
                    ,'aktif'            =>$status
                    ,'golongan_id'      =>$request->golongan_id
                    ,'created_by'        => Auth::user()->name,
                ]);
                $this->message = "Data berhasil disimpan";
            }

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

    public function submitSubBahan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'bahan_nama_sub'    => 'required|string',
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
            $exist = LinenBahanSub::where('id', $request->id)->first();
            if($exist){
                $this->response = LinenBahanSub::where('id', $request->id)
                ->update([
                    'linenBahan_kode'   =>$request->bahan_id
                    ,'bahan_nama_sub'   =>$request->bahan_nama_sub
                    ,'keterangan'       =>$request->keterangan
                    ,'aktif'            =>$status
                    ,'updated_by'       => Auth::user()->name,
                ]);
                $this->message = "Data berhasil diupdate";
            }else{
                 //dd($request->satuan);
                $this->response = LinenBahanSub::create([
                    'kode_sub'          => now()->format('Ymd-His')
                    ,'linenBahan_kode'  =>$request->bahan_id
                    ,'bahan_nama_sub'   =>$request->bahan_nama_sub
                    ,'keterangan'       =>$request->keterangan
                    ,'aktif'            =>$status
                    ,'created_by'        => Auth::user()->name,
                ]);
                $this->message = "Data berhasil disimpan";
            }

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

    public function submitSubFormula(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'bahan_id'          => 'required',
                'bahan_nama'         => 'required',
                'satuan'            => 'required',
                'takaran'           => 'required'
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
            $exist = LinenFormulaSub::where('id', $request->id)->first();
            if($exist){
                $this->response = LinenFormulaSub::where('id', $request->id)
                ->update([
                    'linenFormula_kode'     =>$request->formula_id
                    ,'bahan_id'             =>$request->bahan_id
                    ,'bahan_nama'           =>$request->bahan_nama
                    ,'keterangan'           =>$request->keterangan
                    ,'takaran'              =>$request->takaran
                    ,'satuan'               =>$request->satuan
                    ,'aktif'                =>$status
                    ,'updated_by'           => Auth::user()->name,
                ]);
                $this->message = "Data berhasil diupdate";
            }else{
                 //dd($request->satuan);
                $this->response = LinenFormulaSub::create([
                    'kode_sub'              => now()->format('Ymd-His')
                    ,'linenFormula_kode'    =>$request->formula_id
                    ,'bahan_id'             =>$request->bahan_id
                    ,'bahan_nama'           =>$request->bahan_nama
                    ,'takaran'              =>$request->takaran
                    ,'satuan'               =>$request->satuan
                    ,'keterangan'           =>$request->keterangan
                    ,'aktif'                =>$status
                    ,'created_by'        => Auth::user()->name,
                ]);
                $this->message = "Data berhasil disimpan";
            }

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

    public function deleteSubMenu(Request $request)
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
            $this->response = LinenJenisSub::where('id', '=', $request->id)->delete();
            $this->message = "Data berhasil dihapus";
            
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

    public function deleteSubBahan(Request $request)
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
            $this->response = LinenBahanSub::where('id', '=', $request->id)->delete();
            $this->message = "Data berhasil dihapus";
            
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

    public function deleteSubFormula(Request $request)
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
            $this->response = LinenFormulaSub::where('id', '=', $request->id)->delete();
            $this->message = "Data berhasil dihapus";
            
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
}
