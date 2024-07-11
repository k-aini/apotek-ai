<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\PpiJenis;
use App\Models\PpiTindakan;
use App\Models\PpiTindakanSub;
use App\Models\PpiJenisSub;
use App\Models\BarangSatuan;
use Yajra\DataTables\DataTables;
use Exception;
use Illuminate\Validation\Rule;

class PpiMasterController extends Controller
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
    }
    

    public function index()
    {
        return view('master.ppi.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.ppi.form', [
            'url' => url('/ppi_master/insertData'),
            'stat' => $this->stat,
            'satuan' => BarangSatuan::all(),
        ]);
    }

    public function formAddTindakan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.ppi.formTindakan', [
            'url' => url('/ppi_master/insertDataTindakan'),
            'stat' => $this->stat,
            'satuan' => BarangSatuan::all(),
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = PpiJenis::where('id', $request->id)->first();
        return view('master.ppi.form', [
            'url' => url('/ppi_master/updateData'),
            'stat' => $this->stat,
            'data' => $data,
        ]);
    }

    public function formEditTindakan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = PpiTindakan::where('id', $request->id)->first();
        return view('master.ppi.formTindakan', [
            'url' => url('/ppi_master/updateDataTindakan'),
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
            $this->response = PpiJenis::create([
                'nama'              => $request->jenis_nama,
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

    public function insertDataTindakan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|unique:ppiTindakan',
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
            $this->response = PpiTindakan::create([
                'nama'                  => $request->nama,
                'jenis'                 => 'PPI',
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

            $this->response = PpiJenis::where('id', '=', $request->id)->update([
                'nama'          => $request->jenis_nama,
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

    public function updateDataTindakan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama' => ['required', 'string', 'max:255', Rule::unique('ppiTindakan')->ignore($request->id)],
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

            $this->response = PpiTindakan::where('id', '=', $request->id)->update([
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
            $this->response = PpiJenis::where('id', '=', $request->id)->update([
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

    public function nonaktifDataTindakan(Request $request)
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
            $this->response = PpiTindakan::where('id', '=', $request->id)->update([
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
            $this->response = PpiJenis::where('id', '=', $request->id)->update([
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

    public function aktifkanDataTindakan(Request $request)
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
            $this->response = PpiTindakan::where('id', '=', $request->id)->update([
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
        $table = PpiJenis::all();
        return DataTables::of($table)
            ->addColumn('status', function($data) {
                return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Sub Jenis Linen : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="ppi_master/formSubMenu"' .
                    ' data-bs-target="#form-modal">' .
                    'Sub Menu' .
                    '</button>' .

                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="ppi_master/formEdit"' .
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

    public function tableMainTindakan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = PpiTindakan::all();
        return DataTables::of($table)
            ->addColumn('status', function($data) {
                return $data->aktif == 1 ? 'Aktif' : 'Non Aktif';
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Sub Tindakan Linen : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="ppi_master/formSubTindakan"' .
                    ' data-bs-target="#form-modal">' .
                    'Penilaian' .
                    '</button>' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="ppi_master/formEditTindakan"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>';

                if($data->aktif==1){
                    $btn .= '<button class="btn btn-danger btn-sm"' .
                        ' onclick="nonaktifDataTindakan(\'' . $data->id . '\');">' .
                        'Non Aktifkan' .
                        '</button>';
                } else {
                    $btn .= '<button class="btn btn-success btn-sm"' .
                        ' onclick="aktifkanDataTindakan(\'' . $data->id . '\');">' .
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

        return view('master.ppi.formSubMenu', [
            'url'       => url('/ppi_master/submitSubMenu'),
            'stat'      => $this->stat,
            'jenis_id'  => $request->id
        ]);
    }

    public function formSubTindakan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('master.ppi.formSubTindakan', [
            'url'       => url('/ppi_master/submitSubTindakan'),
            'stat'      => $this->stat,
            'tindakan_id'  => $request->id
        ]);
    }



    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $table = PpiJenisSub::where('jenis_id', $request->id)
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

    public function tableDetailTindakan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $table = PpiTindakanSub::where('tindakan_id', $request->id)
        ->with(['jenis'])
        ->select([
            '*','ppiTindakanSub.id as id2',      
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
                'jenis_nama_sub'           => 'required|string|unique:ppiJenisSub',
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

           
            $exist = PpiJenisSub::where('id', $request->id)->first();
            
            if($exist){
                $this->response = PpiJenisSub::where('id', $request->id)
                ->update([
                    'jenis_id'          =>$request->jenis_id
                    ,'jenis_nama_sub'   =>$request->jenis_nama_sub
                    ,'keterangan'       =>$request->keterangan
                    ,'aktif'            =>$status
                    ,'updated_by'       => Auth::user()->name,
                ]);
                $this->message = "Data berhasil diupdate";
            }else{
                 //dd($request->satuan);
                $this->response = PpiJenisSub::create([
                    'jenis_id'         =>$request->jenis_id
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

    public function submitSubTindakan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'tindakan_nama_sub' => [
                    'required',
                    'string',
                    function ($attribute, $value, $fail) use ($request) {  
                        $exists = PpiTindakanSub::where('jenis_id', $request->jenis_id)
                                                ->where('tindakan_id', $request->tindakan_id) 
                                                ->exists();
                        if ($exists) {
                            $fail('Kombinasi jenis dan tindakan yang diinput sudah ada.');
                        }
                    },
                ],
            ]);
            
           
            
            // Lanjutkan dengan proses penyimpanan atau logika lainnya jika validasi berhasil
            
            
            // $validator = Validator::make($request->all(), [
            //     'tindakan_nama_sub' => [
            //         'required',
            //         'string',
            //         function ($attribute, $value, $fail) use ($request) {
            //             // Lakukan pengecekan apakah ada kombinasi jenis_id dan jenis_sub_id yang sama
            //             $exists = PpiTindakanSub::where('jenis_id', $request->jenis_id)
            //                                ->where('jenis_id_sub', $request->jenis_sub_id)
            //                                ->exists();
                        
            //             // Jika kombinasi jenis_id dan jenis_sub_id sudah ada, validasi gagal
            //             if ($exists) {
            //                 $fail('sudah ada jenis dan tindakan yang di input');
            //             }
            //         },
            //     ],
            // ]);

            // $validator = Validator::make($request->all(), [
            //     'tindakan_nama_sub' => 'required|string|unique:ppiTindakanSub,tindakan_nama_sub,NULL,id,jenis_id,' . $request->jenis_id . ',jenis_id_sub,' . $request->jenis_sub_id,
               
            // ]);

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

           
            $exist = PpiTindakanSub::where('id', $request->id)->first();
            
            if($exist){
                $this->response = PpiTindakanSub::where('id', $request->id)
                ->update([
                    'tindakan_id'           =>$request->tindakan_id
                    ,'tindakan_nama_sub'    =>$request->tindakan_nama_sub
                    ,'jenis_id'             =>$request->jenis_id
                    ,'jenis_id_sub'         =>$request->jenis_sub_id
                    ,'aktif'                =>1
                    ,'keterangan'           =>$request->keterangan
                    ,'updated_by'           => Auth::user()->name,
                ]);
                $this->message = "Data berhasil diupdate";
            }else{
                 //dd($request->satuan);
                $this->response = PpiTindakanSub::create([
                    'tindakan_id'           =>$request->tindakan_id
                    ,'tindakan_nama_sub'    =>$request->tindakan_nama_sub
                    ,'jenis_id'             =>$request->jenis_id
                    ,'jenis_id_sub'         =>$request->jenis_sub_id
                    ,'keterangan'           =>$request->keterangan
                    ,'aktif'                =>1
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
            $this->response = PpiJenisSub::where('id', '=', $request->id)->delete();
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

    public function deleteSubTindakan(Request $request)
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
            $this->response = PpiTindakanSub::where('id', '=', $request->id)->delete();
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
