<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Exception;
use Yajra\DataTables\DataTables;
use App\Models\Prosesdicom;
use Illuminate\Support\Facades\Auth;

class ErmRadiologyController extends Controller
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

        return view('k-dicom.ermradiology.index', [
            'url'   => url('/ermradiology/insertData')
        ]);
    }

    public function findPasien(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('k-dicom.ermradiology.findpasien', [
            'url' => url('/barang-unit/insertData'),
        ]);
    }

    public function putIntoIndex(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'ID' => 'required',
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
            $this->response = $data = DB::connection('sqlsrv2')
            ->table('TRANSAKSIPASIEND')
            ->join('TRANSAKSIPASIEN', 'TRANSAKSIPASIEN.FTNO_TRANSAKSI', '=', 'TRANSAKSIPASIEND.FDTNO_TRANSAKSI')
            ->join('PASIEN', 'PASIEN.KD_PASIEN', '=', 'TRANSAKSIPASIEN.FTKD_PASIEN')
            ->select('FDTNO_TRANSAKSI', 'FDTNOMER',
                    'FDTTGL_TRANSAKSI', 'FDTKD_PRODUK', 'FDTKDPRODUKN', 
                    'FDTKD_UNIT', 'FDTTGL_BERLAKU', 'FTNO_TRANSAKSI',
                    'FTKD_PASIEN', 'FKUNCI', 'KD_PASIEN',
                    'NAMAPASIEN', 'TGL_LAHIR', 'ALAMAT'
                    )
            ->groupBy(
                'FDTNO_TRANSAKSI', 'FDTNOMER',
                'FDTTGL_TRANSAKSI', 'FDTKD_PRODUK', 'FDTKDPRODUKN', 
                'FDTKD_UNIT', 'FDTTGL_BERLAKU', 'FTNO_TRANSAKSI',
                'FTKD_PASIEN', 'FKUNCI', 'KD_PASIEN',
                'NAMAPASIEN', 'TGL_LAHIR', 'ALAMAT'
            )
            ->where('FDTKD_UNIT', '=', 'PK019')
            ->where('FDTNO_TRANSAKSI', '=', $request->ID)
            ->whereNotIn('FDTKDPRODUKN', ['CASH'])
            ->get();

            $this->message = "Data berhasil dikirim";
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

    public function tableFind(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        if($request->allpass == 2){
            $data = DB::connection('sqlsrv2')
            ->table('TRANSAKSIPASIEND')
            ->join('TRANSAKSIPASIEN', 'TRANSAKSIPASIEN.FTNO_TRANSAKSI', '=', 'TRANSAKSIPASIEND.FDTNO_TRANSAKSI')
            ->join('PASIEN', 'PASIEN.KD_PASIEN', '=', 'TRANSAKSIPASIEN.FTKD_PASIEN')
            ->select('FDTNO_TRANSAKSI', 'FDTNOMER',
                    'FDTTGL_TRANSAKSI', 'FDTKD_PRODUK', 'FDTKDPRODUKN', 
                    'FDTKD_UNIT', 'FDTTGL_BERLAKU', 'FTNO_TRANSAKSI',
                    'FTKD_PASIEN', 'FKUNCI', 'KD_PASIEN',
                    'NAMAPASIEN', 'TGL_LAHIR', 'ALAMAT'
                    )
            ->groupBy(
                'FDTNO_TRANSAKSI', 'FDTNOMER',
                'FDTTGL_TRANSAKSI', 'FDTKD_PRODUK', 'FDTKDPRODUKN', 
                'FDTKD_UNIT', 'FDTTGL_BERLAKU', 'FTNO_TRANSAKSI',
                'FTKD_PASIEN', 'FKUNCI', 'KD_PASIEN',
                'NAMAPASIEN', 'TGL_LAHIR', 'ALAMAT'
            )
            ->where('FDTKD_UNIT', '=', 'PK019')
            ->whereNotIn('FDTKDPRODUKN', ['CASH'])
            ->get();
        }
        else{
            $data = DB::connection('sqlsrv2')
            ->table('TRANSAKSIPASIEND')
            ->join('TRANSAKSIPASIEN', 'TRANSAKSIPASIEN.FTNO_TRANSAKSI', '=', 'TRANSAKSIPASIEND.FDTNO_TRANSAKSI')
            ->join('PASIEN', 'PASIEN.KD_PASIEN', '=', 'TRANSAKSIPASIEN.FTKD_PASIEN')
            ->select('FDTNO_TRANSAKSI', 'FDTNOMER',
                    'FDTTGL_TRANSAKSI', 'FDTKD_PRODUK', 'FDTKDPRODUKN', 
                    'FDTKD_UNIT', 'FDTTGL_BERLAKU', 'FTNO_TRANSAKSI',
                    'FTKD_PASIEN', 'FKUNCI', 'KD_PASIEN',
                    'NAMAPASIEN', 'TGL_LAHIR', 'ALAMAT'
                    )
            ->groupBy(
                'FDTNO_TRANSAKSI', 'FDTNOMER',
                'FDTTGL_TRANSAKSI', 'FDTKD_PRODUK', 'FDTKDPRODUKN', 
                'FDTKD_UNIT', 'FDTTGL_BERLAKU', 'FTNO_TRANSAKSI',
                'FTKD_PASIEN', 'FKUNCI', 'KD_PASIEN',
                'NAMAPASIEN', 'TGL_LAHIR', 'ALAMAT'
            )
            ->where('FDTKD_UNIT', '=', 'PK019')
            ->where('FDTTGL_TRANSAKSI', '=', $request->tgl_transaksi)
            ->whereNotIn('FDTKDPRODUKN', ['CASH'])
            ->get();
        }
        
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                            '<a onclick="sendToIndex(\'' . $data->FDTNO_TRANSAKSI . '\')" class="btn btn-sm btn-success" title="Klik untuk Validasi"><center><i class="icofont icofont-plus"></i></center></a>'.
                        '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }
}
