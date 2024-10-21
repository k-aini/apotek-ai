<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Logistik_keluar_detail;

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
                        $btn .= '<button class="btn btn-info btn-sm btn-edit">' .
                                '<i class="icofont icofont-ui-edit"></i>Edit' .
                                '</button>' .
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

            $tgl = date_create_from_format('Y-m-d', $brgTerima1);
            if ($tgl && $tgl->format('Y-m-d') === $brgTerima1) {
                $formattedTgl = $brgTerima1;
            } else {
                $parts = explode('-', $brgTerima1);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
            }
            
            if ($request->tanggalKejadian == NULL) {
                $tglkejadian = NULL;
            } else {
                $tglkejadian1 = $request->tanggalKejadian;
                $tglkejadian = date_create_from_format('Y-m-d', $tglkejadian1);
                if ($tglkejadian && $tglkejadian->format('Y-m-d') === $tglkejadian1) {
                    $formattedTglKejadian = $tglkejadian1;
                } else {
                    $parts = explode('-', $tglkejadian1);
                    $formattedTglKejadian = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                    $tglkejadian = date_create_from_format('Y-m-d', $formattedTglKejadian);
                }
            }
            
            //dd($tgl,$tglkejadian);
            

        if($request->id){
            $this->response = Logistik_keluar_detail::where('id', '=', $request->id)->update([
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
                'updated_by'        =>  Auth::user()->name,
            ]);
        }
        else{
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

}
