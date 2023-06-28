<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Jadwalrapat;
use App\Models\Listpeserta;
use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class JadwalrapatController extends Controller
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
        return view('smartmeeting.jadwalrapat.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('smartmeeting.jadwalrapat.form', [
            'url' => url('/jadwalrapat/insertData'),
            'editdata'   => 0,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Jadwalrapat::where('rapId', $request->id)->first();
        return view('smartmeeting.jadwalrapat.form', [
            'url' => url('/jadwalrapat/updateData'),
            'data' => $data,
            'editdata' => 1,
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            
            $requestData = json_decode($request->input('data'), true);
            DB::beginTransaction();
            foreach ($requestData['detail'] as $detailData) {
                $this->response = Jadwalrapat::create([
                    'brgKode'                  => $detailData['brgKode'],
                    'brgNama'                  => $detailData['brgNama'],
                    'brgTanggalTerima'         => $detailData['brgTglTerima'],
                    'brgMasaSusut'             => $detailData['brgMasaSusut'],
                    'brgMerk'                  => $detailData['brgMerk'],
                    'brgTipe'                  => $detailData['brgTipe'],
                    'brgSN'                    => $detailData['brgSN'],
                    'brgGaransi'               => $detailData['brgGaransi'],

                    'brgJenis'               => $detailData['brgJenis'],
                    'brgUnit'                => $detailData['brgUnit'],
                    'brgSupp'                => $detailData['brgSupp'],

                    'brgHarga'               => $detailData['brgHarga'],
                    'brgSudahMutasi'         => 0,
                    'brgValidasi'            => 0,
                    'created_by'             => Auth::user()->username,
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
                'rapId'             => 'required|numeric',
                'brgJenis'          => 'required',
                'brgTanggalTerima'  => 'required',
                'brgNama'           => 'required',
                'brgMerk'           => 'required',
                'brgTipe'           => 'required',
                'brgSN'             => 'required',
                'brgGaransi'        => 'required',
                'brgHarga'          => 'required',
                'brgMasaSusut'      => 'required',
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

            $this->response = Jadwalrapat::where('rapId', '=', $request->rapId)->update([
                'brgKode'                  => $request->brgKode,
                'brgNama'                  => $request->brgNama,
                'brgTanggalTerima'         => $request->brgTanggalTerima,
                'brgMasaSusut'             => $request->brgMasaSusut,
                'brgMerk'                  => $request->brgMerk,
                'brgTipe'                  => $request->brgTipe,
                'brgSN'                    => $request->brgSN,
                'brgGaransi'               => $request->brgGaransi,

                'brgJenis'               => $request->brgJenis,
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
            $this->response = Jadwalrapat::where('rapId', '=', $request->id)->delete();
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
        $data = Jadwalrapat::with(['listpeserta']);
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;font-size:20px;"'.
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->rapId . '"' .
                    ' data-action-url="jadwalrapat/formEdit/"' .
                    ' data-bs-target="#form-modal"><center><i class="icon-pencil"></i></center></a>'.
                    '<a onclick="listPeserta(\'' . $data->rapId . '\');" style="color:blue;font-size:20px;margin-right: 10px;"><center><i class="icon-user"></i></center></a>'.
                    '<a onclick="deleteData(\'' . $data->rapId . '\');" style="color:red;font-size:20px;"><center><i class="icon-trash"></i></center></a>'.
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tablePeserta(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Listpeserta::where('lpRapId', '=', $request->id)->get();
        return DataTables::of($data)
        ->make(true);
    }
}
