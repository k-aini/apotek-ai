<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use App\Models\Cabang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\GiziBahanOut;
use Exception;
use Yajra\DataTables\DataTables;

class GiziPenerimaanController extends Controller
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
        return view('gizi.out-gizi-bahan.penerimaan', [
            'url' => url('/gizi-penerimaan/validasiData'),
        ]);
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


            //update validasi Gizi bahan keluar
            $this->response = GiziBahanOut::where('id', '=', $request->id)->update([
                'diterima' => 1,
                'tgl_diterima'=>date('Y-m-d'),
                'diterima_by'   =>Auth::user()->name,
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
        $user    = Auth::user();
        if (($user->group_id == 1 || $user->group_id == 8)){

        $data = GiziBahanOut::where('validasi', '=', 1)
                ->where('diterima','=',0) 
                ->with(['jenis', 'stok','unit'])
                ->get();
        }
        else{
            $data = GiziBahanOut::where('validasi', '=', 1)
                ->where('diterima','=',0)
                ->where ('unit_id','=', $user->unit)
                ->with(['jenis', 'stok','unit'])
                ->get();
        }

        return DataTables::of($data)
            ->addColumn('ket', function ($data) {
                if ($data->diterima == NULL) {
                    $ket = 'DAPUR';
                } else if ($data->diterima == 1) {
                    $ket = 'Sudah Diterima';
                } else {
                    $ket = 'Belum Diterima';
                }
                return $ket;
            })

            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->id . '\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i> Terima</center></a>'.
                            '</center>';
                return $checkbox;
            })

        ->rawColumns(['ket','checkbox'])
        ->make(true);
    }
}
