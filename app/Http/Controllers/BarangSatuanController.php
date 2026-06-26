<?php

namespace App\Http\Controllers;

use App\Models\BarangRak;
use App\Models\LogistikPaket;
use App\Models\LogistikPaketDetail;
use App\Models\Inputlogistik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\BarangSatuan;
use Exception;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class BarangSatuanController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $status;

    public function __construct()
    {
        $this->middleware('auth');
        $this->status = [
            'Aktif',
            'Tidak',
        ];
    }

    public function index()
    {
        return view('master.barang-satuan.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.barang-satuan.form', [
            'url' => url('/barang-satuan/insertData'),
        ]);
    }
    public function formAddRak(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = BarangRak::where('id', $request->id)->first();
        return view('master.barang-satuan.formRak', [
            'url' => url('/barang-satuan/insertDataRak'),
            'stat' => $this->status,
            'data' => $data,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = BarangSatuan::where('id', $request->id)->first();
        return view('master.barang-satuan.form', [
            'url' => url('/barang-satuan/updateData'),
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
                'nama_satuan_barang'     => 'required',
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

            $this->response = BarangSatuan::create([
                'satuan'    => $request->nama_satuan_barang,
                'user_input' =>Auth::user()->name,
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

    public function insertDataRak(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
                if($request->id_rak){
                    $validator = Validator::make($request->all(), [
                        'nama' => 'required'
                    ]);
                }
                else{
                    $validator = Validator::make($request->all(), [
                        'nama' => 'required|string|unique:barang_rak',
                    ]);
                }
            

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
            //dd($request->id_rak);
            if($request->id_rak){
                $this->response = BarangRak::where('id', '=', $request->id_rak)->update([
                    'nama'          => $request->nama,
                    'keterangan'    =>  $request->keterangan,
                    'aktif'         => $request->status,
                    'created_by'    =>auth::user()->unit,
                ]);
            }
            else{
                $this->response = BarangRak::create([
                    'nama'          => $request->nama,
                    'keterangan'    =>  $request->keterangan,
                    'aktif'         => $request->status,
                    'created_by'    =>auth::user()->name,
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
                'id_satuan_barang'      => 'required|numeric',
                'nama_satuan_barang'    => 'required',
                'user_edit'             =>Auth::user()->name,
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

            $this->response = BarangSatuan::where('id', '=', $request->id_satuan_barang)->update([
                'satuan'    => $request->nama_satuan_barang,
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
            $this->response = BarangSatuan::where('id', '=', $request->id)->delete();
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

    public function deleteDataRak(Request $request)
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
            $this->response = BarangRak::where('id', '=', $request->id)->delete();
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
        $data = BarangSatuan::all();
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="barang-satuan/formEdit"' .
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

    public function tableMainRak(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = BarangRak::all();
        return DataTables::of($data)

        ->addColumn('status', function ($data) {
            if($data->aktif==1){
                $status = 'Aktif';
            }else{
                $status = 'Non Aktif';
            }
           
            return $status;
        })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="barang-satuan/formAddRak"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteDataRak(\'' . $data->id . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn','status'])
            ->make(true);
    }
    public function formAddPaket(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.barang-satuan.formPaket', [
            'url' => url('/barang-satuan/insertDataPaket'),
            'stat' => $this->status,
            'data' => null,
            'details' => []
        ]);
    }

    public function formEditPaket(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LogistikPaket::where('id', $request->id)->first();
        $details = LogistikPaketDetail::with('barang')->where('logistik_paket_id', $request->id)->get();
        return view('master.barang-satuan.formPaket', [
            'url' => url('/barang-satuan/updateDataPaket'),
            'stat' => $this->status,
            'data' => $data,
            'details' => $details
        ]);
    }

    public function insertDataPaket(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama_paket' => 'required|string|unique:logistik_pakets',
                'barang_id' => 'required|array',
                'qty' => 'required|array',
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
            $paket = LogistikPaket::create([
                'nama_paket' => $request->nama_paket,
                'aktif' => $request->status,
                'created_by' => Auth::user()->name,
            ]);

            if($request->has('barang_id')) {
                foreach($request->barang_id as $key => $barang_id) {
                    LogistikPaketDetail::create([
                        'logistik_paket_id' => $paket->id,
                        'barang_logistik_id' => $barang_id,
                        'qty' => isset($request->qty[$key]) ? $request->qty[$key] : 1
                    ]);
                }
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

    public function updateDataPaket(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id_paket' => 'required',
                'nama_paket' => 'required|string',
                'barang_id' => 'required|array',
                'qty' => 'required|array',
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
            LogistikPaket::where('id', $request->id_paket)->update([
                'nama_paket' => $request->nama_paket,
                'aktif' => $request->status,
                'updated_by' => Auth::user()->name,
            ]);

            LogistikPaketDetail::where('logistik_paket_id', $request->id_paket)->delete();

            if($request->has('barang_id')) {
                foreach($request->barang_id as $key => $barang_id) {
                    LogistikPaketDetail::create([
                        'logistik_paket_id' => $request->id_paket,
                        'barang_logistik_id' => $barang_id,
                        'qty' => isset($request->qty[$key]) ? $request->qty[$key] : 1
                    ]);
                }
            }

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

    public function deleteDataPaket(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id' => 'required',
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
            LogistikPaketDetail::where('logistik_paket_id', $request->id)->delete();
            LogistikPaket::where('id', $request->id)->delete();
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

    public function tableMainPaket(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LogistikPaket::with('details.barang')->get();
        return DataTables::of($data)
            ->addColumn('isi_paket', function ($data) {
                $isi = [];
                foreach($data->details as $d) {
                    if($d->barang) {
                        $isi[] = '<span class="badge badge-primary">'.$d->qty.'x '.$d->barang->brgNama.'</span>';
                    }
                }
                return implode(' ', $isi);
            })
            ->addColumn('status', function ($data) {
                if($data->aktif==1){
                    $status = 'Aktif';
                }else{
                    $status = 'Non Aktif';
                }
                return $status;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="barang-satuan/formEditPaket"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-'.($data->aktif == 1 ? 'warning' : 'success').' btn-sm"' .
                    ' onclick="toggleStatusPaket(\'' . $data->id . '\');">' .
                    ($data->aktif == 1 ? 'Non-aktifkan' : 'Aktifkan') .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteDataPaket(\'' . $data->id . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['isi_paket', 'btn', 'status'])
            ->make(true);
    }

    public function getBarangLogistik(Request $request)
    {
        $search = $request->search;
        if($search == ''){
            $barang = Inputlogistik::select('brgId','brgNama')->limit(30)->get();
        }else{
            $barang = Inputlogistik::select('brgId','brgNama')->where('brgNama', 'like', '%' .$search . '%')->limit(30)->get();
        }

        $response = array();
        foreach($barang as $item){
            $response[] = array(
                "id"=>$item->brgId,
                "text"=>$item->brgNama
            );
        }
        return response()->json($response);
    }

    public function toggleStatusPaket(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id' => 'required',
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
            $paket = LogistikPaket::find($request->id);
            if ($paket) {
                $paket->aktif = $paket->aktif == 1 ? 0 : 1;
                $paket->updated_by = Auth::user()->name;
                $paket->save();
                $this->message = "Status berhasil diubah";
            } else {
                $this->code = 202;
                $this->message = "Data tidak ditemukan";
            }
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
