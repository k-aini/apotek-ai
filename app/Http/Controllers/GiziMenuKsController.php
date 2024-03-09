<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\GiziMenuKs;
use App\Models\GiziMenuSub;
use App\Models\BarangSatuan;
use Yajra\DataTables\DataTables;
use Exception;
use Illuminate\Validation\Rule;

class GiziMenuKsController extends Controller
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
        return view('gizimaster.menu-ks.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizimaster.menu-ks.form', [
            'url' => url('/giziMenuKs/insertData'),
            'stat' => $this->stat,
            'satuan'        => BarangSatuan::where('satuan', 'like', '%cup%')
                               ->orWhere('satuan', 'like', '%porsi%')
                               ->get(),
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziMenuKs::where('id', $request->id)->first();
        return view('gizimaster.menu-ks.form', [
            'url'           => url('/giziMenuKs/updateData'),
            'satuan'        => BarangSatuan::where('satuan', 'like', '%cup%')
                               ->orWhere('satuan', 'like', '%porsi%')
                               ->get(),
            'stat'          => $this->stat,
            'data'          => $data,
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama'          => 'required|string|unique:GiziMenuKs',
                'hpp'           => 'required',
                'harga_jual'    => 'required',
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
            $harga_jual = floatval(str_replace(',', '', $request->harga_jual));
            $hpp = floatval(str_replace(',', '', $request->hpp));

            $this->response = GiziMenuKs::create([
                'nama'              => $request->nama,
                'satuan'            => $request->satuan,
                'stat'              => $request->stat,
                'hpp'               => $hpp,
                'margin'            => ($harga_jual - $hpp),
                'harga_jual'        => $harga_jual ,
                'created_by'     => Auth::user()->name,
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
                'nama' => ['required', 'string', 'max:255', Rule::unique('gizimenu')->ignore($request->id)],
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
            $harga_jual = floatval(str_replace(',', '', $request->harga_jual));
            $hpp = floatval(str_replace(',', '', $request->hpp));
            $this->response = GiziMenuKs::where('id', '=', $request->id)->update([
                'nama'              => $request->nama,
                'satuan'            => $request->satuan,
                'stat'              => $request->stat,
                'hpp'               => $hpp,
                'margin'            => ($harga_jual - $hpp),
                'harga_jual'        => $harga_jual ,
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
            $this->response = GiziMenuKs::where('id', '=', $request->id)->delete();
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
        $table = GiziMenuKs::where('stat','Aktif');
                
        return DataTables::of($table)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="giziMenuKs/formEdit"' .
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
    public function formSubMenu(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('gizimaster.menu-ks.formSubMenu', [
            'url' => url('/giziMenuKs/submitSubMenu'),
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
        
        $table = GiziMenuSub::where('gizimenu_id', $request->gizimenu_id)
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
            $exist = GiziMenuSub::where('id', $request->id)->first();
            if($exist){
                $this->response = GiziMenuSub::where('id', $request->id)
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
                $this->response = GiziMenuSub::create([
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
            $this->response = GiziMenuSub::where('id', '=', $request->id)->delete();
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
