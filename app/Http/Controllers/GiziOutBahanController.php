<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\GiziStock;
use App\Models\GiziBahanOut;
use App\Models\BarangSatuan;
use App\Models\GiziBahanInput;
use Carbon\Carbon;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class GiziOutBahanController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $pembayaran;

    public function __construct()
    {
        $this->middleware('auth');
        $this->pembayaran = [
            'Jatuh Tempo',
            'Cash',
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)->first();
        if($group->id == 13 || $group->id == 1 ){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        

        return view('gizi.out-gizi-bahan.index', [
            'validasi'              => $validasi,
            'pembayaran'            => $this->pembayaran,
            'satuan'                => BarangSatuan::all(),
            'url'                  => url('/gizi-out/insertData'),

        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizi.out-gizi-bahan.form', [
            'satuan'                => BarangSatuan::all(),
            'url'                  => url('/gizi-out/insertData'),

        ]);
    }


    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziBahanOut::where('id', $request->id)->first();
        return view('gizi.out-gizi-bahan.form', [
            'url' => url('/gizi-out/updateData'),
            'data' => $data,
        ]);
    }


    public function formValidasi(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $data = GiziBahanOut::where('validasi', '=', 0)->get();
            return view('gizi.out-gizi-bahan.validasi', [
                'url' => url('/gizi-out/validasiData'),
        ]);
    }

    public function listGiziStok(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizi.out-gizi-bahan.formListGiziStok', [
            'url' => url('/gizi-out/validasiData'),
        ]);
        // return view('gizi.out-gizi-bahan.formListGiziStok');
    }


    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            
            $validator = Validator::make($request->all(), [
                'NmBahan'     => 'required',
                'qty'         => [
                    'required',
                    function ($attribute, $value, $fail) use ($request) {
                        $stock = GiziStock::where('id', $request->id_in)->value('stock');
                        if ($value > $stock) {
                            $fail('Barang keluar tidak boleh melebihi stock.');
                        }
                    },
                ],
                'satuan'      => 'required',
                'unit_tujuan' => $request->tujuan == 'UNIT' ? 'required' : '',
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
           
                if(!$request->unit_tujuan){
                    $diterima=NULL;
                }
                else{
                    $diterima=0;
                }
                $tgl_keluar1 = $request->tgl_keluar;
                $parts = explode('-', $tgl_keluar1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);


                $sisa_takaran = $request->qty;
                                $cekStock = GiziStock::where('id', '=', $request->id_in)->first();
                                    GiziStock::where('id', '=', $request->id_in)
                                    ->update([
                                            'stock'                     => $cekStock->stock-$request->qty,
                                            'stock_keluar'              => $cekStock->stock_keluar+$request->qty,
                                            'updated_by'                => $request->username
                                            ]);
                                
                                foreach (GiziBahanInput::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)
                                                              ->where('qty_sisa', '>', 0)
                                                              ->orderBy('tgl_beli', 'asc')
                                                              ->get() as $pembelian) {

                                
                                  
                                    $jumlah_pemakaian = min($sisa_takaran, $pembelian->qty_sisa);
                                    $harga_total = $jumlah_pemakaian * $pembelian->harga;

                                    $this->response = GiziBahanOut::create([
                                        'no_trans'                  => CodeGenerator::generateKodeGiziOut(),                   
                                        'no_trans_in'               => $pembelian->id, 
                                        'gizibahan_sub_id'          => $request->gizibahan_sub_id,               
                                        'gizibahan_id'              => $request->gizibahan_id,
                                        'nama'                      => $request->nama,
                                        'qty'                       => $jumlah_pemakaian,
                                        'satuan'                    => $request->satuan,
                                        'total_harga'               => $harga_total,
                                        'tgl_keluar'                => $tgl,
                                        'tujuan'                    => $request->tujuan,
                                        'unit_id'                   => $request->unit_tujuan, 
                                        'diterima'                  => $diterima,
                                        'keterangan'                => $request->keterangan,
                                        'validasi'                  => 0,
                                        'created_by'                => Auth::user()->name,
                                        
                                    
                                    ]);
                                    $pembelian->update(['qty_sisa' => $pembelian->qty_sisa - $jumlah_pemakaian]);
                                    $cekStock->update(['stock' => $cekStock->stock - $jumlah_pemakaian]);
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
            $this->code = 201;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
            'code' => $this->code,
            ),
            'response' => $this->response,
        ], 200);
    }

    



    public function deleteData(Request $request)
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
           
       
            
            $cek = GiziStock::where('gizibahan_sub_id', '=', $request->id2) 
                            ->first();
            $cekIn = GiziBahanInput::where('id', '=', $request->input_id) 
                            ->first();
                            
            $stokIn=($cekIn->qty_sisa + $request->qty);
            $stock = ($cek->stock + $request->qty);
          
            $stockkeluar= ($cek->stock_keluar - $request->qty);

                    $this->response = GiziStock::where('gizibahan_sub_id', '=', $request->id2)->update([
                        'stock'              => $stock,
                        'stock_keluar'       =>$stockkeluar,
                        'updated_by'         => Auth::user()->username,
                    ]);

                    $this->response = GiziBahanInput::where('id', '=', $request->input_id)->update([
                        'qty_sisa'           => $stokIn,
                        'updated_by'         => Auth::user()->username,
                    ]);

           
          
            $this->response = GiziBahanOut::where('id', '=', $request->id)->delete();
            
            $this->message = "Data berhasil dihapus";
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
                'validasi' => 1,
                'tgl_validasi'=>date('Y-m-d'),
                'validasi_by'   =>Auth::user()->username,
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

        $data = GiziBahanOut::selectRaw('*,GiziBahanOut.nama as NamaBahan,GiziBahanOut.id as idb,GiziBahanOut.total_harga as harga') 
                            ->where ('validasi',0)                
                            ->with(['stok','jenis']);
              
        return DataTables::of($data) 

        ->addColumn('status', function ($data) {
            if($data->validasi == 0){
                $status = '<center>' .
                            '<td>Belum di validasi K.Unit</td>'. 
                         '</center>';
            }
            else if($data->validasi == 1){
                $status = '<center>' .
                            '<td>Sudah Validasi</td>'.
                        '</center>';
            }
            return $status;
            
        })


            ->addColumn('btn', function ($data) {

                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        
                        '<button class="btn btn-danger btn-sm"' .
                        ' onclick="deleteData(\'' . $data->idb . '\',\''.$data->gizibahan_sub_id.'\',\''.$data->qty.'\',\''.$data->no_trans_in.'\');">' .
                        'Hapus' .
                        '</button>' .
                        '</div>' .
                        '</center>';


                    
                return $btn;
            })
            ->rawColumns(['image','status','btn'])

            ->make(true);
    }

   

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = GiziBahanOut::where('validasi', '=', 0)
                ->with(['jenis', 'stok'])
                ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->id . '\',\''.$data->gizibahan_sub_id.'\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i></center></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    public function tableListBahanGizi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $currentMonth = Carbon::now()->month;
        $data = GiziBahanOut::where('validasi', '=', 1)
                ->whereMonth('tgl_keluar', '=', $currentMonth)
                ->with(['jenis', 'stok'])
                ->get();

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
        ->make(true);
    
    }


}
