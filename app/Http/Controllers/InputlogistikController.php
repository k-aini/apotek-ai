<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\VwInputlogistik;
use App\Models\Inputlogistik;
use App\Models\Logistik_masuk;

use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class InputlogistikController extends Controller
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
        if($group->id == 3 || $group->id == 4 || $group->id == 1 ||$group->id == 6){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        

        return view('logistik.inputlogistik.index', [
            'validasi' => $validasi,
            'url2' => url('/inputlogistik/insertQty'),

        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.inputlogistik.form', [
            'url' => url('/inputlogistik/insertData'),

            'editdata' => 0,
        ]);
    }

    public function formEdit(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        // $data = VwInputlogistik::where('id_masuk', $request->id)->first();
        $data = VwInputlogistik::where('id_masuk', $request->id)->first();
        $data2 = Inputlogistik::where('brgId', $request->id2)->first();
        return view('logistik.inputlogistik.form', [
            'url' => url('/inputlogistik/updateData'),
            'data' => $data,
            'data2' => $data2,
            'editdata' => 1,
        ]);
    }

    public function formEdit2(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        // $data = VwInputlogistik::where('id_masuk', $request->id)->first();
        $data = VwInputlogistik::where('id_masuk', $request->id)->first();
        $data2 = Inputlogistik::where('brgId', $request->id2)->first();
        return view('logistik.inputlogistik.form2', [
            'url' => url('/inputlogistik/updateData'),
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
        $data = VwInputlogistik::where('brgValidasi', '=', 0)->get();
        return view('logistik.inputlogistik.validasi', [
            'url' => url('/inputlogistik/validasiData'),
        ]);
    }

    public function listLogistik(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = VwInputlogistik::where('brgValidasi', '=', 0)->get();
        return view('logistik.inputlogistik.formListLogistik', [
            'url' => url('/inputlogistik/formEdit'),
        ]);
    }

    public function listRak(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('logistik.inputlogistik.formListRak', [
        ]);
    }

    public function rak(Request $request)
    {
        // if (!$request->ajax()) {
        //     return redirect('');
        // }
        return view('logistik.inputlogistik.rak', [
            'url' => url('/inputlogistik/editRak'),
        ]);
    }

    public function insertData(Request $request) 
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgJenis'          => 'required',
                'unit'              => 'required',
                'brgTerima'         => 'required',
                'brgNama' => 'required|string|unique:baranglogistik,brgNama,NULL,id,brgMerk,' . request('brgMerk'),

                'brgMerk'           => 'required',
                'brgTipe'           => 'required',
                'brgSN'             => 'required',
                'brgGaransi'        => 'required',
                'brgHarga'          => 'required',               
                'brgSupp'           => 'required',
                'brgKode'           => 'required',
                'brgStok'           => 'required',
                'brgKode'           => 'required|string|unique:baranglogistik',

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
            $brgTerima1 = $request->brgTerima;

            $parts = explode('-', $brgTerima1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);


            $this->response = Inputlogistik::create([
                'brgKode'                   => $request->brgKode,
                'brgNama'                   => $request->brgNama,               
                'brgMerk'                   => $request->brgMerk,
                'brgTipe'                   => $request->brgTipe,
                'brgSN'                     => $request->brgSN,
                'brgStok'                   => 0,
                'brgSatuan'                 => $request->brgSatuan,
                'brgJenis'                  => $request->brgJenis,
                'brgUnit'                   => 0,
                'created_by'                => Auth::user()->username, 
            ]);

            $this->response = Logistik_masuk::create([
                'brgKode'                   => $request->brgKode,
                'brgTanggalTerima'          => $tgl,
                'qty'                       =>  $request->brgStok,
                'qty_sisa'                  => $request->brgStok,
                'brgGaransi'                => $request->brgGaransi,
                'rak_id'                    => $request->rak_id,
                'brgSupp'                   => $request->brgSupp,
                'brgHarga'                  => $request->brgHarga,
                'total_harga'               => ($request->brgHarga*$request->brgStok),
                'brgValidasi'               => 0,
                'created_by'                => Auth::user()->username,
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

    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgJenis'          => 'required',
                'unit'              => 'required',
                'brgTerima'         => 'required',
                'brgNama'           => 'required',
                'brgMerk'           => 'required',
                'brgTipe'           => 'required',
                'brgSN'             => 'required',
                'brgGaransi'        => 'required',
                'brgHarga'          => 'required',               
                'brgSupp'           => 'required',
                'brgKode'           => 'required',
                'brgStok'           => 'required',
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

            $brgTerima1 = $request->brgTerima;
                        $parts = explode('-', $brgTerima1);
                        if (count($parts) === 3) {
                            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                            $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                            if ($tgl !== false) {
                                
                            } else {
                                
                                $tgl = $request->brgTerima; 
                                // ...
                            }
                        } else {
                            $tgl = $request->brgTerima; 
                            
                        }

            // Deduct old quantity if this shipment was already validated,
            // because the update resets brgValidasi to 0.
            $oldLogistikMasuk = Logistik_masuk::where('id', '=', $request->id_masuk)->first();
            if ($oldLogistikMasuk && $oldLogistikMasuk->brgValidasi == 1) {
                $datastocklama = Inputlogistik::where('brgId', '=', $request->brgId)->first();
                if ($datastocklama) {
                    $datastocklama->update([
                        'brgStok' => max(0, $datastocklama->brgStok - $oldLogistikMasuk->qty),
                        'qty'     => max(0, $datastocklama->qty - $oldLogistikMasuk->qty)
                    ]);
                }
            }

            $this->response = Inputlogistik::where('brgId', '=', $request->brgId)->update([
                'brgKode'                  => $request->brgKode,
                'brgNama'                  => $request->brgNama,               
                'brgMerk'                  => $request->brgMerk,
                'brgTipe'                  => $request->brgTipe,
                'brgSN'                    => $request->brgSN,
                'brgSatuan'                => $request->brgSatuan,
                'brgJenis'                 => $request->brgJenis,
                'brgUnit'                  => 0,
                'created_by'               => Auth::user()->username,
            ]);

            $this->response = Logistik_masuk::where('id', '=', $request->id_masuk)->update([
                'brgKode'                  => $request->brgKode,
                'brgTanggalTerima'         => $tgl,
                'qty'                      =>  $request->brgStok,
                'qty_sisa'                 =>  $request->brgStok,
                'brgGaransi'               => $request->brgGaransi,
                'brgSupp'                  => $request->brgSupp,
                'brgHarga'                 => $request->brgHarga,
                'total_harga'             => ($request->brgStok*$request->brgHarga),
                'brgValidasi'              => 0,
                'rak_id'                   => $request->rak_id_edit,
                'created_by'               => Auth::user()->username,
            ]);

            $this->message = "Data berhasil diupdate";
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

    public function updateRak(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:logistik_masuk,id',
            'rak_id' => 'required|exists:barang_rak,id',
        ]);

        $logistik = Logistik_masuk::find($request->id);
        $logistik->rak_id = $request->rak_id;
        $logistik->updated_by = Auth::user()->username;

        if ($logistik->save()) {
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
    }

    public function pindahRak(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brg_kode'   => 'required',
                'old_rak_id' => 'required|exists:barang_rak,id',
                'new_rak_id' => 'required|exists:barang_rak,id',
            ]);

            if ($validator->fails()) {
                $this->code = 202;
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code'    => $this->code,
                    ],
                ], $this->code);
            }

            DB::beginTransaction();
            $updated = DB::table('logistik_masuk')
                ->where('brgKode', $request->brg_kode)
                ->where('rak_id', $request->old_rak_id)
                ->where('qty_sisa', '>', 0)
                ->update([
                    'rak_id'     => $request->new_rak_id,
                    'updated_by' => Auth::user()->username,
                    'updated_at' => now(),
                ]);
            DB::commit();
            $this->message = "Letak rak berhasil dipindahkan ({$updated} record)";
            $this->code    = 200;
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code    = 202;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code'    => $this->code,
            ],
        ], $this->code);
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
            $oldLogistikMasuk = Logistik_masuk::where('id', '=', $request->id)->first();
            if ($oldLogistikMasuk && $oldLogistikMasuk->brgValidasi == 1) {
                $datastocklama = Inputlogistik::where('brgKode', '=', $oldLogistikMasuk->brgKode)->first();
                if ($datastocklama) {
                    $datastocklama->update([
                        'brgStok' => max(0, $datastocklama->brgStok - $oldLogistikMasuk->qty),
                        'qty'     => max(0, $datastocklama->qty - $oldLogistikMasuk->qty)
                    ]);
                }
            }
            $this->response = Logistik_masuk::where('id', '=', $request->id)->delete();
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


            //update validasi logistik masuk
            $this->response = Logistik_masuk::where('id', '=', $request->id2)->update([
                'brgValidasi' => 1,
                'updated_by'  => Auth::user()->username,
            ]);
   
            //update stock di tabel logistik
                    $datastocklama = Inputlogistik::select('brgStok','qty')
                    ->whereRaw(" brgId  ='".$request->id."'")
                    ->first();
                   // $a=$datastocklama;
            $datastockmasuk = Logistik_masuk::select('qty')
                    ->whereRaw(" id  ='".$request->id2."'")
                    ->first(); 
            
                    $datastockbaru = $datastocklama->brgStok + $datastockmasuk->qty;
                    $dataqtybaru   = $datastocklama->qty+$datastockmasuk->qty;

            $this->response = Inputlogistik::where('brgId', '=', $request->id)->update([
                'qty'           => $dataqtybaru,
                'brgStok'       => $datastockbaru ,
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

       
         $data = VwInputlogistik::select('id_masuk','brgId','brgvalidasi','nama','brgKode','brgNama','brgMerk','brgTipe','rak_nama',
                        DB::raw('SUM(brgStok) as brgStok'),'image', 
                        DB::raw('SUM(brgHarga) as brgHarga'),
                        DB::raw('SUM(qty) as qty')) 
                        ->where('brgValidasi', '=', 0)
                        ->with(['jenis', 'unit', 'supplier', 'logistik_masuk'])
                        ->groupBy('id_masuk','brgId','brgKode', 'brgvalidasi','nama','brgNama','brgMerk','brgTipe','image','rak_nama'); 
     
        return DataTables::of($data) 

        
        


        ->addColumn('image', function ($data) {
           // $url= asset('storage/'.$data->image);
           $url = !empty($data->image) ? asset("storage/image/$data->image") : asset("storage/image/image-14.png") ;
           $image = '<img src="'.$url.'" border="0" width="40" class="img-rounded" align="center" />';
            return $image;
        })

        ->addColumn('status', function ($data) {
            if($data->brgvalidasi == 0){
                $status = '<center>' .
                            '<td>Belum di validasi K.Unit</td>'.
                         '</center>';
            }
            else if($data->brgvalidasi == 1){
                $status = '<center>' .
                            '<td>Sudah Validasi</td>'.
                        '</center>';
            }
            return $status;
            
        })


            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;"'.
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .

                    ' data-post-id="' . $data->id_masuk . '"' . 
                    ' data-post-id2="' . $data->brgId . '"' .   

                    ' data-action-url="inputlogistik/formEdit"' .
                    ' data-bs-target="#form-modal"><center><i class="icofont icofont-edit"></i></center></a>'.
                    '<a onclick="deleteData(\'' . $data->id_masuk . '\',\''.$data->brgId.'\');" style="color:red;"><center><i class="icofont icofont-trash"></i></center></a>'.
                    '</div>' .
                    '</center>';


                    
                return $btn;
            })
            ->rawColumns(['image','status','btn'])

            ->make(true);
    }

    public function tableMainRak(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

       
        $data = DB::table('logistik_masuk')
                    ->select(
                        'logistik_masuk.brgKode',
                        'barang_rak.nama as NamaRak',
                        'barang_jenis.nama as NamaJenis',
                        'baranglogistik.brgMerk',
                        'barang_jenis.image',
                        'logistik_masuk.qty',
                        'logistik_masuk.qty_sisa',
                        'baranglogistik.brgNama',
                        'logistik_masuk.rak_id',
                        'logistik_masuk.brgTanggalTerima',
                        'dbo.logistik_masuk.id'
                    )
                    ->leftJoin('baranglogistik', 'baranglogistik.brgKode', '=', 'logistik_masuk.brgKode')
                    ->join('barang_jenis', 'barang_jenis.id', '=', 'baranglogistik.brgJenis')
                    ->leftJoin('barang_rak', 'barang_rak.id', '=', 'logistik_masuk.rak_id')
                    ->whereNull('logistik_masuk.rak_id')
                    ->where('logistik_masuk.qty_sisa', '>', 0)
                    ->get();
        return DataTables::of($data) 

        ->addColumn('image', function ($data) {
           // $url= asset('storage/'.$data->image);
           $url = !empty($data->image) ? asset("storage/image/$data->image") : asset("storage/image/image-14.png") ;
           $image = '<img src="'.$url.'" border="0" width="40" class="img-rounded" align="center" />';
            return $image;
        })

       
        ->addColumn('checkbox', function ($data) {
            $checkbox = '<center>' .
                            '<a onclick="RakData(\'' . $data->id . '\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check">Taruh rak</i></center></a>'.

                        '</center>';
            return $checkbox;
        })
        ->rawColumns(['image','checkbox'])

            ->make(true);
    }

   

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }


        $data = VwInputlogistik::where('brgValidasi', '=', 0)
                ->with(['jenis', 'unit', 'supplier','logistik_masuk'])
                ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->brgId . '\',\''.$data->id_masuk.'\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check">jajal</i></center></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    public function tableListLogistik(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }


        $data = VwInputlogistik::where('brgValidasi', '=', 1)
                ->with(['jenis', 'unit', 'supplier','logistik_masuk'])
                ->get();

        return DataTables::of($data)
       
            ->addColumn('checkbox', function ($data) {
                $user = Auth::user();
                if($user->group_id == 1 ){
                    $checkbox = '<center>' .
                                '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;"'.
                                ' data-bs-toggle="modal"' .
                                ' data-title="Edit Data"' .
                                ' data-post-id="' . $data->id_masuk . '"' . 
                                ' data-post-id2="' . $data->brgId . '"' .   
                                ' data-action-url="inputlogistik/formEdit2"' .
                                ' data-bs-target="#form-modal2"><center><i class="icofont icofont-edit"></i>'.
                                '</center>';
                 }else{
                    $checkbox='';
            }
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    public function tableListRak(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }


        $data = DB::table('logistik_masuk')
                ->select(
                    'logistik_masuk.brgKode',
                    'barang_rak.nama as NamaRak',
                    'barang_jenis.nama as NamaJenis',
                    'baranglogistik.brgMerk',
                    'barang_jenis.image',
                    DB::raw('SUM(logistik_masuk.qty_sisa) as qty_sisa'),
                    'baranglogistik.brgNama',
                    'logistik_masuk.rak_id'
                )
                ->leftJoin('baranglogistik', 'baranglogistik.brgKode', '=', 'logistik_masuk.brgKode')
                ->join('barang_jenis', 'barang_jenis.id', '=', 'baranglogistik.brgJenis')
                ->leftJoin('barang_rak', 'barang_rak.id', '=', 'logistik_masuk.rak_id')
                ->whereNotNull('logistik_masuk.rak_id')
                ->where('logistik_masuk.qty_sisa', '>', 0)
                ->groupBy(
                    'logistik_masuk.brgKode',
                    'barang_rak.nama',
                    'barang_jenis.nama',
                    'baranglogistik.brgMerk',
                    'barang_jenis.image',
                    'baranglogistik.brgNama',
                    'logistik_masuk.rak_id'
                )
                ->get();


        return DataTables::of($data)
            ->make(true);
    }


    public function insertQty(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'logistik_id'       => 'required',
                'qty'               => 'required',
                'brgTanggalTerima'  => 'required',
                'garansi'           => 'required',
                'supplier'          => 'required',
                'rak_id'            => 'required',
                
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

            $brgTerima1 = $request->brgTanggalTerima;

            $parts = explode('-', $brgTerima1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);

                    $this->response = Logistik_masuk::create([
                        'brgKode'                => $request->logistik_id,
                        'brgTanggalTerima'       => $tgl,
                        'qty'                    => $request->qty,
                        'qty_sisa'               => $request->qty,
                        'brgGaransi'             => $request->garansi,
                        'brgSupp'                => $request->supplier,
                        'brgHarga'               => $request->brgHarga,
                        'total_harga'            => ($request->brgHarga*$request->qty),
                        'rak_id'                 => $request->rak_id,
                        'brgValidasi'            => 0,
                        'created_by'             => Auth::user()->username,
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

}
