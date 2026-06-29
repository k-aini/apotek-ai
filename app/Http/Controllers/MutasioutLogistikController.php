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
                
                    
                    

                    
                                $sisa_takaran = $request->qty;
                                $cekStock = Inputlogistik::where('brgKode', '=', $request->mbBrgKodeMutasi)->first();
                                    Inputlogistik::where('brgKode', '=', $request->mbBrgKodeMutasi)
                                    ->update([
                                            'brgStok'               => $cekStock->brgStok-$request->qty,
                                            'qtyKeluar'             => $cekStock->qtyKeluar+$request->qty,
                                            'updated_by'            => $request->username
                                            ]);
                                
                                foreach (Logistik_masuk::where('brgKode', '=', $request->mbBrgKodeMutasi)
                                                              ->where('qty_sisa', '>', 0)
                                                              ->orderBy('brgTanggalTerima', 'asc')
                                                              ->get() as $pembelian) {

                                
                                  
                                    $jumlah_pemakaian = min($sisa_takaran, $pembelian->qty_sisa);
                                    $harga_total = $jumlah_pemakaian * $pembelian->harga;

                                    $this->response = Logistik_keluar::create([

                                        'idMutasi'          => $request->mbNoMutasi,
                                        'brgKode'           => $request->mbBrgKodeMutasi,
                                        'qty'               => $jumlah_pemakaian,
                                        'qty_sisa'          => $jumlah_pemakaian,  
                                        'tgl_mutasi'        => $tgl,
                                        'unitAwal'          => 0,
                                        'unitTujuan'        => $request->mbUnit_hidden,
                                        'brgHarga'          => $pembelian->brgHarga,
                                        'status'            => 1,
                                        'approval'          => 0,
                                        'ApprovalKet'       => '-',
                                        'id_asal'           =>0,
                                        'id_masuk'          => $pembelian->id,
                                        'created_by'       =>  Auth::user()->name,
                                        'updated_by'       => Auth::user()->name
                                        
                                    
                                    ]);
                                    $pembelian->update(['qty_sisa' => $pembelian->qty_sisa - $jumlah_pemakaian]);
                                    $sisa_takaran -= $jumlah_pemakaian;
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

    public function insertMutasiPaket(Request $request) 
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $requestData = json_decode($request->input('data'), true); 
            $user = Auth::user();
            $group = Groups::where('id', $user->group_id)->first();
            $isAdmin = ($group->id == 1 || $group->id == 5 || $group->id == 6);

            DB::beginTransaction();
            foreach ($requestData['detail'] as $detailData) { 
                $sisa_takaran = $detailData['qty'];
                $tgl = date_create_from_format('Y-m-d', $detailData['tglMut']);

                if ($isAdmin) {
                    // Logika Mutasi Awal (Gudang -> Unit)
                    $cekStock = Inputlogistik::where('brgKode', '=', $detailData['kdBrg'])->first();
                    Inputlogistik::where('brgKode', '=', $detailData['kdBrg'])
                        ->update([
                            'brgStok'       => $cekStock->brgStok - $sisa_takaran,
                            'qtyKeluar'     => $cekStock->qtyKeluar + $sisa_takaran,
                            'updated_by'    => $request->username
                        ]);

                    foreach (Logistik_masuk::where('brgKode', '=', $detailData['kdBrg'])
                                    ->where('qty_sisa', '>', 0)
                                    ->orderBy('brgTanggalTerima', 'asc')
                                    ->get() as $pembelian) {
                                        
                        $jumlah_pemakaian = min($sisa_takaran, $pembelian->qty_sisa);
                        
                        $this->response = Logistik_keluar::create([
                            'idMutasi'          => $detailData['mutasi'],
                            'brgKode'           => $detailData['kdBrg'],
                            'qty'               => $jumlah_pemakaian,
                            'qty_sisa'          => $jumlah_pemakaian,  
                            'tgl_mutasi'        => $tgl,
                            'unitAwal'          => 0,
                            'unitTujuan'        => $detailData['uniId'],
                            'brgHarga'          => $pembelian->brgHarga,
                            'status'            => 1,
                            'approval'          => 0,
                            'ApprovalKet'       => '-',
                            'id_asal'           => 0,
                            'id_masuk'          => $pembelian->id,
                            'created_by'        => $request->username,
                            'updated_by'        => $request->username
                        ]);
                        
                        $pembelian->update(['qty_sisa' => $pembelian->qty_sisa - $jumlah_pemakaian]);
                        $sisa_takaran -= $jumlah_pemakaian;
                        if ($sisa_takaran <= 0) {
                            break;
                        }
                    }
                } else {
                    // Logika Mutasi Out (Unit -> Unit)
                    $this->response = Logistik_keluar::create([
                        'idMutasi'          => $detailData['mutasi'], 
                        'brgKode'           => $detailData['kdBrg'],
                        'qty'               => $detailData['qty'],
                        'qty_sisa'          => $detailData['qty'],  
                        'tgl_mutasi'        => $tgl,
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

    

  
    public function formMutasiPaket(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.mutasiout.mutasipaket', [
            'url' => url('/mutasioutLogistik/insertMutasi'),
            'username'   => Auth::user()->username,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
        ]);
    }

    public function getPaketForMutasi(Request $request)
    {
        $q = $request->q ?? '';
        $limit = $request->limit ?? 10;
        $page = $request->page ?? 1;
        $offset = ($page - 1) * $limit;

        $query = \App\Models\LogistikPaket::where('aktif', 1);

        if (!empty($q)) {
            $query->where('nama_paket', 'like', "%{$q}%");
        }

        $total_count = $query->count();
        $items = $query->orderBy('nama_paket', 'asc')->offset($offset)->limit($limit)->get();

        $results = [];
        foreach ($items as $item) {
            $results[] = [
                'id' => $item->id,
                'text' => $item->nama_paket
            ];
        }

        return response()->json([
            'total_count' => $total_count,
            'incomplete_results' => ($offset + $limit) < $total_count,
            'results' => $results
        ]);
    }

    public function getDetailPaketStock(Request $request)
    {
        try {
            $paket_id = $request->paket_id;
            $qty_paket = (int) $request->qty_paket;
            $user = Auth::user();
            $group = Groups::where('id', $user->group_id)->first();
            
            $paketDetails = \App\Models\LogistikPaketDetail::where('logistik_paket_id', $paket_id)->with('barang')->get();
            if ($paketDetails->isEmpty()) {
                throw new Exception("Paket ini kosong atau tidak memiliki detail barang.");
            }

            $responseItems = [];

            foreach ($paketDetails as $detail) {
                $barang = $detail->barang;
                if (!$barang) continue;
                
                $qty_needed = $detail->qty * $qty_paket;
                
                if ($group->id == 1 || $group->id == 5 || $group->id == 6) {
                    // Gudang: Cek baranglogistik (total brgStok)
                    $stok = DB::table('baranglogistik')->where('brgKode', $barang->brgKode)->first();
                    if (!$stok || $stok->brgStok < $qty_needed) {
                        throw new Exception("Stok {$barang->brgNama} di Gudang tidak mencukupi (Dibutuhkan: {$qty_needed}, Tersedia: " . ($stok ? $stok->brgStok : 0) . ").");
                    }

                    // Ambil harga dari pembelian terbaru
                    $masuk = DB::table('logistik_masuk')->where('brgKode', $barang->brgKode)->where('qty_sisa', '>', 0)->orderBy('brgTanggalTerima', 'asc')->first();

                    $responseItems[] = [
                        'id' => $stok->brgId,
                        'id_keluar' => 0, // 0 menandakan dari Gudang
                        'name' => $stok->brgNama,
                        'unit' => 0,
                        'namaunit' => 'Gudang',
                        'kode' => $stok->brgKode,
                        'qty' => $stok->brgStok,
                        'brgStok' => $stok->brgStok,
                        'harga' => $masuk ? $masuk->brgHarga : 0,
                        'mutasilama' => '',
                        'qty_needed' => $qty_needed
                    ];
                } else {
                    // Unit: Cari stok di vwHistoriLogistik
                    $stokQuery = DB::table('vwHistoriLogistik')
                        ->where('statusid', 1)
                        ->where('approvalid', 3)
                        ->where('brgKode', $barang->brgKode)
                        ->where('brgStok', '>=', $qty_needed)
                        ->where('unitTujuanId', $user->unit);

                    $batch_stock = $stokQuery->orderBy('id', 'asc')->first();

                    if (!$batch_stock) {
                        throw new Exception("Stok {$barang->brgNama} di Unit Anda tidak mencukupi (Dibutuhkan: {$qty_needed}).");
                    }

                    $responseItems[] = [
                        'id' => $batch_stock->brgId,
                        'id_keluar' => $batch_stock->id,
                        'name' => $batch_stock->brgNama,
                        'unit' => $batch_stock->unitTujuanId,
                        'namaunit' => $batch_stock->unitTujuan,
                        'kode' => $batch_stock->brgKode,
                        'qty' => $batch_stock->qty, // the original qty of that batch
                        'brgStok' => $batch_stock->brgStok,
                        'harga' => $batch_stock->brgHarga,
                        'mutasilama' => $batch_stock->idMutasi,
                        'qty_needed' => $qty_needed
                    ];
                }
            }

            $this->message = "Data stok ditemukan dan mencukupi.";
            $this->response = $responseItems;
        } catch (Exception $e) {
            $this->message = $e->getMessage();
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
}
