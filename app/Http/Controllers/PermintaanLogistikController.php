<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LogistikPermintaanD;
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
            'url' => url('/permintaanlogistik/insertData'),
        ]);
    }

    public function formPermintaan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.permintaan-logistik.form', [
            'url' => url('/permintaanlogistik/insertData'),
            'username'   => Auth::user()->username,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
        ]);
    }

    

    public function formMutasiOut(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.mutasiout.mutasiout', [
            'url' => url('/mutasioutLogistik/insertMutasi'),
            'username'   => Auth::user()->username,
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
                $this->response = LogistikPermintaanD::create([

                    'idMutasi'          => $detailData['mutasi'],
                    'brgKode'           => $detailData['kdBrg'],
                    'qty'               => $detailData['qty'],  
                    'tgl_mutasi'        => $detailData['tglMut'],
                    'unitAwal'          => 0,
                    'unitTujuan'        => $detailData['uniId'],
                    'brgHarga'          => $detailData['harga'],
                    'status'            => 1,
                    'approval'          => 0,
                    'ApprovalKet'       => '-',
                    'created_by'        => $request->username,
                    'id_asal'           =>0,
                ]);

                $qtylogistik = $detailData['brgqtyawal'] - $detailData['qty'];

                LogistikPermintaan::where('brgKode', '=', $detailData['kdBrg'])
                    ->update([
                        'brgStok'       => $qtylogistik,
                        'updated_by'    => $request->username,  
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
        $table = LogistikPermintaanD::with(['permintaan'])->select([
            'logistik_permintaanD.*',
        ]);
        return DataTables::of($table)
            ->addColumn('btn', function ($data) {
                if (!$data->tgl_approval) {
                    if(in_array($data->approval,[0])){
                        $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm btn-edit">' .
                        'Edit' .
                        '</button>' .
                        '<button class="btn btn-danger btn-sm"' .
                        ' onclick="batalRegistrasi(\'' . $data->id . '\');">' .
                        'Batal' .
                        '</button>' .
                        '</div>' .
                        '</center>';
                    }else{
                        return '';
                    }
                    
                    return $btn;
                } else {
                    return 'Dibatalkan' .
                        '<br><small>' . $data->keterangan_batal . '</small>';
                }
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    

    

  
}
