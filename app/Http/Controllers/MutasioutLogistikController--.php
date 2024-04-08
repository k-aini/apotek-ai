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

class MutasioutLogistikController1 extends Controller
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
        if($group->name == 'Admin Logistik' || $group->name == 'Administrator' || $group->name == 'Kepala Aset&Logistik'){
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

    public function insertData1(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $requestData = json_decode($request->input('data'), true);

            DB::beginTransaction();
            foreach ($requestData['detail'] as $detailData) { 
               // dd($detailData['id_masuk']);
                $this->response = Logistik_keluar::create([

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
                    'id_masuk'          => $detailData['id_masuk'],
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
    public function insertData(Request $request) 
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgKode'                    => 'required',
                'mbTanggalMutasi'           => 'required',
                'mbBrgNama'                 => 'required',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], 200);
            }

            DB::beginTransaction();
            $tgl_beli1 = $request->mbTanggalMutasi;
            $parts = explode('-', $tgl_beli1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                
                    
                    

                    //dd($request->mbUnit_hidden);
                                $sisa_takaran = $request->qty;
                                $cekStock = Inputlogistik::where('brgKode', '=', $request->mbBrgKodeMutasi)->first();
                                // Lakukan pengulangan untuk mencari LinenPembelianBahan yang sesuai
                                foreach (Logistik_masuk::where('brgKode', '=', $request->mbBrgKodeMutasi)
                                                              ->where('qty_sisa', '>', 0)
                                                              ->orderBy('brgTanggalTerima', 'asc')
                                                              ->get() as $pembelian) {

                                
                                    // Lakukan perhitungan harga berdasarkan takaran yang digunakan
                                    $jumlah_pemakaian = min($sisa_takaran, $pembelian->qty_sisa);
                                    $harga_total = $jumlah_pemakaian * $pembelian->harga;

                                    $this->response = Logistik_keluar::create([

                                        'idMutasi'          => $request->mbNoMutasi,
                                        'brgKode'           => $request->mbBrgKodeMutasi,
                                        'qty'               => $request->qty,  
                                        'tgl_mutasi'        => $request->mbTanggalMutasi,
                                        'unitAwal'          => 0,
                                        'unitTujuan'        => $request->mbUnit_hidden,
                                        'brgHarga'          => $pembelian->harga,
                                        'status'            => 1,
                                        'approval'          => 0,
                                        'ApprovalKet'       => '-',
                                        'id_asal'           =>0,
                                        'id_masuk'          => $pembelian->id,
                                        'created_by'       =>  Auth::user()->name,
                                        'updated_by'       => Auth::user()->name
                                        
                                    
                                    ]);
                                    // Kurangi takaran dari qty_sisa
                                    $pembelian->update(['qty_sisa' => $pembelian->qty_sisa - $jumlah_pemakaian]);
                                    // Update stok bahan
                                    $cekStock->update(['stock' => $cekStock->stock - $jumlah_pemakaian]);
                                    // Kurangi sisa_takaran berdasarkan jumlah yang telah digunakan
                                    $sisa_takaran -= $jumlah_pemakaian;
                                    // Jika sisa_takaran sudah 0, hentikan iterasi
                                    if ($sisa_takaran <= 0) {
                                        break;
                                    }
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
                    'id_asal'           => $detailData['mutasilama'],
                ]);
                 
                 $qtymasuk = ($detailData['qtyawal']) - ($detailData['qty']);

                Logistik_keluar::where('id', '=', $detailData['id_keluar'])->update([
                        'qty'               => $qtymasuk,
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
        if($user->group_id == 1 || $user->group_id == 3 || $user->group_id == 6 || $user->group_id == 4){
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
        if($group->id == 1|| $group->id == 4 || $group->id == 6 ){
            $data    = Mutasilogistik::with(['barang']);
        }
        else{
            $data    = Mutasilogistik::where('unitTujuan', '=', Auth::user()->unit_name)->with(['barang']);
        }
       
        return DataTables::of($data)

        ->make(true);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $nomorMutasi = $request->nomorMutasi;
            $data    = Mutasilogistik::with(['barang','awal','tujuan'])
                                    ->where('idMutasi', $nomorMutasi)
                                    ->get();
       
        return DataTables::of($data)

        ->make(true);
    }

    

  
}
