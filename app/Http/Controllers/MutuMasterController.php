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
use Yajra\DataTables\DataTables;
use Exception;
use Illuminate\Validation\Rule;

class MutuMasterController extends Controller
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

    public function formAddBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.mutu.formBahan', [
            'url' => url('/mutu_master/insertDataBahan'),
            'stat' => $this->stat,
            'satuan' => BarangSatuan::all(),
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = MutuJenis::where('kode', $request->id)->first();
        return view('master.mutu.form', [
            'url' => url('/mutu_master/updateData'),
            'stat' => $this->stat,
            'data' => $data,
        ]);
    }

    public function formEditBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = MutuTipe::where('kode', $request->id)->first();
        return view('master.mutu.formBahan', [
            'url' => url('/mutu_master/updateDataBahan'),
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
            $this->response = MutuJenis::create([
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
            $this->response = MutuTipe::create([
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


    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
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

            $this->response = MutuJenis::where('id', '=', $request->id)->update([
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

            $this->response = MutuTipe::where('id', '=', $request->id)->update([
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
            $this->response = MutuJenis::where('kode', '=', $request->id)->update([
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
            $this->response = MutuTipe::where('kode', '=', $request->id)->update([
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
            $this->response = MutuJenis::where('kode', '=', $request->id)->update([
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
            $this->response = MutuTipe::where('kode', '=', $request->id)->update([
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
                    '<button class="btn btn-success btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Sub Jenis Linen : ' . $data->jenis_nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="mutu_masterr/formSubMenu"' .
                    ' data-bs-target="#form-modal">' .
                    'Sub Menu' .
                    '</button>' .

                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->jenis_nama . '"' .
                    ' data-post-id="' . $data->kode . '"' .
                    ' data-action-url="mutu_masterr/formEdit"' .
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
        $table = MutuTipe::all();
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
                    ' data-action-url="mutu_masterr/formSubBahan"' .
                    ' data-bs-target="#form-modal">' .
                    'Sub Menu' .
                    '</button>' .

                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->bahan_nama . '"' .
                    ' data-post-id="' . $data->kode . '"' .
                    ' data-action-url="mutu_masterr/formEditBahan"' .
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

 


    // Sub Spesialis
    public function formSubMenu(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('master.mutu.formSubMenu', [
            'url'       => url('/mutu_master/submitSubMenu'),
            'stat'      => $this->stat,
            'jenis_id'  => $request->id
        ]);
    }

    public function formSubBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('master.mutu.formSubBahan', [
            'url'       => url('/mutu_master/submitSubBahan'),
            'stat'      => $this->stat,
            'bahan_id'  => $request->id
        ]);
    }

    public function formSubFormula(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('master.mutu.formSubFormula', [
            'url'           => url('/mutu_master/submitSubFormula'),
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
        
        $table = MutuJenisSub::where('linenJenis_kode', $request->id)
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

    

    public function submitSubMenu(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            
            $validator = Validator::make($request->all(), [
                'jenis_nama_sub' => 'required|string',
                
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
            $exist = MutuJenisSub::where('id', $request->id)->first();
            
            if($exist){
                $this->response = MutuJenisSub::where('id', $request->id)
                ->update([
                    'linenJenis_kode'  =>$request->jenis_id
                    ,'ukuran'           =>$ukuran
                    ,'jenis_nama_sub'   =>$request->jenis_nama_sub
                    ,'keterangan'       =>$request->keterangan
                    ,'aktif'            =>$status
                    ,'updated_by'       => Auth::user()->name,
                ]);
                $this->message = "Data berhasil diupdate";
            }else{
                 //dd($request->satuan);
                $this->response = MutuJenisSub::create([
                    'kode_sub'          => now()->format('Ymd-His')
                    ,'linenJenis_kode'  =>$request->jenis_id
                    ,'ukuran'           =>$ukuran
                    ,'jenis_nama_sub'   =>$request->jenis_nama_sub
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
            $this->response = MutuJenisSub::where('id', '=', $request->id)->delete();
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
