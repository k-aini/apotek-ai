<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Mutasilogistik;
use App\Models\Listbaranglogistik;
use App\Models\logistik_keluar;
use App\Models\Inputlogistik;
use App\Models\BarangUnit;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;
use Carbon\Carbon;

class MutasiinLogistikController extends Controller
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
        return view('logistik.mutasiin.index', []);
    }

    public function formListBarang(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.mutasiin.listbarang', []);
    }

    public function formMutasiIn(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $logistik = BarangUnit::where('nama', 'LIKE', '%LOGISTIK%')->first();
        return view('logistik.mutasiin.mutasiin', [
            'url'        => url('/mutasiinlogistik/insertData'),
            'idlogistik'     => $logistik->id, 
            'nmlogistik'     => $logistik->nama, 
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
                $this->response = logistik_keluar::create([
                    'idMutasi'          => $detailData['mutasi'],
                    //'id'                => $detailData['idBrg'],
                    'brgKode'           => $detailData['kdBrg'],
                    'tgl_mutasi'        => $detailData['tglMut'],
                    'unitAwal'          => $detailData['aUniId'],
                    'unitTujuan'        => $detailData['uniId'],
                    'qty'               => $detailData['qty'],
                    'kondisi'           => $detailData['kondisi'],
                    'brgHarga'          => $detailData['harga'],
                    'kondisi'           => $detailData['kondisi'],
                    'status'            => 2,
                    'approval'          => 0,
                    'ApprovalKet'       => '-',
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
        $group   = Groups::where('id', $user->group_id)->first();
        if($group->id == 1|| $group->id == 5 || $group->id == 6 || $group->id == 7){
            $tgllalu = Carbon::now()->subDays(3);
            $data    = Mutasilogistik::where('statusid', '=', 2)->where('tgl_mutasi', '>=', $tgllalu)->with(['barang']);
        }
        else{
            $tgllalu = Carbon::now()->subDays(3);
            $data    = Mutasilogistik::where('statusid', '=', 2)->where('tgl_mutasi', '>=', $tgllalu)->where('unitTujuanId', '=', Auth::user()->unit)->with(['barang']);
        }
        return DataTables::of($data)
            
            ->make(true);
    }

    public function tableListBarang(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        $group   = Groups::where('id', $user->group_id)->first();
        if($group->id == 1|| $group->id == 5 || $group->id == 6 || $group->id == 7){

            //$data = Mutasilogistik::select('*');
           $data = Mutasilogistik::select('brgKode','idMutasi', 'brgNama','kondisi', 'unitAwal', 'unitAwalid', 'tgl_mutasi', DB::raw('SUM(qty) as qty'))
                                    ->where('statusid', '=', 2)
                                    ->groupBy('brgKode', 'brgNama',  'unitAwal','kondisi', 'unitAwalid','unitTujuan', 'tgl_mutasi','idMutasi');
        }
        else{

            $data = Mutasilogistik::select('brgKode', 'brgNama','idMutasi', 'unitAwal','kondisi', 'unitAwalid', 'tgl_mutasi', DB::raw('SUM(qty) as qty'))
                                    ->where('statusid', '=', 2)
                                    ->where('unitAwalid', '=', Auth::user()->unit)
                                    ->groupBy('brgKode','idMutasi', 'brgNama','unitAwal','kondisi', 'unitAwalid', 'unitTujuan', 'tgl_mutasi');
        }
        return DataTables::of($data)
        
        ->make(true);
    }

    
}
