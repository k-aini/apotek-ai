<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Inputaset;
use App\Models\Rptlistbarang;
use App\Models\Listbarangaset;
use App\Models\Mutasiaset;
use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class KoreksiasetController extends Controller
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
        if($user->group_id == 1 || $user->group_id == 2 || $user->group_id == 6){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }

        return view('aset.koreksiaset.index', [
            'validasi' => $validasi,
            'url'      => url('/koreksiaset/updateData'),
        ]);
    }

    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgId'             => 'required|numeric',
                'brgTanggalTerima'  => 'required',
                'brgNama'           => 'required',
                'brgMerk'           => 'required',
                'brgTipe'           => 'required',
                'brgSN'             => 'required',
                'brgHarga'          => 'required',
                'brgKode'           => 'required',
                'brgKet'            => 'required',
                'brgSupp'           => 'required',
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
            $this->response = Inputaset::where('brgId', '=', $request->brgId)->update([
                'brgKode'                  => $request->brgKode,
                'brgNama'                  => $request->brgNama,
                'brgTanggalTerima'         => $request->brgTanggalTerima,
                'brgMerk'                  => $request->brgMerk,
                'brgTipe'                  => $request->brgTipe,
                'brgSN'                    => $request->brgSN,
    
                'brgHarga'                 => $request->brgHarga,
                'brgSupp'                  => $request->brgSupp,
                'brgKet'                   => $request->brgKet,
                'updated_by'               => Auth::user()->username,
            ]);

            $getMutasi = Mutasiaset::where('mbBrgId', '=', $request->brgId)->first();
            $kodelama  = $getMutasi->mbBrgKode;
            Mutasiaset::where('mbBrgId', '=', $request->brgId)->update([
                'mbBrgKode'                  => $request->brgKode,
                'mbBrgNama'                  => $request->brgNama,
                'mbBrgKodeMutasi'            => $request->brgKode.'-'.$getMutasi->mbUnit,
                'updated_by'                 => Auth::user()->username,
            ]);

            $filename  = uniqid('qr_', true) . '.png';
            $path      = public_path('storage/barcode/'.$filename);

            $url = url('historymutasiaset/' . $request->brgKode.'-'.$getMutasi->mbUnit);
            $qr = QrCode::format('svg')
                ->color(0, 0, 0)
                ->size(200)
                ->eye('square')
                ->style('square')
                ->generate($url, $path);
            
            Listbarangaset::where('lbBrgKode', '=', $kodelama)->update([
                'lbBrgKode'                  => $request->brgKode,
                'lbBrgNama'                  => $request->brgNama,
                'lbBrgKodeMutasi'            => $request->brgKode.'-'.$getMutasi->mbUnit,
                'lbQr'                       => $filename,
                'updated_by'                 => Auth::user()->username,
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
        $data = Inputaset::with(['unit', 'supplier'])->where('brgSudahMutasi', '=', 1);
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                    $btn = '<center>' .
                                '<a onclick="koreksiData(\'' . $data->brgId . '\')" style="color:green;margin-right: 10px;font-size:20px;"<i class="icofont icofont-checked"></i></a>'.
                            '</center>';
                    return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function getData(Request $request)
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
            $this->response      = Inputaset::where('brgId', '=', $request->id)->first();
            $this->columns       = $this->response->getFillable();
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
            'column'   => $this->columns,
        ], $this->code);
    }
}
