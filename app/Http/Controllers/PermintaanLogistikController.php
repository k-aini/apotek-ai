<?php

namespace App\Http\Controllers;
use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LogistikPermintaan;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class PermintaanLogistikController extends Controller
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
        return view('logistik.permintaan-logistik.index', [
            'url'           => url('/permintaanlogistik/insertData'),
            'unitname'      => Auth::user()->unit_name,
            'unit'          => Auth::user()->unit,
        ]);
    }

    public function formPermintaan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.permintaan-logistik.form', [
            'url' => url('/permintaanlogistik/insertBaru'),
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
        $data = LogistikPermintaan::where('id', $request->id)->first();
        return view('logistik.permintaan-logistik.formEdit', [
            'url'           => url('/permintaanlogistik/updateData'),
            'data'          => $data,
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
                'jumlah'     => 'required',
                'kodeBarang'       => 'required',
                'hargaBarang'    => 'required',
                'NoPermintaan'       => 'required',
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
            $bl = LogistikPermintaan::where('permintaan_id', $request->NoPermintaan)
                        ->first();

            if ($request->id) {
                $exist = LogistikPermintaan::where('id', $request->id)->first();
                
                LogistikPermintaan::where('id', $request->id)->update([
                    'nama'                  => $request->nmBarang,
                    'barang_id'            => $request->barang_id,
                    'qty'                   => $request->jumlah,
                    'perkiraan_harga'       => $request->hargaBarang,
                    'harga_satuan'          => $request->hargaSatuan,
                    'updated_by'            => Auth::user()->name,
                    'status_barang'         => 'LAMA',
                ]);
                $this->message = "Data berhasil diubah";
            } else {

                $this->response = LogistikPermintaan::create([
                    'permintaan_id'         => $request->NoPermintaan,
                    'pic'                   => Auth::user()->name,
                    'tgl'                   => date('Y-m-d'),
                    'kUnit'                 => 'K '.Auth::user()->unit_name,
                    'nama'                  => $request->nmBarang,
                    'barang_id'             => $request->barang_id,
                    'barang_kode'           => $request->kodeBarang,
                    'qty'                   => $request->jumlah,
                    'spesifikasi'           => $request->spesifikasi,
                    'perkiraan_harga'       => $request->hargaBarang,
                    'harga_satuan'          => $request->hargaSatuan,
                    'created_by'            => Auth::user()->name,
                    'status_barang'         => 'LAMA',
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

    public function insertBaru(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $requestData = json_decode($request->input('data'), true);

            DB::beginTransaction();
            foreach ($requestData['detail'] as $detailData) { 
                $this->response = LogistikPermintaan::create([

                    'permintaan_id'         => $detailData['noPermintaan'],
                    'pic'                   => Auth::user()->unit_name,
                    'qty'                   => $detailData['qty'],  
                    'spesifikasi'           => $detailData['spes'],
                    'tgl'                   => date('Y-m-d'),
                    'kUnit'                 => 'K '.Auth::user()->unit_name,    
                    'nama'                  => $detailData['nmLogistik'],
                    'barang_id'             => 0,
                    'perkiraan_harga'       => $detailData['perkiraan_harga'],
                    'approval'              => 0,
                    'status_barang'         =>'BARU',
                    'created_by'            => Auth::user()->unit_name,
                   
                ]);

            }
            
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

            $this->response = LogistikPermintaan::where('id', '=', $request->id)->update([
                    'pic'                   => Auth::user()->unit_name,
                    'qty'                   => $request->qty,  
                    'spesifikasii'           => $request->spes,
                    'kUnit'                 => 'K '.Auth::user()->unit_name,    
                    'nama'                  => $request->nmLogistik,
                    'perkiraan_harga'       => $request->perkiraan_harga,
                    'updated_by'            => Auth::user()->unit_name,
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

   

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $table = LogistikPermintaan::select([
            'logistik_permintaan.*',
        ]);
        return DataTables::of($table)
            ->addColumn('keterangan', function ($data) {
            
                if ($data->approval == 0) {
                    $keterangan = '<center>' .
                        '<td>Belum di ACC logistik</td>' .
                        '</center>';
                } else if ($data->approval == 1) {
                    $keterangan = '<center>' .
                        '<td>Sudah ACC</td>' .
                        '</center>';
                }
                else if ($data->approval == 2) {
                    $keterangan = '<center>' .
                        '<td>Tolak </td>' .
                        '</center>';
                }
                else {
                    $keterangan = '<center><td></td></center>';
                }
                return $keterangan;
            })
            ->addColumn('btn', function ($data) {
                if (!$data->tgl_approval) {
                    if (in_array($data->approval, [0])) {
                        if ($data->status_barang == 'BARU') {
                            $btn = '<a style="color:white;"' .
                                ' data-bs-toggle="modal"' .
                                ' data-title="Edit Data"' .
                                ' data-post-id="' . $data->id . '"' .
                                ' data-action-url="permintaanlogistik/formEdit"' .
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
                    } else {
                        $btn = '';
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
                } else {
                    return 'Dibatalkan' .
                        '<br><small>' . $data->keterangan_batal . '</small>';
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
            $this->response = LogistikPermintaan::where('id', '=', $request->id)->delete();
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

    

    

  
}
