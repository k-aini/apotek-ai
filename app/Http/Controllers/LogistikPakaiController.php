<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Logistik_keluar_detail;
use App\Models\Inputlogistik;
use App\Models\Logistik_masuk;

use App\Models\User;
use App\Models\Groups;
use App\Models\Logistik_keluar;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class LogistikPakaiController extends Controller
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
        

        return view('logistik.logistikpakai.index', [
            'validasi' => $validasi,

            'url2' => url('/bhphabis/insertQty'),

        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.logistikpakai.form', [
            'url' => url('/bhphabis/insertData'),

            'editdata' => 0,
        ]);
    }

    // public function formEdit(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     // $data = VwInputlogistik::where('id_masuk', $request->id)->first();
    //     $data = VwInputlogistik::where('id_masuk', $request->id)->first();
    //     $data2 = Inputlogistik::where('brgId', $request->id2)->first();
    //     return view('logistik.logistikpakai.form', [
    //         'url' => url('/bhphabis/updateData'),
    //         'data' => $data,
    //         'data2' => $data2,
    //         'editdata' => 1,
    //     ]);
    // }

    // public function formEdit2(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     // $data = VwInputlogistik::where('id_masuk', $request->id)->first();
    //     $data = VwInputlogistik::where('id_masuk', $request->id)->first();
    //     $data2 = Inputlogistik::where('brgId', $request->id2)->first();
    //     return view('logistik.logistikpakai.form2', [
    //         'url' => url('/bhphabis/updateData'),
    //         'data' => $data,
    //         'data2' => $data2,
    //         'editdata' => 1,
    //     ]);
    // }

    public function formValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data =Logistik_keluar_detail::where('brgValidasi', '=', 0)->get();
        return view('logistik.logistikpakai.validasi', [
            'url' => url('/bhphabis/validasiData'),
        ]);
    }

    // public function listLogistik(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     $data = VwInputlogistik::where('brgValidasi', '=', 0)->get();
    //     return view('logistik.logistikpakai.formListLogistik', [
    //         'url' => url('/bhphabis/formEdit'),
    //     ]);
    // }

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

    public function approvalData(Request $request) 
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
            $data = Logistik_keluar_detail::where('id', $request->id)->first();
            $sisa = $data->qty; 

            $ids = []; 
            
            foreach (Logistik_keluar::where('brgKode', '=', $data->brgKode)
                    ->where('unitTujuan', $data->unit_id)
                    ->where('qty_sisa', '>', 0)
                    ->orderBy('tgl_mutasi', 'asc')
                    ->get() as $pembelian) {
            
                $jumlah_pemakaian = min($sisa, $pembelian->qty_sisa);
            
                $ids[] = $pembelian->id;
                $pembelian->update(['qty_sisa' => $pembelian->qty_sisa - $jumlah_pemakaian]);
                $pembelian->save(); 
            
                $sisa -= $jumlah_pemakaian;
            
                if ($sisa <= 0) {
                    break; 
                }
            }
            $current_ids = json_decode($data->id_keluar, true);
            
            if (!is_array($current_ids)) {
                $current_ids = []; 
            }
            $merged_ids = array_merge($current_ids, $ids);
            $updatedData = $data->update([
                'id_keluar'    => json_encode($merged_ids),
                'approval'     => 1,
                'approval_at'  => now(),
                'approval_by'  => Auth::user()->username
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
            $data = Logistik_keluar_detail::where('id', $request->id)->first();
            
            if($data->approval==0){
                $this->response = Logistik_keluar_detail::where('id', '=', $request->id)->delete();
                $this->message = "Data berhasil dihapus";
            }
            else{
                $sisa = $data->qty; 
                $ids = json_decode($data->id_keluar);
            
                foreach (Logistik_keluar::whereIn('id', $ids) 
                                         ->orderBy('tgl_mutasi', 'asc') 
                                         ->get() as $pembelian) {

                    if ($sisa <= 0) {
                        break; 
                    }
            
                    $returnable_qty = $pembelian->qty - $pembelian->qty_sisa;
                    
                    if ($returnable_qty > 0) {
                        $jumlah_pemakaian = min($sisa, $returnable_qty);
          
                        $pembelian->update(['qty_sisa' => $pembelian->qty_sisa + $jumlah_pemakaian]);
                        $sisa -= $jumlah_pemakaian; 
                    }
                }
                $this->response = Logistik_keluar_detail::where('id', '=', $request->id)->delete();
                $this->message = "Data berhasil dihapus";
            } 
            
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
        
       
         $data = Logistik_keluar_detail::with(['keluar', 'logistik', 'unit','logistik.jenis']); 
     
        return DataTables::of($data) 


        ->addColumn('image', function ($data) {
            // Check if the logistik->jenis->image exists
            $url = !empty($data->logistik->jenis->image) 
                ? asset("storage/image/{$data->logistik->jenis->image}") 
                : asset("storage/image/image-14.png");
    
            // Generate the HTML img tag
            $image = '<img src="'.$url.'" border="0" width="40" class="img-rounded" align="center" />';
            return $image;
        })

        ->addColumn('status', function ($data) {
            if($data->approval == 0){
                $status = '<center>' .
                            '<td>Belum di validasi K.Unit</td>'.
                         '</center>';
            }
            else if($data->approval == 1){
                $status = '<center>' .
                            '<td>Sudah Validasi</td>'.
                        '</center>';
            }
            return $status;
            
        })


            ->addColumn('btn', function ($data) {
                $group = Auth::user();
                if( $group->group_id == 4 || $group->group_id == 1 || $group->group_id == 6) {
                    $btn = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            
                            '<a onclick="deleteData(\'' . $data->id . '\',\'' . $data->brgKode . '\');" class="btn btn-sm btn-danger">' .
                            '<center><i class="icofont icofont-trash"></i> Delete</center></a>';

                    if($data->approval == 0) {
                        $btn .= '<a onclick="clickedit(event)" class="btn btn-sm btn-success" style="margin-right: 10px;"' .
                            ' data-bs-toggle="modal"' .
                            ' data-title="Edit Data"' .
                            ' data-post-id="' . $data->id . '"' .
                            ' data-post-id2="' . $data->brgKode . '"' .
                            ' data-action-url="bhphabis/formEdit"' .
                            ' data-bs-target="#form-modal"><center><i class="icofont icofont-edit"></i>Edit</center></a>' .
                            '<a onclick="Approval(\'' . $data->id . '\', \'' . $data->brgKode . '\');" class="btn btn-sm btn-primary">' .
                                '<center><i class="icofont icofont-check"></i> Approval</center></a>';
                    }
                
                    $btn .= '</div>' .
                            '</center>';
                }
                 else{
                    if($data->approval == 0){
                        $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a onclick="clickedit(event)" class="btn btn-sm btn-success"'.
                        ' data-bs-toggle="modal"' .
                        ' data-title="Edit Data"' .
                        ' data-post-id="' . $data->id . '"' . 
                        ' data-post-id2="' . $data->brgKode . '"' .   
                        ' data-action-url="bhphabis/formEdit"' .
                        ' data-bs-target="#form-modal"><center><i class="icofont icofont-edit"></i></center></a>';
                        if($data->created_by!=Auth::user()->name){
                            $btn .= '<a onclick="Approval(\'' . $data->id . '\', \'' . $data->brgKode . '\');" class="btn btn-sm btn-primary">' .
                            '<center><i class="icofont icofont-check"></i> Approval</center></a>';
                        }
                        $btn .='</div>' .
                        '</center>';
                    }
                    else{
                        $btn ='';
                    }
                         
                }
                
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


        $data = Logistik_keluar_detail::where('brgValidasi', '=', 0)
                ->with(['jenis', 'unit', 'supplier','logistik_masuk'])
                ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->brgId . '\',\''.$data->id_masuk.'\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i></center></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    // public function tableListLogistik(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }


    //     $data = VwInputlogistik::where('brgValidasi', '=', 1)
    //             ->with(['jenis', 'unit', 'supplier','logistik_masuk'])
    //             ->get();

    //     return DataTables::of($data)
       
    //         ->addColumn('checkbox', function ($data) {
    //             $user = Auth::user();
    //             if($user->group_id == 1 ){
    //                 $checkbox = '<center>' .
    //                             '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;"'.
    //                             ' data-bs-toggle="modal"' .
    //                             ' data-title="Edit Data"' .
    //                             ' data-post-id="' . $data->id_masuk . '"' . 
    //                             ' data-post-id2="' . $data->brgId . '"' .   
    //                             ' data-action-url="bhphabis/formEdit2"' .
    //                             ' data-bs-target="#form-modal2"><center><i class="icofont icofont-edit"></i>'.
    //                             '</center>';
    //              }else{
    //                 $checkbox='';
    //         }
    //             return $checkbox;
    //         })
    //         ->rawColumns(['checkbox'])
    //         ->make(true);
    // }


    public function insertQty(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgKode'           => 'required',
                'logistik_id'       => 'required',
                'unit_id'           => 'required',
                'qtyHabis'          => 'required',
                'kondisi'           => 'required',
                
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

            $brgTerima1 = $request->tanggal;
            $parts = explode('-', $brgTerima1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);
            if($request->tanggalKejadian==NULL){
                $tglkejadian=NULL;
            }
            else{
                $tglkejadian1 = $request->tanggalKejadian;
                $parts = explode('-', $tglkejadian1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tglkejadian = date_create_from_format('Y-m-d', $formattedTgl);
            }
           // dd($tgl,$tglkejadian);
            


            $this->response = Logistik_keluar_detail::create([
                'nmBarang'          => $request->nmBarang,
                'tanggal'           => $tgl,
                'brgKode'           => $request->brgKode,
                'qty'               => $request->qtyHabis,  
                'unit_id'           => $request->unit_id,
                'kondisi'           => $request->kondisi,
                'approval'          => 0,
                'status'            => 0,
                'tgl_kejadian'      => $tglkejadian,
                'keterangan'        => $request->kejadian,
                'created_by'       =>  Auth::user()->name,
            ]);

                    // foreach (Logistik_keluar::where('brgKode', '=', $request->mbBrgKodeMutasi)
                    //                         ->where('unit_id',$request->unit_id)
                    //                         ->where('qty_sisa', '>', 0)
                    //                         ->orderBy('tgl_mutasi', 'asc')
                    //                         ->get() as $pembelian) {

                    //         $sisa_takaran = $request->qty;           
                    //         $jumlah_pemakaian = min($sisa_takaran, $pembelian->qty_sisa);

                    //                 $this->response = Logistik_keluar_detail::create([
                    //                     'id_masuk'          => $pembelian->id,
                    //                     'tanggal'           => $tgl,
                    //                     'brgKode'           => $request->brgKode,
                    //                     'qty'               => $jumlah_pemakaian,  
                    //                     'unit_id'           => $request->unit_id,
                    //                     'kondisi'           => $request->kondisi,
                    //                     'approval'          => 0,
                    //                     'status'            => 0,
                    //                     'tgl_kejadian'      => $tglkejadian,
                    //                     'keterangan'        => $request->kejadian,
                    //                     'created_by'       =>  Auth::user()->name,
                    //                 ]);
                    //                 $pembelian->update(['qty_sisa' => $pembelian->qty_sisa - $jumlah_pemakaian]);
                    //                 $cekStock->update(['stock' => $cekStock->stock - $jumlah_pemakaian]);
                    //                 $sisa_takaran -= $jumlah_pemakaian;
                    //                 if ($sisa_takaran <= 0) {
                    //                     break;
                    //                 }
                    // }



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
