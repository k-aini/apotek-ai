<?php

namespace App\Http\Controllers;
use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ItTrouble;

use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class TroubleController extends Controller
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
        $user = Auth::user();         
        return view('it.trouble.index', [
            'url'           => url('/trouble/insertData'),
            'unitname'      => Auth::user()->unit_name,
            'unit'          => Auth::user()->unit,
        ]);
    }

    public function formTrouble(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }

        return view('it.trouble.form', [
            'url' => url('/trouble/insertBaru'),
            'username'   => Auth::user()->username,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = ItTrouble::where('id', $request->id)->first();
        return view('it.trouble.formEdit', [
            'url'           => url('/trouble/updateData'),
            'data'          => $data,
            'id'            =>$request->id,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
            'username'   => Auth::user()->username,
            'user'          =>Auth::user()->name,
            'editdata'      => 1,
        ]);
    }

  

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nm_unit'       => 'required',
                //'aset_id'       => 'required',
                'barang_sn'     => 'required',
                'ket_trouble'   => 'required',
                'tindakan'      => 'required',
                'estimasi'      => 'required',
               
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
            $tglTrouble1 = $request->tgl;

            $parts = explode('-', $tglTrouble1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tglTrouble = date_create_from_format('Y-m-d', $formattedTgl);

            $bl = ItTrouble::where('id', $request->id)
                        ->first();

            if ($request->id) {
                $exist = ItTrouble::where('id', $request->id)->first();
                
                ItTrouble::where('id', $request->id)->update([
                    'barang_id'                 =>$request->aset_id,
                    'nama_barang'               => $request->barang_nama,
                    'SN'                        => $request->barang_sn,
                    'unit_id'                   => $request->unit_id,
                    'ruangan_id'                => $request->ruangan_id,
                    'ket_trouble'               => $request->ket_trouble,
                    'tindakan'                  => $request->tindakan,
                    'estimasi'                  => $request->estimasi,
                    'tanggal'                   => $tglTrouble,
                    // 'jenis_trouble'             => $request->jenis_trouble,
                    'image'                     => $request->gambar,
                    'created_by'                => Auth::user()->name,
                    'tindakan_by'               => Auth::user()->name,
                    
                ]);
                $this->message = "Data berhasil diubah";
            } else {

                $this->response = ItTrouble::create([
                    'barang_id'                 =>$request->aset_id,
                    'nama_barang'               => $request->barang_nama,
                    'SN'                        => $request->barang_sn,
                    'unit_id'                   => $request->unit_id,
                    'ruangan_id'                => $request->ruangan_id,
                    'ket_trouble'               => $request->ket_trouble,
                    'tindakan'                  => $request->tindakan,
                    'estimasi'                  => $request->estimasi,
                    'tanggal'                   => $tglTrouble,
                    'jenis_trouble'             => 'BARANG',
                    'image'                     => $request->gambar,
                    'created_by'                => Auth::user()->name,
                    'tindakan_by'               => Auth::user()->name,
                ]);
                $this->uploadImage($this->response->id, $request);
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

    public function insertBaru(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'jenis_trouble'         => 'required',
                'nm_unit'               => 'required',
                'ket_trouble'           => 'required',
                'tindakan'              => 'required',
                'estimasi'              => 'required',
                // 'image'                 =>'image|file|max:400', 
               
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
            
            

            $tglTrouble1 = $request->tgl;

            $parts = explode('-', $tglTrouble1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tglTrouble = date_create_from_format('Y-m-d', $formattedTgl);
            

            $this->response = ItTrouble::create([
                'nama_barang'               => $request->jenis_trouble,
                'unit_id'                   => 1,
                'ruangan_id'                => 130,
                'ket_trouble'               => $request->ket_trouble,
                'tindakan'                  => $request->tindakan,
                'estimasi'                  => $request->estimasi,
                'tanggal'                   => $tglTrouble,
                'jenis_trouble'             => $request->jenis_trouble,
                'image'                     => $request->gambar,
                'created_by'                => Auth::user()->name,
                'tindakan_by'               => Auth::user()->name,
            ]);
            $this->response->barang_id = $this->response->id;
            $this->response->save();
            $this->uploadImage($this->response->id, $request);
            $this->message = "Data berhasil disimpan";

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

    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                'jenis_trouble'     => 'required',
                'ket_trouble'       => 'required',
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
            
            $tglTrouble1 = $request->tgl;
            $parts = explode('-', $tglTrouble1);

            if (count($parts) === 3) {
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-d-m', $formattedTgl);
                if ($tgl !== false) {
                    $tglTrouble = $tgl->format('Y-m-d');
                } else {
                    $tglTrouble = $request->tgl; 
                }
            } else {
                $tglTrouble = $request->tgl;
            }

            $updatedData = [
                'nama_barang'   => $request->jenis_trouble,
                'unit_id'       => 1,
                'ruangan_id'    => 130,
                'ket_trouble'   => $request->ket_trouble,
                'tindakan'      => $request->tindakan,
                'estimasi'      => $request->estimasi,
                'tanggal'       => $tglTrouble,
                'jenis_trouble' => $request->jenis_trouble,
                'image'         => $request->gambar,
                'created_by'    => Auth::user()->name,
                'tindakan_by'   => Auth::user()->name,
            ];

            ItTrouble::where('id', $request->id)->update($updatedData);
            
            $this->response = ItTrouble::find($request->id);
            $this->response->barang_id = $request->id;
            $this->response->save();
            
            $this->uploadImage($request->id, $request);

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


    // public function updateData(Request $request)
    // {
    //     try {
    //         if (!$request->ajax()) {
    //             return redirect('');
    //         }
    //         $validator = Validator::make($request->all(), [
    //             'id'                => 'required',
    //             'jenis_trouble'     => 'required',
    //             'ket_trouble'       => 'required',
    //         ]);

    //         if ($validator->fails()) {
    //             $errors = json_decode($validator->errors(), true);
    //             $this->code = 202;
    //             return response()->json([
    //                 'metadata' => array(
    //                     'message' => errorValidasi($validator->errors()),
    //                     'code' => $this->code,
    //                 ),
    //                 'response' => $errors,
    //             ], $this->code);
    //         }
    //         DB::beginTransaction();
    //         $tglTrouble1 = $request->tgl;
    //         $parts = explode('-', $tglTrouble1);
    //         if (count($parts) === 3) {
    //             $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
    //             $tgl = date_create_from_format('Y-d-m', $formattedTgl);
    //             if ($tgl !== false) {
    //                 $tglTrouble = $tgl->format('Y-m-d');
    //             } else {
    //                 $tglTrouble = $request->tgl; 
    //             }
    //         } else {
    //             $tglTrouble = $request->tgl;
    //         }
    //     // dd($request->id);
    //         $this->response = ItTrouble::where('id', '=', $request->id)->update([
    //             'nama_barang'               => $request->jenis_trouble,
    //             'unit_id'                   => 1,
    //             'ruangan_id'                => 130,
    //             'ket_trouble'               => $request->ket_trouble,
    //             'tindakan'                  => $request->tindakan,
    //             'estimasi'                  => $request->estimasi,
    //             'tanggal'                   => $tglTrouble,
    //             'jenis_trouble'             => $request->jenis_trouble,
    //             'image'                     => $request->gambar,
    //             'created_by'                => Auth::user()->name,
    //             'tindakan_by'               => Auth::user()->name,
                    
    //         ]);
    //         $this->response->barang_id = $this->response->id;
    //         $this->response->save();
    //         $this->uploadImage($this->response->id, $request);

    //         $this->message = "Data berhasil diupdate";
    //         DB::commit(); 
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         $this->message = errorMessage($e->getMessage());
    //         $this->code = 202;
    //     }


    //     return response()->json([
    //         'metadata' => array(
    //             'message' => $this->message,
    //             'code' => $this->code,
    //         ),
    //         'response' => $this->response,
    //     ], $this->code);
    // }

    public function batalApprove(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                'alasan_tolak'      => 'required',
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
            $this->response = ItTrouble::where('id', $request->id)
                ->update([
                    'approval'              => 2,
                    'tgl_approvalKU'        => date('Y-m-d H:i:s'),
                    'approvalKU_by'         => Auth::user()->name,
                    'alasan_tolak'          => $request->alasan_tolak,
                    'updated_by'            => Auth::user()->name,
                ]);
            $this->message = "Data berhasil disimpan";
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


    public function batalApprove2(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                'alasan_tolak'  => 'required',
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
            $this->response = ItTrouble::where('id', $request->id)
                ->update([
                    'approval'                  => 6,
                    'alasan_tolak'              => $request->alasan_tolak,
                    'tgl_approvalKL'            => date('Y-m-d H:i:s'),
                    'approvalKL_by'             => Auth::user()->name,
                    'updated_by'                => Auth::user()->name,
                ]);
            $this->message = "Data berhasil disimpan";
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

    

    public function approvedata(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                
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
            $this->response = ItTrouble::where('id', $request->id)
                ->update([
                    'approval'              => 2,
                    'approval_by'           => Auth::user()->name,
                    'approval_at'           => date('Y-m-d H:i:s'),
                    'updated_by'            => Auth::user()->name,
                ]);
            $this->message = "Data berhasil disimpan";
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

    public function approvedata1(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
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
            $this->response = ItTrouble::where('id', $request->id)
                ->update([
                    'approval'                  => 1,
                    'approvalUnit_by'           => Auth::user()->name,
                    'approvalUnit_at'           => date('Y-m-d H:i:s'),
                    'updated_by'                => Auth::user()->name,
                ]);
            $this->message = "Data berhasil disimpan";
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

    public function approvedata2(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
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
            $this->response = ItTrouble::where('id', $request->id)
                ->update([
                    'approval'                  => 4,
                    'approval_by'           => Auth::user()->name,
                    'approval_at'           => date('Y-m-d H:i:s'),
                    'updated_by'                => Auth::user()->name,
                ]);
            $this->message = "Data berhasil disimpan";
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
        $user    = Auth::user();
        $oneMonthAgo = Carbon::now()->subMonth();
       
            $table = ItTrouble::with(['DetailBarang','unit','ruangan']);
       
        
        return DataTables::of($table)
            ->addColumn('keterangan', function ($data) {
            
                if ($data->approval == 0) {
                    $keterangan = '<center>' .
                        '<td>Pengajuan ke IT</td>' .
                        '</center>';
                } else if ($data->approval == 1) {
                    $keterangan = '<center>' .
                        '<td>APP Unit -> K IT</td>' .
                        '</center>';
                }
                else if ($data->approval == 2) {
                    $keterangan = '<center>' .
                        '<td>Diterima IT </td>' .
                        '</center>';
                }
                else if ($data->approval == 3) {
                    $keterangan = '<center>' .
                        '<td>Tolak IT </td>' .
                        '</center>';
                }
                
    
                else {
                    $keterangan = '<center><td> Selesai</td></center>';
                }
                return $keterangan;
            })
            

            ->addColumn('btn', function ($data) {
                $user    = Auth::user();
                 if($user->group_id == 1 ||$user->group_id == 8 ) {                 
                    if($data->approval==0){
                        if($data->unit_id==1){
                            if ($data->SN == NULL) {
                                    $btn = '<center>'.
                                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                        '<a style="color:white;"' .
                                        ' data-bs-toggle="modal"' .
                                        ' data-title="Edit Data"' .
                                        ' data-post-id="' . $data->id . '"' .
                                        ' data-action-url="trouble/formEdit"' .
                                        ' data-bs-target="#form-modal" class="btn btn-sm btn-success"> Edit</a>'.
                                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                        '<button class="btn btn-danger btn-sm"' .
                                        ' onclick="deleteData(\'' . $data->id . '\');">' .
                                        'Batal' .
                                        '</button>' .
                                        '</div></center> <br/>' .
                                        '<center>' .
                                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                        '<a onclick="approvedata2(\'' . $data->id . '\', \'' . $data->harga_satuan . '\', \'' . $data->barang_kode . '\', \'' . $data->status_barang . '\', \'' . $data->id_masuk.'\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check">Selesai</i></center></a>'.
        
                                        '</center>';
                                
                            } else {
                                $btn = '<center>' .
                                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                    '<button class="btn btn-info btn-sm btn-edit">' .
                                    'Edit' .
                                    '</button>' .
                                    '<button class="btn btn-danger btn-sm"' .
                                    ' onclick="deleteData(\'' . $data->id . '\');">' .
                                    'Batal' .
                                    '</button>' .
                                    '</div>' .
                                    '</center>'.
                                    '<center>' .
                                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                    '<a onclick="approvedata1(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve Unit"><center><i class="icofont icofont-verification-check">Admin Unit</i></center></a>' .
                                    '</div>' .
                                    '</center>' .    
                                    '<center>' .
                                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                    '<a onclick="approvedata2(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check">Selesai</i></center></a>'.
                                    '</center>';
                            }
                        }
                        $btn = '<center>' .
                                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                    '<button class="btn btn-info btn-sm btn-edit">' .
                                    'Edit' .
                                    '</button>' .
                                    '<button class="btn btn-danger btn-sm"' .
                                    ' onclick="deleteData(\'' . $data->id . '\');">' .
                                    'Batal' .
                                    '</button>' .
                                    '</div>' .
                                    '</center>'.
                                    '<center>' .
                                    'SIM-RS' .
                                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                    '<a onclick="approvedata(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve K IT"><center><i class="icofont icofont-verification-check"></i></center></a>' .
                                    '<a onclick="batalApprove(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak K IT"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                                    '</div>' .
                                    '</center>' .
    
                                    '<center>' .
                                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                    '<a onclick="approvedata1(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve Unit"><center><i class="icofont icofont-verification-check">Admin Unit</i></center></a>' .
                                    '</div>' .
                                    '</center>' .
                                    
                                    '<center>' .
                                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                    '<a onclick="approvedata2(\'' . $data->id . '\', \'' . $data->harga_satuan . '\', \'' . $data->barang_kode . '\', \'' . $data->status_barang . '\', \'' . $data->id_masuk.'\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check">Selesai</i></center></a>'.
    
                                    '</center>';
                        
                    }
                    else if($data->approval== 1 ) {
                        $btn = '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                
                                '<center>' .
                                'SIM RS' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve Admin"><center><i class="icofont icofont-verification-check"></i></center></a>' .
                                '<a onclick="batalApprove(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                                '</center>' .
                                '</div>' .
                                
                                
                                '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata2(\'' . $data->id . '\', \'' . $data->harga_satuan . '\', \'' . $data->barang_kode . '\', \'' . $data->status_barang . '\', \'' . $data->id_masuk.'\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check">Selesai</i></center></a>'.

                                '</center>';
                    }

                    else if($data->approval== 2 ) {
                        $btn = '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                              '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata2(\'' . $data->id . '\', \'' . $data->harga_satuan . '\', \'' . $data->barang_kode . '\', \'' . $data->status_barang . '\', \'' . $data->id_masuk.'\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check">Selesai</i></center></a>'.

                                '</center>';
                    }

                    else if( $data->approval == 3) {
                        $btn = '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<button class="btn btn-info btn-sm btn-edit">' .
                                'Edit' .
                                '</button>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<button class="btn btn-danger btn-sm"' .
                                ' onclick="deleteData(\'' . $data->id . '\');">' .
                                'Batal' .
                                '</button>' .
                                '</div>' .
                                '</center>'.
                                '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata2(\'' . $data->id . '\', \'' . $data->harga_satuan . '\', \'' . $data->barang_kode . '\', \'' . $data->status_barang . '\', \'' . $data->id_masuk.'\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check"></i></center></a>'.

                                '<a onclick="batalApprove2(\'' . $data->id . '\');" class="btn btn-sm btn-danger" title="Tolak K Admin"><center><i class="icofont icofont-minus-circle"></i></center></a>' .
                                '</div>' .
                                '</center>';
                    }
                    else if( $data->approval == 5) {
                        $btn = 'DI SETUJUI';
                    }
                    else {
                        $btn = 'DITOLAK :'.$data->alasan_tolak;
                    }
            
                    return $btn;
                }

               
                
                else{
                    if (in_array($data->approval, [0])) {
                        if ($data->jenis_trouble == 'INTERNET'||$data->jenis_trouble == 'LAIN-LAIN') {
                            $btn = '<a style="color:white;"' .
                                ' data-bs-toggle="modal"' .
                                ' data-title="Edit Data"' .
                                ' data-post-id="' . $data->id . '"' .
                                ' data-action-url="trouble/form"' .
                                ' data-bs-target="#form-modal" class="btn btn-sm btn-success"> Edit</a>';
                        } else {
                            $btn = '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<button class="btn btn-info btn-sm btn-edit">' .
                                'Edit' .
                                '</button>' .
                                '</div>' .
                                '</center>';
                        }
                    }  else if($data->approval== 1 ) {
                        $btn = 'ACC k unit';
                    }

                    else if( $data->approval == 3) {
                        $btn = 'ACC Admin Logistik';
                    }
                    else if( $data->approval == 5) {
                        $btn = 'DI SETUJUI';
                    }
                    else {
                        $btn = 'DITOLAK :'.$data->alasan_tolak;
                    }
            
                    $btn .= '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-danger btn-sm"' .
                        ' onclick="deleteData(\'' . $data->id . '\');">' .
                        'Batal' .
                        '</button>' .
                        '</div>' .
                        '</center>';
            
                    return $btn;
                }
            })

            
            
            ->rawColumns(['btn','keterangan'])
            ->make(true);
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
            $this->response = ItTrouble::where('id', '=', $request->id)->delete();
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


    protected function uploadImage($id, $request)
    {
        if ($request->hasFile('image')) {
            if ($request->file('image')->isValid()) {
                $image = NULL;
                if ($request->file('image')->isValid()) {
                    $file       = $request->file('image');
                    $filename   = 'trouble-'. $id .'.'. $file->getClientOriginalExtension();
                    $image      = $filename;
                    $path       = public_path('storage/itTrouble'); 
                    $file->move($path, $filename);
                }

                ItTrouble::where('id', '=', $id)->update([
                    'image' =>  $image,
                ]);
            }
        }
    }



    

    

  
}
