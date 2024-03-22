<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\LinenJenis;
use App\Models\LinenJenisSub;
use App\Models\BarangSatuan;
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
                    ' data-post-id="' . $data->kode . '"' .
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
                        ' onclick="noaktifData(\'' . $data->kode . '\');">' .
                        'Hapus' .
                        '</button>';
                } else {
                    $btn .= '<button class="btn btn-success btn-sm"' .
                        ' onclick="aktifData(\'' . $data->kode . '\');">' .
                        'Hapus' .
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
            'url' => url('/linenJenis/submitSubMenu'),
            'stat' => $this->stat,
            'gizimenu_id' => $request->id,
            'satuan' => BarangSatuan::all(),
        ]);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $table = LinenJenisSub::where('gizimenu_id', $request->gizimenu_id)
        ->join('barang_satuan', 'gizimenu_sub.satuan_id', '=', 'barang_satuan.id')
        ->select([
            'gizimenu_sub.gizimenu_id',
            'gizimenu_sub.gizibahansub_id',
            'gizimenu_sub.nama',
            'gizimenu_sub.qty',
            'gizimenu_sub.stat',
            'gizimenu_sub.id', 
            'barang_satuan.satuan',      
        ]);
     


        return DataTables::of($table)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    // '<button class="btn btn-info btn-sm btn-edit-detail">' .
                    // 'Edit' .
                    // '</button>' .

                    '<button class="btn btn-danger btn-sm btn-delete-detail">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function submitSubMenu(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama' => 'required|string|unique:gizimenu',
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
            $exist = LinenJenisSub::where('id', $request->id)->first();
            if($exist){
                $this->response = LinenJenisSub::where('id', $request->id)
                ->update([
                    'gizimenu_id'       => $request->gizimenu_id,
                    'gizibahan_id'      => $request->gizibahan_id,
                    'gizibahansub_id'   => $request->gizimenu_id,
                    'nama'              => $request->nama,
                    'qty'               => $request->qty,
                    'satuan_id'         => $request->satuan,
                    'stat'              => $request->stat,
                    'created_by'        => Auth::user()->name,
                ]);
                $this->message = "Data berhasil diupdate";
            }else{
                 //dd($request->satuan);
                $this->response = LinenJenisSub::create([
                    'gizimenu_id'       => $request->gizimenu_id,
                    'gizibahan_id'      => $request->gizibahan_id,
                    'gizibahansub_id'   => $request->bahan_id,
                    'nama'              => $request->nama,
                    'qty'               => $request->qty,
                    'satuan_id'         => $request->satuan,
                    'stat'              => $request->stat,
                    'created_by'        => Auth::user()->name,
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
}
