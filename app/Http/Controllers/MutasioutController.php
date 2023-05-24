<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use BaconQrCode\Encoder\QrCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Inputaset;
use App\Models\JenisAset;
use App\Models\GolonganAset;
use App\Models\KategoriAset;
use App\Models\Unit;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class MutasioutController extends Controller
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

        return view('aset.mutasiout.index', [
            'validasi' => $validasi,
        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('aset.mutasiout.form', [
            'url' => url('/mutasiout/insertData'),
            'editdata' => 0,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Inputaset::where('brgId', $request->id)->first();
        return view('aset.mutasiout.form', [
            'url' => url('/mutasiout/updateData'),
            'data' => $data,
            'editdata' => 1,
        ]);
    }

    public function formValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Inputaset::where('brgValidasi', '=', 0)->get();
        return view('aset.mutasiout.validasi', [
            'url' => url('/mutasiout/validasiData'),
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgKat'            => 'required',
                'brgGol'            => 'required',
                'brgJenis'          => 'required',
                'brgUnit'           => 'required',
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

            $this->response = Inputaset::create([
                'brgKode'                  => $request->brgKode,
                'brgNama'                  => $request->brgNama,
                'brgTanggalTerima'         => $request->brgTanggalTerima,
                'brgMasaSusut'             => $request->brgMasaSusut,
                'brgMerk'                  => $request->brgMerk,
                'brgTipe'                  => $request->brgTipe,
                'brgSN'                    => $request->brgSN,
                'brgGaransi'               => $request->brgGaransi,

                'brgKat'                 => $request->brgKat,
                'brgGol'                 => $request->brgGol,
                'brgJenis'               => $request->brgJenis,
                'brgUnit'                => $request->brgUnit,
                'brgSupp'                => $request->brgSupp,

                'brgHarga'               => $request->brgHarga,
                'brgSudahMutasi'         => 0,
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Inputaset::where('brgValidasi', '=', 1)->with(['jenis','kategori', 'golongan', 'unit', 'supplier']);
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;"'.
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->brgId . '"' .
                    ' data-action-url="mutasiout/formEdit/"' .
                    ' data-bs-target="#form-modal"><center><i class="icofont icofont-edit"></i></center></a>'.
                    '<a onclick="printQR(\'' . $data->brgId . '\');" style="color:black;" title="Print QR"><center><i class="icofont icofont-qr-code"></i></center></a>'.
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
        $data = Inputaset::where('brgValidasi', '=', 0)->with(['jenis','kategori', 'golongan', 'unit', 'supplier']);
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
