<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Mutasilogistik;
use App\Models\Logistik_keluar;
use App\Models\Logistik_masuk;
use App\Models\Inputlogistik;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;
use Carbon\Carbon;

class MutasioutLogistikController extends Controller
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
        
        return view('logistik.mutasiout.index', [
            'mutasiawal' => $mutasiawal,
        ]);
    }

    public function formMutasiAwal(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.mutasiout.mutasiawal', [
            'url' => url('/mutasioutLogistik/insertData'),
            'username'   => Auth::user()->username,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
        ]);
    }

    public function formListBarang(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.mutasiout.listbarang', []);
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
                $this->response = Logistik_keluar::create([

                    'idMutasi'          => $detailData['mutasi'],
                    'brgKode'           => $detailData['kdBrg'],
                    'qty'               => $detailData['qty'],  
                    'tgl_mutasi'         => $detailData['tglMut'],
                    'unitAwal'          => 0,
                    'unitTujuan'        => $detailData['uniId'],
                    //'unitTujuan'        => $detailData['aUniId'],
                    'brgHarga'        => $detailData['harga'],
                    'status'            => 1,
                    'approval'          => 0,
                    'ApprovalKet'       => '-',
                    'created_by'        => $request->username,
                ]);

                $qtylogistik = $detailData['brgqtyawal'] - $detailData['qty'];

                Inputlogistik::where('brgKode', '=', $detailData['kdBrg'])
                    ->update([
                        'brgStok' => $qtylogistik,
                        'updated_by' => $request->username
                    ]);
                
                /*
                $qtylogistik = ($detailData['brgqtyawal']) - ($detailData['qty']);  
                Inputlogistik::where('brgKode', '=', $detailData['kdBrg'])->update([
                    'brgStok'    => $qtylogistik,
                    'updated_by'        => $request->username
                ]);
                */

                $qtymasuk = $detailData['qtyawal'] - $detailData['qty'];

                Logistik_masuk::where('id', '=', $detailData['idBrg'])
                    ->update([
                        'qty' => $qtymasuk,
                        'updated_by' => $request->username
                    ]);

                /*$qtymasuk = ($detailData['qtyawal']) - ($detailData['qty']);

                Logistik_masuk::where('id', '=', $detailData['idBrg'])->update([
                        'qty'    => $qtymasuk,
                        'updated_by'        => $request->username
                   

                ]);
                */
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

    public function insertMutasi(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $requestData = json_decode($request->input('data'), true);

            DB::beginTransaction();
            foreach ($requestData['detail'] as $detailData) {
                $this->response = Logistik_keluar::create([
                 

                    'idMutasi'          => $detailData['mutasi'],
                    'brgKode'           => $detailData['kdBrg'],
                    'qty'               => $detailData['qty'],  
                    'tgl_mutasi'        => $detailData['tglMut'],
                    'unitAwal'          => $detailData['aUniId'],
                    'unitTujuan'        => $detailData['uniId'],
                    'brgHarga'          => $detailData['harga'],
                    'status'            => 1,
                    'approval'          => 0,
                    'ApprovalKet'       => '-',
                    'created_by'        => $request->username,
                ]);
                 
        
                // $qtylogistik = ($detailData['brgqtyawal']) - ($detailData['qty']);
                 $qtymasuk = ($detailData['qtyawal']) - ($detailData['qty']);
                 $hargalama = ($detailData['hargaawal']) - ($detailData['harga']);

              
                // Inputlogistik::where('brgKode', '=', $detailData['kdBrg'])->update([
                //     'brgStok'    => $qtylogistik,
                //     'updated_by'        => $request->username
                // ]);

                Logistik_keluar::where('id', '=', $detailData['id_keluar'])->update([
                        'qty'               => $qtymasuk,
                        'brgHarga'          => $hargalama,
                        'updated_by'        => $request->username
                   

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
        if($group->id == 1|| $group->id == 5 || $group->id == 6 ){
            $tgllalu = Carbon::now()->subDays(3);
            $data    = Mutasilogistik::where('statusid', '=', 1)->where('tgl_mutasi', '>=', $tgllalu)
            ->with(['barang']);
       }
        else{
           $tgllalu = Carbon::now()->subDays(3);
            $data    = Mutasilogistik::where('statusid', '=', 1)->where('tgl_mutasi', '>=', $tgllalu)->where('unitAwal', '=', Auth::user()->unit_name)
            ->with(['barang']);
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
        if($group->id == 1|| $group->id == 5 || $group->id == 6 ){
            $data    = Mutasilogistik::with(['barang']);
        }
        else{
            $data    = Mutasilogistik::where('unitTujuan', '=', Auth::user()->unit_name)->with(['barang']);
        }
       
        return DataTables::of($data)

        ->make(true);
    }

    

  
}
