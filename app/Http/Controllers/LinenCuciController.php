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


    public function formDetail(Request $request)

    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LinenCuci::where('id', $request->id)->first();

        return view('linen.cuci.formDetail', [
            'data'          => $data, 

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

                                    $this->response = LinenCuciDetail::create([
                                        'kode_detail'     => now()->format('Ymd-His'),
                                        'kode_cuci'       => $this->response->id,
                                        'formula_id'      => $request->formula_id1,
                                        'kode_sub'        => $item->id,
                                        'ket'             => $item->bahan_nama,
                                        'jumlah'          => $jumlah_pemakaian,
                                        'satuan'          => $item->satuan,
                                        'harga'           => $pembelian->harga,
                                        'harga_total'     => $harga_total,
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


    public function insertKering(Request $request) 
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'mesin_id1'        => 'required',
                'tgl_cuci'         => 'required',
                'jumlah'           => 'required',
                'jam_mulai'        => 'required',
                'jam_selesai'      => 'required',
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
            $jamMulai = $request->input('jam_mulai');
            $jamSelesai = $request->input('jam_selesai');

            // Pisahkan jam dan menit
            list($jamMulaiHours, $jamMulaiMinutes) = explode(':', $jamMulai);
            list($jamSelesaiHours, $jamSelesaiMinutes) = explode(':', $jamSelesai);
            $jumlahWaktuMulai = ($jamMulaiHours * 60) + $jamMulaiMinutes;
            $jumlahWaktuSelesai = ($jamSelesaiHours * 60) + $jamSelesaiMinutes;
            $selisihWaktu = $jumlahWaktuSelesai - $jumlahWaktuMulai;
            $tgl_beli1 = $request->tgl_cuci;
            $parts = explode('-', $tgl_beli1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                $this->response = LinenKering::create([
                        'kode_kering'       => now()->format('Ymd-His')
                        ,'jumlah'           => $selisihWaktu 
                        ,'satuan'           =>'Menit'
                        ,'jam_mulai'        =>$request->jam_mulai
                        ,'jam_selesai'      =>$request->jam_selesai
                        ,'mesin_id'         => $request->mesin_id1
                        ,'tgl_kering'       =>  $tgl
                        ,'pic'              =>  Auth::user()->name
                        ,'created_by'       =>  Auth::user()->name
                        ,'updated_by'       => Auth::user()->name
                        
                    ]);        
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
        $data = LinenCuci::with(['mesin', 'formula'])
                ->whereYear('tgl_cuci', Carbon::now()->year)
                ->whereMonth('tgl_cuci', Carbon::now()->month)
                ->get();

       
        return DataTables::of($data)
        ->addColumn('btn', function ($data) {
            
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Detail : ' . $data->kode_cuci . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="linen-cuci/formDetail"' .
                    ' data-bs-target="#form-modal">' .
                    'Detail Bahan' .
                    '</button>'.
                // '<button class="btn btn-info btn-sm"' .
                //     ' data-bs-toggle="modal"' .
                //     ' data-title="Edit Data : ' . $data->kode_cuci . '"' .
                //     ' data-post-id="' . $data->id . '"' .
                //     ' data-action-url="linen-cuci/formEdit"' .
                //     ' data-bs-target="#form-modal">' .
                //     'Edit' .
                //     '</button>'.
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

          
            $data = LinenKering::with(['mesin'])
                    ->whereYear('tgl_kering', Carbon::now()->year)
                    ->whereMonth('tgl_kering', Carbon::now()->month)
                    ->get();
       
        return DataTables::of($data)

            ->make(true);
        
    }


    public function tableDetail(Request $request) 

    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = LinenCuciDetail::where('kode_cuci', $request->id)
                ->with(['cuci','formula','formulaSub','beli'])
                ->select([
            '*',      
        ]);


       
        return DataTables::of($data)

        ->make(true);
    }

 
  
}
