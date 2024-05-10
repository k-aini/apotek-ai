<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\LinenStock;
use App\Models\PpiTrnNilai; 
use App\Models\PpiTrnNilaiDetail;
use App\Models\LinenStockBahan;
use App\Models\linenStockUnit;
use App\Models\LinenPembelian;
use App\Models\LinenPembelianBahan;
use App\Models\BarangUnit;

use Carbon\Carbon;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class PpiController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $satuan;
    protected $satuan2;

    public function __construct()
    {
        $this->middleware('auth');
        $this->satuan = [
            'Pcs',
            'Pasang',
        ];
        $this->satuan2 = [
            'ml',
            'L',
            'Kg',
            'gr'
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)->first();
        if($group->id == 20 || $group->id == 1 ||$group->id == 8||$group->id == 3||$group->id == 6){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        $unit = $user->unit == 1 ? BarangUnit::all() : $user->unit;

        return view('mutu-ppi.ppi.index', [
            'validasi'              => $validasi,
            'pembayaran'            => $this->satuan,
            'satuan2'               => $this->satuan2,
            'unit'                  => $unit,
            'url'                   => url('/ppi/insertData'),
            'url2'                  => url('/ppi/insertDataBahan'),

        ]);
    }




    public function formValidasi(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $data = LinenPembelian::where('validasi', '=', 0)->get();
            return view('mutu-ppi.ppi.validasi', [
                'url' => url('/ppi/validasiData'),
        ]);
    }

    public function formValidasiBahan(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $data = LinenPembelian::where('validasi', '=', 0)->get();
            return view('mutu-ppi.ppi.validasiBahan', [
                'url' => url('/ppi/validasiDataBahan'),
        ]);
    }

    public function listLinenStok(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('mutu-ppi.ppi.formListLinenStok', [
        ]);
    }

    public function listLinenStokBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('mutu-ppi.ppi.formListLinenStokBahan', [
        ]);
    }


    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama'                      => 'required',
                'unit_id'                   => 'required',
                'tgl'                       => 'required',
                'waktu'                     => 'required',
                'petugas'                   => 'required',
                'jabatan'                   => 'required'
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
                //dd($request->tgl_beli);
                $tgl1 = $request->tgl;
                    $parts = explode('-', $tgl1);
                    if (count($parts) === 3) {
                        $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                        $tgl = date_create_from_format('Y-d-m', $formattedTgl); 
                        if ($tgl !== false) {
                            $formattedTglForDatabase = $tgl->format('Y-m-d');
                            
                        } else {
                            
                            $tgl = $request->tgl; 
                        }
                    } else {
                        $tgl = $request->tgl;
                    }
                    //dd($request->id);
                    $this->response = PpiTrnNilai::where('id', '=', $request->id)->update([
                        'kode'                  =>now()->format('Ymd-His')
                        ,'tindakan_id'          =>$request->tindakan_id
                        ,'unit_id'              =>$request->unit_id
                        ,'tindakan_nama'        =>$request->nama
                        ,'jenis_id'             =>$request->jenis_id
                        ,'penanggung_jawab'     =>$request->petugas
                        ,'jenis_pegawai_id'     =>$request->jabatan_id
                        ,'tanggal'              =>$request->tgl
                        ,'waktu'                =>$request->waktu
                        ,'update_by'           =>Auth::user()->username
                    ]);

            } 
                    else {
            
                


                $this->response = PpiTrnNilai::create([
                    'kode'                  =>now()->format('Ymd-His')
                        ,'tindakan_id'          =>$request->tindakan_id
                        ,'unit_id'              =>$request->unit_id
                        ,'tindakan_nama'        =>$request->nama
                        ,'jenis_id'             =>$request->jenis_id
                        ,'penanggung_jawab'     =>$request->petugas
                        ,'jenis_pegawai_id'     =>$request->jabatan_id
                        ,'tanggal'              =>$request->tgl
                        ,'waktu'                =>$request->waktu
                        ,'created_by'           =>Auth::user()->username
                ]);   

        // Decode the JSON string into an array
                    $items = json_decode($request->items, true);

                    if (!is_null($items) && is_array($items)) {
                        foreach ($items as $item) {
                           
                            if (isset($item['jenis_id']) && isset($item['jenis_sub_id']) && isset($item['total_jumlah'])) {
                                // Determine the value for 'nilai' field
                                //$nilai = ($item['nilai'] == 100) ? 100 : 0;
                                //dd($nilai);
                                // Create PpiTrnNilaiDetail record
                                PpiTrnNilaiDetail::create([
                                    'kode_id'      => $this->response->id,
                                    'tanggal'      => $request->tgl, // Make sure 'tanggal' key exists in $item
                                    'unit_id'      => $request->unit_id,
                                    'jenis_id'     => $item['jenis_id'],
                                    'jenis_sub_id' => $item['jenis_sub_id'],
                                    'tindakan_id'  => $request->tindakan_id,
                                    'nilai'        => $item['total_jumlah'],
                                    'jum_nilai'    => $item['total_jumlah'],
                                    'created_by'   => Auth::user()->username
                                ]);
                            } else {
                                // Handle case where necessary keys are missing in $item
                                $this->message = "Error: Necessary keys are missing in the item data.";
                                $this->code = 400;
                                break; // Exit the loop since data is invalid
                            }
                        }
                    } else {
                        // Handle case where $items is null or not an array
                        $this->message = "Error: Items data is missing or invalid.";
                        $this->code = 400;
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

    public function insertDataBahan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'bahan_sub_id'                  => 'required',
                'qty_bahan'                     => 'required',
                'satuan_bahan'                  => 'required',
                'harga_bahan'                   => 'required',
                'supplier_id_bahan'             => 'required',
                'tgl_beli_bahan'                => 'required',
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
            if( $request->satuan_bahan=='ml'||$request->satuan_bahan=='gr'){
                $kali=1;
            }
            else{
                $kali=1000;
            }
            if ($request->satuan_bahan=='L'){
                $satuan='ml';

            }
            else if($request->satuan_bahan=='Kg'){
                $satuan='gr';
            }
            else{
                $satuan=$request->satuan_bahan;
            }
        
            DB::beginTransaction();
           
          
            if ($request->id2) 
                {
                    $tgl_beli1 = $request->tgl_beli_bahan;
                        $parts = explode('-', $tgl_beli1);
                        if (count($parts) === 3) {
                            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                            $tgl = date_create_from_format('Y-d-m', $formattedTgl); 
                            if ($tgl !== false) {
                                $formattedTglForDatabase = $tgl->format('Y-m-d');
                                
                            } else {
                                
                                $tgl = $request->tgl_beli_bahan; 
                            }
                        } else {
                            $tgl = $request->tgl_beli_bahan;
                        }
                        //dd($request->id2);
                        $cek  =LinenStockBahan::where('bahan_sub_id', '=', $request->bahan_sub_id)->first();
                        $this->response = LinenPembelianBahan::where('no_trans', '=', $request->id2)->update([
                            'no_trans'              =>now()->format('Ymd-His'),
                            'qty'                   => $request->qty_bahan*$kali,
                            'qty_sisa'                   => $request->qty_bahan*$kali,
                            'nama'                  => $request->nama_bahan,               
                            'bahan_id'              => $request->bahan_id,
                            'bahan_sub_id'          => $request->bahan_sub_id,
                            'supplier_id'           => $request->supplier_id_bahan,
                            'satuan'                => $satuan, 
                            'harga'                 => $request->harga_bahan/$kali,
                            'total_harga'           => $request->total_harga_bahan,
                            'keterangan'            => $request->keterangan_bahan,
                            'tgl_beli'              => $tgl,
                            'updated_by'            => Auth::user()->username,
                        ]);

                    
                        $stockBlm = (($cek->stock_blmValidasi + ($request->qty_bahan*$kali)) - $request->qtylama_bahan);
                        $this->response = LinenStockBahan::where('bahan_sub_id', '=', $request->bahan_sub_id)->update([
                            'stock_blmValidasi'        => $stockBlm,
                            'updated_by'               => Auth::user()->username, 
                        ]);
                } 
            else 
                {
            
                $tgl_beli1 = $request->tgl_beli_bahan;
                $parts = explode('-', $tgl_beli1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
            
                //dd($satuan,$request->harga_bahan/$kali,$request->total_harga_bahan,$tgl,$request->keterangan_bahan);

                $this->response = LinenPembelianBahan::create([
                    'no_trans'                  => now()->format('Ymd-His'),
                    'bahan_sub_id'              => $request->bahan_sub_id,               
                    'bahan_id'                  => $request->bahan_id,
                    'nama'                      => $request->nama_bahan,
                    'qty'                       => $request->qty_bahan*$kali,
                    'qty_sisa'                  => $request->qty_bahan*$kali,
                    'satuan'                    => $satuan,
                    'harga'                     => $request->harga_bahan/$kali,
                    'total_harga'               => $request->total_harga_bahan,
                    'tgl_beli'                  => $tgl,
                    'keterangan'                => $request->keterangan_bahan,
                    'validasi'                  => 0,
                    'supplier_id'               => $request->supplier_id_bahan,
                    'created_by'                => Auth::user()->username,
                ]);   
                    $cek  =LinenStockBahan::where('bahan_sub_id', '=', $request->bahan_sub_id)->first();
                    if(!$cek){
                        $this->response = LinenStockBahan::create([
                            'bahan_sub_id'              => $request->bahan_sub_id,
                            'bahan_id'                  => $request->bahan_id,
                            'nama'                      => $request->nama_bahan,
                            'stock_blmValidasi'         => $request->qty_bahan*$kali,
                            'created_by'                => Auth::user()->username,
                            'satuan'                    => $satuan,
                        ]);
                    }
                    else
                    {  
                            $stockBlm = ($cek->stock_blmValidasi + ($request->qty_bahan*$kali));
                        
                        $this->response = LinenStockBahan::where('bahan_sub_id', '=', $request->bahan_sub_id)->update([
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
           
       

            $cek = LinenStock::where('jenis_sub_id', '=', $request->id2)
                            ->first();

           if($cek->stock_masuk=0){
            $this->response = LinenPembelian::where('id', '=', $request->id)->delete();
            $this->response = LinenStock::where('jenis_sub_id', '=', $request->id2)->delete();
           }
           else{
           
            $stockBlm = ($cek->stock_blmValidasi - $request->qty);
           
                    $this->response = LinenStock::where('jenis_sub_id', '=', $request->id2)->update([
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

    public function deleteDataBahan(Request $request)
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
           
       

            $cek = LinenStockBahan::where('bahan_sub_id', $request->id2)->get();

            if ($cek->isEmpty()) {
                // No record found
            } elseif ($cek->count() > 1 && $cek->first()->stock_masuk == 0) {
                // More than one record found and stock_masuk is 0
                $this->response = LinenPembelianBahan::where('id', $request->id)->delete();
                $this->response = LinenStockBahan::where('bahan_sub_id', $request->id2)->delete();
            } else {
                // Only one record found or stock_masuk is not 0
                $stockBlm = $cek->first()->stock_blmValidasi - $request->qty;

                $this->response = LinenStockBahan::where('bahan_sub_id', $request->id2)
                    ->update([
                        'stock_blmValidasi' => $stockBlm,
                        'updated_by' => Auth::user()->username,
                    ]);
                $this->response = LinenPembelianBahan::where('no_trans', $request->id)->delete();
            }

          
            
            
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


            //update validasi Linen  masuk
            $this->response = LinenPembelian::where('id', '=', $request->id)->update([
                'validasi' => 1,
                'updated_by'  => Auth::user()->username,
            ]);
   
                 //cek stock di tabel stock bahan
                    $datastockBlm = LinenStock::select('stock_masuk','stock_blmValidasi','stock')
                    ->whereRaw(" jenis_sub_id  ='".$request->id2."'")
                    ->first();
                //cek stock di bahan masuk
                    $datastockmasuk = LinenPembelian::select('qty')
                    ->whereRaw(" id  ='".$request->id."'")
                    ->first(); 
            
                    $stockBlmVal = $datastockBlm->stock_blmValidasi - $datastockmasuk->qty;
                    $stockmasuk  = $datastockBlm->stock_masuk+$datastockmasuk->qty;
                    $stockbahan  = $datastockBlm->stock+$datastockmasuk->qty;
        //dd($stockBlmVal,$stockmasuk);
            $this->response = LinenStock::where('jenis_sub_id', '=', $request->id2)->update([
                'stock_masuk'               => $stockmasuk,
                'stock'                     => $stockbahan,
                'stock_blmValidasi'         => $stockBlmVal ,
                'updated_by'    => Auth::user()->username,
            ]);

            $cekstockunit  =linenStockUnit::where('jenis_sub_id', '=', $request->id2)
                                            ->where('unit_id', '=', 36)->first();
                    if(!$cekstockunit){
                        $this->response = linenStockUnit::create([
                            'no_trans'                  =>  now()->format('Ymd-His'),
                            'jenis_sub_id'              =>  $request->id2,
                            'jenis_id'                  =>  $request->jenis_id,
                            'ukuran'                    =>  $request->ukuran,
                            'qty'                       =>  $request->qty,
                            'unit_id'                   => 36,
                            'created_by'                =>  Auth::user()->username,
                        ]);
                    }
                    else
                    {  
                            $stock = ($cekstockunit->qty + $request->qty);
                        
                        $this->response = linenStockUnit::where('jenis_sub_id', '=', $request->id2)
                                                        ->where('unit_id', '=', 36)->update([
                            'qty'                       => $stock,
                            'updated_by'                => Auth::user()->username,
                        ]);
                    }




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

    public function validasiDataBahan(Request $request)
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

            $this->response = LinenPembelianBahan::where('id', '=', $request->id)->update([
                'validasi' => 1,
                'updated_by'  => Auth::user()->username,
            ]);
   
                    $datastockBlm = LinenStockBahan::select('stock_masuk','stock_blmValidasi','stock')
                    ->whereRaw(" bahan_sub_id  ='".$request->id2."'")
                    ->first();
                    $datastockmasuk = LinenPembelianBahan::select('qty')
                    ->whereRaw(" id  ='".$request->id."'")
                    ->first(); 
            
                    $stockBlmVal = $datastockBlm->stock_blmValidasi - $datastockmasuk->qty;
                    $stockmasuk  = $datastockBlm->stock_masuk+$datastockmasuk->qty;
                    $stockbahan  = $datastockBlm->stock+$datastockmasuk->qty;

                    
            $this->response = LinenStockBahan::where('bahan_sub_id', '=', $request->id2)->update([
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
                        ->with(['stock','jenis'])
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
                '<a onclick="deleteData(\'' .$data->id. '\', \'' . $data->jenis_sub_id. '\', \'' .$data->qty. '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
                '</div>';
                    '</center>';


                    
                return $btn;
            })
            ->rawColumns(['image','status','btn'])

            ->make(true);
    }

    public function tableMain_bahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = LinenPembelianBahan::selectRaw('*') 
                        ->with(['stock','bahan'])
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
                '<a onclick="deleteDataBahan(\'' .$data->no_trans. '\', \'' . $data->bahan_sub_id. '\', \'' .$data->qty. '\');" style="color:white;" class="btn btn-danger"><center><i class="icofont icofont-trash"></i>Hapus</center></a>' .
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
                ->with(['jenis', 'stock'])
                ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->id . '\',\''.$data->jenis_sub_id.'\',\''.$data->jenis_id.'\',\''.$data->ukuran.'\',\''.$data->qty.'\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i> Validasi</center></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    public function tableValidasiBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
             
        }

       
        $data = LinenPembelianBahan::where('validasi', '=', 0) 
                ->with(['bahan', 'stock'])
                ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiDataBahan(\'' . $data->id . '\',\''.$data->bahan_sub_id.'\',\''.$data->bahan_id.'\',\''.$data->qty.'\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i> Validasi</center></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    public function tableListLinen(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = LinenStock::select('*')
                ->with(['jenisSub','jenis']);



        return DataTables::of($data)
            ->make(true);
    }

    public function tableListLinenBahan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = LinenStockBahan::select('*')
                ->with(['bahanSub','bahan']);



        return DataTables::of($data)
            ->make(true);
    }
    public function barPpiCuci(Request $request) {
        $year = date("Y");
        $inv = PpiTrnNilaiDetail::select([ 
            DB::raw("CAST(tanggal AS DATE) as tanggal"),
            DB::raw("SUM(nilai) AS nilai_perolehan"),
            DB::raw("SUM(nilai) AS jml_barang"),
        ])
        ->whereYear('tanggal', $year)
        ->groupBy([
            DB::raw("CAST(tanggal AS DATE)"),
        ]);
    
        $result = [];
        foreach($inv->get() as $val) {
            $date = Carbon::parse($val->tanggal)->format('d'); // Mengambil hanya tanggal
            $result[$date] = [
                'nilai'     => (float) $val->nilai_perolehan,
                'jumlah'    => (float) $val->jml_barang,
            ];
        }
    
        // Mengisi tanggal yang kosong dengan nilai nol
        $daysInMonth = Carbon::now()->daysInMonth;
        for ($i = 1; $i <= $daysInMonth; $i++) {
            if (!isset($result[$i])) {
                $result[$i] = ['nilai' => 0, 'jumlah' => 0];
            }
        }
    
        // Mengurutkan hasil berdasarkan tanggal
        ksort($result);
    
        // Menyusun data menjadi array numerik
        $finalResult = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $finalResult[] = isset($result[$i]) ? $result[$i] : ['nilai' => 0, 'jumlah' => 0];
        }
    
        return $finalResult;
    }
    
    
    

}
