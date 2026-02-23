<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\GiziBahan;
use App\Models\GiziBahanSub;
use App\Models\BarangSatuan;
use Yajra\DataTables\DataTables;
use Exception;
use Illuminate\Validation\Rule;

class GiziBahanController extends Controller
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
        return view('gizimaster.bahan.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizimaster.bahan.form', [
            'url' => url('/gizibahan/insertData'),
            'stat' => $this->stat,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziBahan::where('id', $request->id)->first();
        return view('gizimaster.bahan.form', [
            'url' => url('/gizibahan/updateData'),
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
                'nama' => 'required|string|unique:gizibahan',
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

            $this->response = GiziBahan::create([
               // 'kode'          => $request->kode,
                'nama'          => $request->nama,
                'stat'          => $request->stat,
                'created_by'    => Auth::user()->name,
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
               // 'kode' => ['required', 'string', 'max:10', Rule::unique('gizibahan')->ignore($request->id)],
                'nama' => ['required', 'string', 'max:255', Rule::unique('gizibahan')->ignore($request->id)],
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

            $this->response = GiziBahan::where('id', '=', $request->id)->update([
               // 'kode'      => ($request->kode),
                'nama'          => $request->nama,
                'stat'          => $request->stat,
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

    public function deleteData(Request $request)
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
            $this->response = GiziBahan::where('id', '=', $request->id)->delete();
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = GiziBahan::select([
            'id',
            'nama',
            'stat',
            
        ]);
        return DataTables::of($table)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Sub Bahaan Gizi Data : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="gizibahan/formSubBahan"' .
                    ' data-bs-target="#form-modal">' .
                    'Sub Bahan' .
                    '</button>' .

                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="gizibahan/formEdit"' .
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

    // Sub Spesialis
    public function formSubBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('gizimaster.bahan.formSubBahan', [
            'url'               => url('/gizibahan/submitSubBahan'),
            'stat'              => $this->stat,
            'satuan'            => BarangSatuan::all(),
            'gizibahan_id'      => $request->id,
        ]);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = GiziBahanSub::where('gizibahan_id', $request->gizibahan_id)
        ->select([
            'gizibahan_sub.gizibahan_id',
            'gizibahan_sub.nama',
            'gizibahan_sub.satuan',
            'gizibahan_sub.stat',
            'gizibahan_sub.id',
        ]);
        return DataTables::of($table)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm btn-edit-detail">' .
                    'Edit' .
                    '</button>' .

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

    // public function submitSubBahan(Request $request)
    // {
    //     try {
    //         if (!$request->ajax()) { 
    //             return redirect('');
    //         }
    //         $validator = Validator::make($request->all(), [
    //             //'kode' => 'required|string|unique:gizibahan_sub',
    //             'nama' => 'required|string|unique:gizibahan_sub',   
    //         ]);

    //         if ($validator->fails()) {
    //             $errors = json_decode($validator->errors(), true);
    //             $this->res_code = 201;
    //             return response()->json([
    //                 'metadata' => array(
    //                     'message' => errorValidasi($validator->errors()),
    //                     'code' => $this->res_code,
    //                 ),
    //                 'response' => $errors,
    //             ], 200);
    //         }
            
    //         DB::beginTransaction();
    //         $exist = GiziBahanSub::where('id', $request->id)->first();
    //         if($exist){
    //             $this->response = GiziBahanSub::where('id', $request->id)
    //             ->update([
    //                 'gizibahan_id'      => $request->gizibahan_id,
    //                 'nama'              => $request->nama,
    //                 'satuan'            => $request->satuan_id,
    //                 'stat'              => $request->stat,
    //             ]);
    //             $this->message = "Data berhasil diupdate";
    //         }else{
    //             $this->response = GiziBahanSub::create([
    //                 'gizibahan_id'  => $request->gizibahan_id,
    //                 'satuan'        => $request->satuan_id,
    //                 'nama'          => $request->nama,
    //                 'stat'          => $request->stat,
    //             ]);
    //             $this->message = "Data berhasil disimpan";
    //         }

    //         DB::commit();
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         $this->message = errorMessage($e->getMessage());
    //         $this->res_code = 201;
            
    //     }


    //     return response()->json([
    //         'metadata' => array(
    //             'message' => $this->message,
    //             'code' => $this->res_code,
    //         ),
    //         'response' => $this->response,
    //     ], 200);
    // }


public function submitSubBahan(Request $request)
    {
        try {
            if (!$request->ajax()) { 
                return redirect('');
            }

           //dd($request->satuan_id);
            $validator = Validator::make($request->all(), [
                'nama' => [
                    'required',
                    'string',
                    Rule::unique('gizibahan_sub')->ignore($request->id),
                ],
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->res_code = 201;
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ],
                    'response' => $errors,
                ], 200);
            }
            
            DB::beginTransaction();

            // 2. UPDATE atau CREATE
            $exist = GiziBahanSub::where('id', $request->id)->first();
            
            if ($exist) {
                $this->response = $exist->update([
                    'gizibahan_id'      => $request->gizibahan_id,
                    'nama'              => $request->nama,
                    'satuan'            => $request->satuan_id,
                    'stat'              => $request->stat,
                ]);

                $this->message = "Data berhasil diupdate";
            } else {
                $this->response = GiziBahanSub::create([
                    'gizibahan_id'  => $request->gizibahan_id,
                    'satuan'        => $request->satuan_id,
                    'nama'          => $request->nama,
                    'stat'          => $request->stat,
                ]);

                $this->message = "Data berhasil disimpan";
            }

            DB::commit();
            $this->res_code = 200;

        } catch (\Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->res_code,
            ],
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
            $this->response = GiziBahanSub::where('id', '=', $request->id)->delete();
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
