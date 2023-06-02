<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Inputlogistik;
use App\Models\Pembelian_logistik;
use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class InputlogistikController extends Controller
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
        $group = Groups::where('id', $user->group_id)->first();
        if($group->name == 'Aset & Logistik' || $group->name == 'Admin' || $group->name == 'Administrator'){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }

        return view('logistik.inputlogistik.index', [
            'validasi' => $validasi,
        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.inputlogistik.form', [
            'url' => url('/inputlogistik/insertData'),
            'editdata' => 0,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Inputlogistik::where('brgId', $request->id)->first();
        return view('logistik.inputlogistik.form', [
            'url' => url('/inputaset/updateData'),
            'data' => $data,
            'editdata' => 1,
        ]);
    }

    public function formValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Inputlogistik::where('brgValidasi', '=', 0)->get();
        return view('logistik.inputlogistik.validasi', [
            'url' => url('/inputlogistik/validasiData'),
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgJenis'          => 'required',
                'brgUnit'           => 'required',
                'brgTanggalTerima'  => 'required',
                'brgNama'           => 'required',
                'brgMerk'           => 'required',
                'brgTipe'           => 'required',
                'brgSN'             => 'required',
                'brgGaransi'        => 'required',
                'brgHarga'          => 'required',               
                'brgSupp'           => 'required',
                'brgKode'           => 'required',
                'brgStok'           => 'required',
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

            $this->response = Inputlogistik::create([
                'brgKode'                  => $request->brgKode,
                'brgNama'                  => $request->brgNama,
                //'brgTanggalTerima'         => $request->brgTanggalTerima,
                
                'brgMerk'                  => $request->brgMerk,
                'brgTipe'                  => $request->brgTipe,
                'brgSN'                    => $request->brgSN,
                'brgStok'                  => $request->brgStok,
                'brgSatuan'                  => $request->brgSatuan,
                //'brgGaransi'               => $request->brgGaransi,

                'brgJenis'               => $request->brgJenis,
                'brgUnit'                => $request->brgUnit,
                //'brgSupp'                => $request->brgSupp,

                'brgHarga'               => $request->brgHarga,
                //'brgSudahMutasi'         => 0,
                'brgValidasi'            => 0,
                'created_by'             => Auth::user()->username,
            ]);

            $this->response = Pembelian_logistik::create([
                'brgKode'                  => $request->brgKode,
                'brgTanggalTerima'         => $request->brgTanggalTerima,
                'qty'                  => $request->brgStok,
                'brgGaransi'               => $request->brgGaransi,
                'brgSupp'                => $request->brgSupp,
                'brgHarga'               => $request->brgHarga,
                'brgValidasi'            => 0,
                'created_by'             => Auth::user()->username,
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

    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgId'             => 'required|numeric',
                'brgJenis'          => 'required',
                'brgUnit'           => 'required',
                'brgTanggalTerima'  => 'required',
                'brgNama'           => 'required',
                'brgMerk'           => 'required',
                'brgTipe'           => 'required',
                'brgSN'             => 'required',
                'brgGaransi'        => 'required',
                'brgHarga'          => 'required',
                
                'brgSupp'           => 'required',
                'brgKode'           => 'required',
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

            $this->response = Inputlogistik::where('brgId', '=', $request->brgId)->update([
                'brgKode'                  => $request->brgKode,
                'brgNama'                  => $request->brgNama,
                'brgTanggalTerima'         => $request->brgTanggalTerima,
                
                'brgMerk'                  => $request->brgMerk,
                'brgTipe'                  => $request->brgTipe,
                'brgSN'                    => $request->brgSN,
                'brgStok'                    => $request->brgStok,
                'brgGaransi'               => $request->brgGaransi,

                'brgJenis'               => $request->brgJenis,
                'brgUnit'                => $request->brgUnit,
                'brgSupp'                => $request->brgSupp,

                'brgHarga'               => $request->brgHarga,
                'brgSudahMutasi'         => 0,
                'brgValidasi'            => 0,
                'updated_by'             => Auth::user()->username,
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
            $this->response = Inputlogistik::where('brgId', '=', $request->id)->delete();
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

    public function validasiData(Request $request)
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
            $this->response = Inputlogistik::where('brgId', '=', $request->id)->update([
                'brgValidasi' => 1,
                'updated_by'  => Auth::user()->username,
            ]);
            $this->message = "Data berhasil divalidasi";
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
        $data = Inputlogistik::with(['jenis', 'unit', 'supplier','pembelian_logistik']);
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;"'.
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->brgId . '"' .
                    ' data-action-url="inputlogistik/formEdit/"' .
                    ' data-bs-target="#form-modal"><center><i class="icofont icofont-edit"></i></center></a>'.
                    '<a onclick="deleteData(\'' . $data->brgId . '\');" style="color:red;"><center><i class="icofont icofont-trash"></i></center></a>'.
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Inputlogistik::where('brgValidasi', '=', 0)->with(['jenis', 'unit', 'supplier','pembelian_logistik']);
        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->brgId . '\')" style="color:green;margin-right: 10px;"<i class="icofont icofont-checked"></i></a>'.
                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }
}
