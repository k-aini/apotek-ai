<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\LinenStock;
use App\Models\LinenStockView;
use App\Models\LinenPembelian;
use App\Models\BarangSatuan;

use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class LinenBeliController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $satuan;

    public function __construct()
    {
        $this->middleware('auth');
        $this->satuan = [
            'Pcs',
            'Pasang',
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)->first();
        if($group->id == 13 || $group->id == 1 ||$group->id == 8){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        

        return view('linen.pembelian-linen.index', [
            'validasi'              => $validasi,
            'pembayaran'            => $this->satuan,
            'satuan'                => BarangSatuan::all(),
            'url'                  => url('/linen-pembelian/insertData'),

        ]);
    }


    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = LinenStock::where('id_masuk', $request->id)->first();
        $data2 = LinenStock::where('brgId', $request->id2)->first();
        return view('linen.pembelian-linen.form', [
            'url' => url('/linen-pembelian/updateData'),
            'data' => $data,
            'data2' => $data2,
            'editdata' => 1,
        ]);
    }


    public function formValidasi(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $data = LinenPembelian::where('validasi', '=', 0)->get();
            return view('linen.pembelian-linen.validasi', [
                'url' => url('/linen-pembelian/validasiData'),
        ]);
    }

    public function listGiziStok(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('linen.pembelian-linen.formListLinenStok', [
            'url' => url('/linen-pembelian/validasiData'),
        ]);
        // return view('linen.pembelian-linen.formListGiziStok');
    }


    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'gizibahan_sub_id'          => 'required',
                'pembayaran'                => 'required',
                'qty'                       => 'required',
                'satuan_id'                 => 'required',
                'harga'                     => 'required',
                'supplier_id'               => 'required',
                'tgl_beli'                  => 'required',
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
           
            //dd($request->tgl_beli);
            if ($request->id) 
            {
               // dd($request->tgl_beli);
                $tgl_beli1 = $request->tgl_beli;
                    $parts = explode('-', $tgl_beli1);
                    if (count($parts) === 3) {
                        $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                        $tgl = date_create_from_format('Y-d-m', $formattedTgl); // Corrected format here
                        if ($tgl !== false) {
                            $formattedTglForDatabase = $tgl->format('Y-m-d');
                            // Your code when the date is successfully created
                        } else {
                            // Handle the case when the date creation fails
                            $tgl = $request->tgl_beli; // or provide a default value
                        }
                    } else {
                        $tgl = $request->tgl_beli;
                    }
                
                // Now $tgl should be in the format 'Y-m-d' and can be used in your database queries.
                
                $total=($request->harga)*($request->qty);
                    $this->response = LinenPembelian::where('id', '=', $request->id)->update([
                        'qty'                   => $request->qty,
                        'qty_sisa'              => $request->qty,
                        'nama'                  => $request->nama,               
                        'gizibahan_id'          => $request->gizibahan_id,
                        'gizibahan_sub_id'      => $request->gizibahan_sub_id,
                        'supplier_id'           => $request->supplier_id,
                        'pembayaran'            => $request->pembayaran,
                        'satuan'                => $request->satuan_id,
                        'harga'                 => $request->harga,
                        'total_harga'           => $request->total_harga,
                        'keterangan'            => $request->keterangan,
                        'tgl_beli'              => $tgl,
                        'updated_by'            => Auth::user()->username,
                    ]);

                $cek  =LinenStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->first();
                    $stockBlm = (($cek->stock_blmValidasi + $request->qty)-$request->qtylama);
                    $this->response = LinenStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->update([
                        'stock_blmValidasi'        => $stockBlm,
                        'updated_by'               => Auth::user()->username, 
                    ]);
            } 
                    else {
            
                $tgl_beli1 = $request->tgl_beli;
                $parts = explode('-', $tgl_beli1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                $total=($request->harga)*($request->qty);


                $this->response = LinenPembelian::create([
                    'no_trans'                  => CodeGenerator::generateKodeBahanGizi(),
                    'gizibahan_sub_id'          => $request->gizibahan_sub_id,               
                    'gizibahan_id'              => $request->gizibahan_id,
                    'nama'                      => $request->nama,
                    'qty'                       => $request->qty,
                    'qty_sisa'                  => $request->qty,
                    'satuan'                    => $request->satuan_id,
                    'harga'                     => $request->harga,
                    'total_harga'               => $request->total_harga,
                    'tgl_beli'                  => $tgl,
                    'pembayaran'                => $request->pembayaran,
                    'keterangan'                => $request->keterangan,
                    'validasi'                  => 0,
                    'supplier_id'               =>$request->supplier_id,
                    'created_by'                => Auth::user()->username,
                ]);   
                    $cek  =LinenStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->first();
                    if(!$cek){
                        $this->response = LinenStock::create([
                            'gizibahan_sub_id'          => $request->gizibahan_sub_id,
                            'gizibahan_id'              => $request->gizibahan_id,
                            'nama'                      => $request->nama,
                            //'stock_masuk'               => $request->qty,
                            'stock_blmValidasi'         => $request->qty,
                            'created_by'                => Auth::user()->username,
                            'satuan_id'                 => $request->satuan_id,
                        ]);
                    }
                    else
                    {  
                            $stockBlm = ($cek->stock_blmValidasi + $request->qty);
                        
                        $this->response = LinenStock::where('gizibahan_sub_id', '=', $request->gizibahan_sub_id)->update([
                            'stock_blmValidasi'       => $stockBlm,
                            'updated_by'               => Auth::user()->username,
                        ]);
                    }
                $this->message = "Data berhasil disimpan";
            }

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
           
       

            $cek = LinenStock::where('gizibahan_sub_id', '=', $request->id2)
                            ->first();
                            //dd($request->qty);

           if($cek->stock_masuk=0){
            $this->response = LinenPembelian::where('id', '=', $request->id)->delete();
            $this->response = LinenStock::where('gizibahan_sub_id', '=', $request->id2)->delete();
           }
           else{
           
            $stockBlm = ($cek->stock_blmValidasi - $request->qty);
           // dd($stockBlm);
                    $this->response = LinenStock::where('gizibahan_sub_id', '=', $request->id2)->update([
                        'stock_blmValidasi'        => $stockBlm,
                        'updated_by'               => Auth::user()->username,
                    ]);

           }
          
            $this->response = LinenPembelian::where('id', '=', $request->id)->delete();
            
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


            //update validasi Gizi bahan masuk
            $this->response = LinenPembelian::where('id', '=', $request->id)->update([
                'validasi' => 1,
                'updated_by'  => Auth::user()->username,
            ]);
   
                 //cek stock di tabel stock bahan
                    $datastockBlm = LinenStock::select('stock_masuk','stock_blmValidasi','stock')
                    ->whereRaw(" gizibahan_sub_id  ='".$request->id2."'")
                    ->first();
                //cek stock di bahan masuk
                    $datastockmasuk = LinenPembelian::select('qty')
                    ->whereRaw(" id  ='".$request->id."'")
                    ->first(); 
            
                    $stockBlmVal = $datastockBlm->stock_blmValidasi - $datastockmasuk->qty;
                    $stockmasuk  = $datastockBlm->stock_masuk+$datastockmasuk->qty;
                    $stockbahan  = $datastockBlm->stock+$datastockmasuk->qty;
        //dd($stockBlmVal,$stockmasuk);
            $this->response = LinenStock::where('gizibahan_sub_id', '=', $request->id2)->update([
                'stock_masuk'               => $stockmasuk,
                'stock'                     => $stockbahan,
                'stock_blmValidasi'         => $stockBlmVal ,
                'updated_by'    => Auth::user()->username,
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

        $data = LinenPembelian::selectRaw('*') 
                        ->with(['stok','jenis'])
                        ->where ('validasi',0)
                        ;
              
        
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
                '<button class="btn btn-info btn-sm btn-edit">' .
                '<i class="icofont icofont-ui-edit"></i>Edit' .
                '</button>' .
                '<a onclick="deleteData(\'' . $data->idb . '\', \'' . $data->gizibahan_sub_id . '\', \'' . $data->qty . '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                '</div>';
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

       
        $data = LinenPembelian::where('validasi', '=', 0)
                ->with(['jenis', 'stok', 'satuan'])
                ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->id . '\',\''.$data->gizibahan_sub_id.'\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i> Validasi</center></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    // public function tableListBahanGizi(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }

    //     $data = LinenStockView::select('*');



    //     return DataTables::of($data)
    //         ->make(true);
    // }


}
