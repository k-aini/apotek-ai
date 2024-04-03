<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\LinenCuci;
use App\Models\LinenCuciDetail;
use App\Models\LinenKering;
use App\Models\LinenFormulaSub;
use App\Models\LinenPembelianBahan;
use App\Models\LinenStockBahan;
use App\Models\LinenStockUnit;
use App\Models\LinenStock;
use App\Models\BarangUnit;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;
use Carbon\Carbon;

class LinenCuciController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $jenis;

    public function __construct()
    {
        $this->middleware('auth');
        $this->jenis = [
            'Non Infeksius',
            'Infeksius',
        ];
    }

    public function index()
    {
       
        if( Auth::user()->unit == 36 || Auth::user()->unit ==1 ){
            $mutasiawal = 1;
        }
        else{
            $mutasiawal = 0;
        }
        
        return view('linen.cuci.index', [
            'mutasiawal' => $mutasiawal,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LinenCuci::where('id', $request->id)->first();
        $aset = BarangUnit::where('nama', 'LIKE', '%linen%')->first();
        return view('linen.cuci.mutasi', [
            'url' => url('/linenJenis/updateData'),
            'data' => $data,
            'username'          => Auth::user()->username,
            'unitId'            => Auth::user()->unit,
            'idLinen'           => $aset->id, 
            'nmLinen'           => $aset->nama,
            'jenis'             => $this->jenis,
        ]);
    }

    public function formListBarang(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }

        return view('linen.cuci.listbarang', []);
    }

    public function formbarangLinen(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }

        return view('linen.cuci.listbarangLinen', []);
    }

    public function formCuci(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        } 
        return view('linen.cuci.cuci', [
            'jenis'             => $this->jenis,
            'url'               => url('/linen-cuci/insertCuci'),
            'username'          => Auth::user()->username,
            'unitId'            => Auth::user()->unit,
        ]);
    }

    public function formKering(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('linen.cuci.kering', [
            'jenis'             => $this->jenis,
            'url'               => url('/linen-cuci/insertKering'),
            'username'          => Auth::user()->username,
            'unitId'            => Auth::user()->unit,
        ]);
    }


    public function insertCuci(Request $request) 
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'mesin_id1'        => 'required',
                'tgl_cuci'         => 'required',
                'jumlah'           => 'required',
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
            $tgl_beli1 = $request->tgl_cuci;
            $parts = explode('-', $tgl_beli1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                $this->response = LinenCuci::create([
                        'kode_cuci'         => now()->format('Ymd-His')
                        ,'jumlah'           => $request->jumlah
                        ,'satuan'           =>'Kg'
                        ,'mesin_id'         => $request->mesin_id1
                        ,'formula_id'       => $request->formula_id1
                        ,'tgl_cuci'         =>  $tgl
                        ,'pic'              =>  Auth::user()->name
                        ,'created_by'       =>  Auth::user()->name
                        ,'updated_by'       => Auth::user()->name
                        
                    ]);
                    
                    

                    
                    $cekformula = LinenFormulaSub::where('linenFormula_kode', '=', $request->formula_id1)->get();
                    
                    

                        if ($cekformula->isNotEmpty()) {

                            foreach ($cekformula as $item) {
                                $sisa_takaran = $item->takaran * $request->jumlah;
                                $cekStock = LinenStockBahan::where('bahan_sub_id', '=', $item->bahan_id)->first();
                                // Lakukan pengulangan untuk mencari LinenPembelianBahan yang sesuai
                                foreach (LinenPembelianBahan::where('bahan_sub_id', '=', $item->bahan_id)
                                                              ->where('qty_sisa', '>', 0)
                                                              ->orderBy('tgl_beli', 'asc')
                                                              ->get() as $pembelian) {
                                    // Lakukan perhitungan harga berdasarkan takaran yang digunakan
                                    $jumlah_pemakaian = min($sisa_takaran, $pembelian->qty_sisa);
                                    $harga_total = $jumlah_pemakaian * $pembelian->harga;
                                    // Buat LinenCuciDetail
                                    $this->response = LinenCuciDetail::create([
                                        'kode_detail'     => now()->format('Ymd-His'),
                                        'kode_cuci'       => $this->response->id,
                                        'formula_id'      => $request->formula_id1,
                                        'kode_sub'        => $item->id,
                                        'ket'             => $item->bahan_nama,
                                        'jumlah'          => $jumlah_pemakaian,
                                        'satuan'          => $item->satuan,
                                        'harga'           => $pembelian->harga,
                                        'kode_sub_beli'   => $pembelian->id,
                                        'created_by'      => Auth::user()->name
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
                            }
                            
                            // foreach ($cekformula as $item) {
                            //     $sisa_takaran = $item->takaran*$request->jumlah;
                            //     $cekStock = LinenStockBahan::where('bahan_sub_id', '=', $item->bahan_id)->first();
                              
                            //     // Lakukan pengulangan untuk mencari LinenPembelianBahan yang sesuai
                            //     foreach (LinenPembelianBahan::where('bahan_sub_id', '=', $item->bahan_id)
                            //                                   ->where('qty_sisa', '>', 0)
                            //                                   ->orderBy('tgl_beli', 'asc')
                            //                                   ->get() as $pembelian) {
                                    
                            //         // Jika takaran yang dibutuhkan kurang dari atau sama dengan qty_sisa
                            //         if ($sisa_takaran <= $pembelian->qty_sisa) {
                            //             // Buat LinenCuciDetail
                            //             $this->response = LinenCuciDetail::create([
                            //                 'kode_detail'     => now()->format('Ymd-His'),
                            //                 'kode_cuci'       => $this->response->id,
                            //                 'formula_id'      => $request->formula_id1,
                            //                 'kode_sub'        => $item->id,
                            //                 'ket'             => $item->bahan_nama,
                            //                 'jumlah'          => $item->takaran,
                            //                 'satuan'          => $item->satuan,
                            //                 'harga'           => $pembelian->harga,
                            //                 'kode_sub_beli'   => $pembelian->id,
                            //                 'created_by'      => Auth::user()->name
                            //             ]);
                            
                            //             // Kurangi takaran dari qty_sisa
                            //             $pembelian->update(['qty_sisa' => $pembelian->qty_sisa - $sisa_takaran]);

                            //             LinenStockBahan::where('bahan_sub_id', '=',  $item->bahan_id)->update([
                            //                 'stock'       => $cekStock->stock-$sisa_takaran,
                            //                 'updated_by'               => Auth::user()->username,
                            //             ]);
                            //             break;
                            //         } else {
                            //             // Jika takaran yang dibutuhkan lebih besar dari qty_sisa,
                            //             // gunakan qty_sisa tersebut dan kurangi dari takaran yang masih dibutuhkan
                            //             $sisa_takaran -= $pembelian->qty_sisa;
                            
                            //             // Buat LinenCuciDetail
                            //             $this->response = LinenCuciDetail::create([
                            //                 'kode_detail'     => now()->format('Ymd-His'),
                            //                 'kode_cuci'       => $this->response->id,
                            //                 'formula_id'      => $request->formula_id1,
                            //                 'kode_sub'        => $item->id,
                            //                 'ket'             => $item->bahan_nama,
                            //                 'jumlah'          => $pembelian->qty_sisa,
                            //                 'satuan'          => $item->satuan,
                            //                 'harga'           => $pembelian->harga,
                            //                 'kode_sub_beli'   => $pembelian->id,
                            //                 'created_by'      => Auth::user()->name
                            //             ]);
                            
                            //             LinenStockBahan::where('bahan_sub_id', '=',  $item->bahan_id)->update([
                            //                 'stock'       => $cekStock->stock-$sisa_takaran,
                            //                 'updated_by'               => Auth::user()->username,
                            //             ]);
                            //             $pembelian->update(['qty_sisa' => 0]);
                            //         }
                            //     }
                            // }
                            
                        } else {
                            // Tindakan jika tidak ada data LinenFormulaSub dengan linenFormula_kode yang sesuai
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
            $data    = LinenCuci::with(['mesin','formula'])
                                    ->get();
       
        return DataTables::of($data)
        ->addColumn('btn', function ($data) {
            
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-success btn-sm"' .
                ' onclick="validasiData(\'' . $data->id . '\');">' .
                'Approval' .
                '</button>.
                <button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->kode_cuci . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="linen-cuci/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>'.
                    '</div>' .
                    '</center>';
            return $btn;
        })
        ->rawColumns(['btn'])
            ->make(true);
        
    }

    public function tableMainKering(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }
            $data    = LinenKering::with(['mesin'])
                                    ->get();
       
        return DataTables::of($data)
        ->addColumn('btn', function ($data) {
            
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-success btn-sm"' .
                ' onclick="validasiDataKering(\'' . $data->id . '\');">' .
                'Approval' .
                '</button>.
                <button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->kode_kering . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="linen-cuci/formEditKering"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>'.
                    '</div>' .
                    '</center>';
            return $btn;
        })
        ->rawColumns(['btn'])
            ->make(true);
        
    }

    public function tableStock(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        if ($user->unit == 1 || $user->unit == 36) {
            $data = LinenStockUnit::with(['jenisSub', 'jenis', 'unit'])->get();
        } else {
            $data = LinenStockUnit::where('unit_id', $user->unit)
                                ->with(['jenisSub', 'jenis', 'unit'])
                                ->get();
        }

       
        return DataTables::of($data)

        ->make(true);
    }


    public function tableStockLinen(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
      
            $data = LinenStock::with(['jenisSub', 'jenis'])->get();
        

       
        return DataTables::of($data)

        ->make(true);
    }

    public function validasiData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id' => 'required|string',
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
            
            $this->response = LinenCuci::where('id', '=', $request->id)->update([
                 'approval'         =>  1
                ,'approval_by'      => auth::user()->name
                ,'aproval_at'       =>  date('Y-m-d')
                ,'updated_by'       =>auth::user()->name
            ]);

            $this->message = "Data berhasil Diaktifkan";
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
    

  
}
