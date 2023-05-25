<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use BaconQrCode\Encoder\QrCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Mutasiaset;
use App\Models\Historymutasiaset;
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
        if($group->name == 'Admin' || $group->name == 'Administrator'){
            $mutasiawal = 1;
        }
        else{
            $mutasiawal = 0;
        }
        
        return view('aset.mutasiout.index', [
            'mutasiawal' => $mutasiawal,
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

    public function formMutasiAwal(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('aset.mutasiout.mutasiawal', [
            'url' => url('/mutasiout/insertData'),
            'username'     => Auth::user()->username,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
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
                $this->response = Mutasiaset::create([
                    'mbNoMutasi'        => $detailData['mutasi'],
                    'mbBrgId'           => $detailData['idBrg'],
                    'mbBrgKode'         => $detailData['kdBrg'],
                    'mbBrgKodeMutasi'   => $detailData['kdBrgLm'],
                    'mbBrgNama'         => $detailData['nmBrg'],
                    'mbTanggalMutasi'   => $detailData['tglMut'],
                    'mbAsalUnit'        => $detailData['aUniId'],
                    'mbAsalUnitNama'    => $detailData['aUniNm'],
                    'mbUnit'            => $detailData['uniId'],
                    'mbUnitNama'        => $detailData['uniNm'],

                    'mbStatusMutasi'    => 1,
                    'mbApproval'        => 0,
                    'mbApprovalKet'     => '-',
                    'created_by'        => $request->username,
                ]);

                Inputaset::where('brgId', '=', $detailData['idBrg'])->update([
                    'brgSudahMutasi'    => 1,
                    'updated_by'        => $request->username
                ]);

                Historymutasiaset::create([
                    'hbNoMutasi'        => $detailData['mutasi'],
                    'hbBrgId'           => $detailData['idBrg'],
                    'hbBrgKode'         => $detailData['kdBrg'],
                    'hbBrgKodeMutasi'   => $detailData['kdBrgLm'],
                    'hbBrgNama'         => $detailData['nmBrg'],
                    'hbTanggalMutasi'   => $detailData['tglMut'],
                    'hbAsalUnit'        => $detailData['aUniId'],
                    'hbAsalUnitNama'    => $detailData['aUniNm'],
                    'hbUnit'            => $detailData['uniId'],
                    'hbUnitNama'        => $detailData['uniNm'],

                    'hbStatusMutasi'    => 1,
                    'created_by'        => $request->username,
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        $varuser = User::where('id', $user->group_id)->first();
        if($varuser->name == 'Admin' || $varuser->name == 'Administrator' || $varuser->name == 'Admin Aset' || $varuser->name == 'Aset & Logistik'){
            $data    = Mutasiaset::with(['barang']);
        }
        else{
            // $data    = Mutasiaset::where('mbUnit', '=', Auth::user()->unit)->with(['barang']);
            $data    = Mutasiaset::with(['barang']);
        }
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;"'.
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->mbNoMutasi . '"' .
                    ' data-action-url="mutasiout/formEdit/"' .
                    ' data-bs-target="#form-modal"><center><i class="icofont icofont-edit"></i></center></a>'.
                    '<a onclick="printQR(\'' . $data->mbNoMutasi . '\');" style="color:black;" title="Print QR"><center><i class="icofont icofont-qr-code"></i></center></a>'.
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
        $data = Inputaset::where('brgValidasi', '=', 1)->where('brgSudahMutasi', '=', 0)->with(['jenis','kategori', 'golongan', 'unit', 'supplier']);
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
