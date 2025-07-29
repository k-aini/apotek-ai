<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Mutasilogistik;
use App\Models\Inputlogistik;

use App\Models\Groups;
use App\Models\Logistik_keluar;
use App\Models\Logistik_rusak;
use App\Models\Logistik_masuk;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class ApprovalmutasiLogistikController extends Controller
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
        return view('logistik.approvalmutasi.index', []);
    }

    public function approveData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
           

            DB::beginTransaction();
            //roll 1= admin
                if($request->role == 1){
                    $this->response = logistik_keluar::where('id', '=', $request->id)->update([
                        'approval'          => 1,
                        'approval_at'       => date('Y-m-d'),  
                        'approval_by'       => Auth::user()->username, 
                        'updated_by'        => Auth::user()->username,
                    ]);
    
                }
                else{
            //role2 kepala
                    
                    $this->response = logistik_keluar::where('id', '=', $request->id)->update([
                        'approval'          => 3,
                        'ApprovalKet'       => '-',
                        'approval2_at'      => date('Y-m-d'),
                        'approval2_by'      => Auth::user()->username,
                        'updated_by'        => Auth::user()->username,
                    ]);
    
                    $getLogistikKeluar  =logistik_keluar::where('id', '=', $request->id)->first();
                    $getInputLogistik   =Inputlogistik::where ('brgKode','=',$getLogistikKeluar->brgKode)->first();
                    $getLogistikMasuk   =Logistik_masuk::where ('id','=',$getLogistikKeluar->id_masuk)->first();
                    
                    if ($getLogistikKeluar->status==1) {
                                logistik_keluar::where('id',  $request->id)->update([
                                    'updated_by'        => Auth::user()->name,
                                    
                                ]);
                            }
                    else if ($getLogistikKeluar->status==2){
                            
                             //mutasi in
                                     if ($getLogistikKeluar->kondisiId==0){
                                            
                                                if($getLogistikKeluar->unitAwal == 0){
                                                    Logistik_masuk::where('id', '=', $request->id_masuk)->update([
                                                        'qty_sisa'        => ($getLogistikMasuk->qty_sisa+$getLogistikKeluar->qty),
                                                    ]);
                                                    Inputlogistik::where('brgKode', $getLogistikKeluar->brgKode)->update([
                                                        'qtyKeluar' => $getInputLogistik->qtyKeluar-$getLogistikKeluar->qty,
                                                        'brgStok'   => $getInputLogistik->brgStok+$getLogistikKeluar->qty,
                                                        ]);
                                                        }
                                                        
                                                        
                                                        
                                                    }
                                                else{ 
                                                    Logistik_rusak::create([
                                                        'idMutasi'          => $getLogistikKeluar->idMutasi,
                                                        'brgKode'           => $getLogistikKeluar->brgKode,
                                                        'qty'               => $getLogistikKeluar->qty,
                                                        'unitAwal'          => $getLogistikKeluar->unitAwal,
                                                        'unitTujuan'        => $getLogistikKeluar->unitTujuan,
                                                        'tgl_mutasi'        => $getLogistikKeluar->tgl_mutasi,
                                                        'brgHarga'          => $getLogistikKeluar->brgHarga,
                                                        'created_by'        => Auth::user()->username,
                                                        'aktif'             => 1,
                                                    ]);
                                                }
                            }
                            else{
                                    //pindah ruangan
                                            logistik_keluar::where('id', '=', $request->id)->update([
                                                'updated_by'        => Auth::user()->username,
                                            ]);
                                    
                                        
                                    }
                }
            
            $this->message = "Data berhasil diterima";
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

    public function approveAll(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $status = $request->status; // statusid dari mutasi: 1 = OUT, 2 = IN, 3 = PINDAH RUANG
            $user = Auth::user();

            DB::beginTransaction();

            $logistikKeluarItems = logistik_keluar::where('status', $status)
                                ->whereIn('approval', [0, 1, 2])
                                ->get();


            foreach ($logistikKeluarItems as $item) {
                $id_masuk = $item->id_masuk;
                $brgKode = $item->brgKode;

                $item->update([
                    'approval'      => 3,
                    'ApprovalKet'   => '-',
                    'approval2_at'  => now(),
                    'approval2_by'  => $user->username,
                    'updated_by'    => $user->username,
                ]);

                $getInputLogistik = Inputlogistik::where('brgKode', $brgKode)->first();
                $getLogistikMasuk = Logistik_masuk::where('id', $id_masuk)->first();

                // Jika status mutasi adalah IN
                if ($item->status == 2) {
                    if ($item->kondisiId == 0 && $item->unitAwal == 0) {
                        // Update stok dan qty_sisa
                        $getLogistikMasuk->update([
                            'qty_sisa' => $getLogistikMasuk->qty_sisa + $item->qty,
                        ]);

                        $getInputLogistik->update([
                            'qtyKeluar' => $getInputLogistik->qtyKeluar - $item->qty,
                            'brgStok'   => $getInputLogistik->brgStok + $item->qty,
                        ]);
                    } elseif ($item->kondisiId != 0) {
                        // Jika kondisi rusak, simpan ke logistik_rusak
                        Logistik_rusak::create([
                            'idMutasi'    => $item->idMutasi,
                            'brgKode'     => $item->brgKode,
                            'qty'         => $item->qty,
                            'unitAwal'    => $item->unitAwal,
                            'unitTujuan'  => $item->unitTujuan,
                            'tgl_mutasi'  => $item->tgl_mutasi,
                            'brgHarga'    => $item->brgHarga,
                            'created_by'  => $user->username,
                            'aktif'       => 1,
                        ]);
                    }
                }
            }

            DB::commit();
            return response()->json([
                'metadata' => [
                    'message' => 'Semua data berhasil di-approve.',
                    'code' => 200,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'metadata' => [
                    'message' => errorMessage($e->getMessage()),
                    'code' => 500,
                ]
            ]);
        }
    }

    


    public function rejectData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();
            //role admin logistik
            if($request->role == 1){
                        $this->response = logistik_keluar::where('id', '=', $request->id)->update([ 
                            'approval'          => 2,
                            'ApprovalKet'       => $request->ApprovalKet,
                            'approval_at'       => date('Y-m-d'),
                            'approval_by'       => Auth::user()->name,
                            'updated_by'        => Auth::user()->username,
                        ]);

                       
            }
            //role pj admin
            else{
                $this->response = logistik_keluar::where('id', '=', $request->id)->update([
                    'approval'          => 4,
                    'ApprovalKet'       => $request->ApprovalKet,
                    'approval2_at'      => date('Y-m-d'),
                    'approval2_by'      => Auth::user()->name,
                    'updated_by'        => Auth::user()->username,
                ]);
  
                $getmutasi  =logistik_keluar::where('id', '=', $request->id)->first();
                $cekmasuk   =Logistik_masuk::where('id', '=', $request->id_masuk)->first();
                $getstock   =Inputlogistik::where ('brgKode','=',$getmutasi->brgKode)->first();
                $getstock2  =logistik_keluar::where ('idMutasi', '=', $getmutasi->id_asal)->where ('brgKode', '=', $getmutasi->brgKode)->first();
               // dd($request->id_masuk);
                if ($getmutasi->status==1) {
                // dd($getmutasi->qty);
                        if ($getmutasi->id_asal==0){
                            
                            $this->response =Inputlogistik::where ('brgKode','=',$getmutasi->brgKode)
                                                    ->update([
                                                         'brgStok'      => ($getstock->brgStok) + ($getmutasi->qty),
                                                         'qtyKeluar'    => ($getstock->qtyKeluar) - ($getmutasi->qty)
                                                    ]);
                            $this->response =Logistik_masuk::where ('id','=',$request->id_masuk)
                                                    ->update([
                                                         'qty_sisa'      => ($cekmasuk->qty_sisa) + ($getmutasi->qty)
                                                    ]);
                                                       
                            }
                        else{
                            $this->response = logistik_keluar::where('idMutasi', $getmutasi->id_asal)
                                                            ->where('brgKode', $getmutasi->brgKode)
                                                            ->update([ 'qty' => ($getmutasi->qty) + ($getstock2->qty)
                            ]);

                        }
                                
                          
                }
                   
                else if($getmutasi->status==2){                             
                                    $this->response = Inputlogistik::where('brgKode', $getmutasi->brgKode)->update([
                                        'qtyKeluar'         => ($getstock->brgStok) - ($getmutasi->qty),
                                        'brgStok'           => ($getstock->brgStok) + ($getmutasi->qty)
                                    ]);
                                    $this->response = logistik_rusak::where('brgKode', $getmutasi->brgKode)->update([
                                        'aktif'             => 0,
                                    ]);
                            
                            
                }           
                    
                else{

                }
               
            }
            
        
            
                $this->message = "Data berhasil ditolak";
                DB::commit();
        } 
            catch (Exception $e) {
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

        $data    = Mutasilogistik::where('statusid', '=', 1)->whereIn('approvalid', [0,1,2])->with(['barang']);
        return DataTables::of($data)
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->id.'" name="valueket'.$data->id.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })


            ->addColumn('btn', function ($data) {
                if($data->approvalid < 1){
                    // Jika belum di approve 
                    $btn = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata(\'' . $data->id . '\', 1, 1,' . $data->id_masuk .');" class="btn btn-sm btn-success" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                                '<a onclick="rejectdata(\'' . $data->id . '\', 1, 1);" class="btn btn-sm btn-danger" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                            '</div>' .
                        '</center>';
                    return $btn;
                }
                 else if($data->approvalid==1){
                    return '<center>ACC ADMIN</center>';
                }
                else{
                    // Jika lebih dari sama dengan 1 maka sudah di approve dan tombol hilang
                    return '<center>DITOLAK ADMIN</center>';
                }
                
            })
            ->addColumn('btn2', function ($data) {
                $user    = Auth::user();
                if(($user->group_id == 1 || $user->group_id == 8|| $user->group_id == 6) ){
                    $btn = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata(\'' . $data->id . '\', 1, 2,' . $data->id_masuk .');" class="btn btn-sm btn-success" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                                '<a onclick="rejectdata(\'' . $data->id . '\', 1, 2,' . $data->id_masuk .');" class="btn btn-sm btn-danger" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                            '</div>' .
                        '</center>';
                    return $btn;
                }
                else{
                    $btn ='';
                }
            })
            ->rawColumns(['valueket','btn','btn2'])
            ->make(true);
    }

    public function tableMain2(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data    = Mutasilogistik::where('statusid', '=', 2)->whereIn('approvalid', [0,1,2])->with(['barang']);
        return DataTables::of($data)
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->id.'" name="valueket'.$data->id.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                if($data->approvalid < 1){
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->id . '\', 2, 1);" class="btn btn-sm btn-success" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->id . '\', 2, 1);" class="btn btn-sm btn-danger" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            }else{
                return '';
            }
            })
            ->addColumn('btn2', function ($data) {
                $user    = Auth::user();
                if(($user->group_id == 1 || $user->group_id == 8|| $user->group_id == 6) ){
                    $btn = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata(\'' . $data->id . '\', 2, 2);" class="btn btn-sm btn-success" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                                '<a onclick="rejectdata(\'' . $data->id . '\', 2, 2);" class="btn btn-sm btn-danger" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                            '</div>' .
                        '</center>';
                }
                else{
                    $btn ='';
                }
                return $btn;
            })
            ->rawColumns(['valueket','btn', 'btn2'])
            ->make(true);
    }

    public function tableMain3(Request $request)
    {
        if (!$request->ajax()) {
            return redirect(''); 
        }
        $user    = Auth::user();
        if($user->group_id == 1 || $user->group_id == 3 || $user->group_id == 6 || $user->group_id == 4) {
            $data    = Mutasilogistik::whereNotNull('ruangan')
                                    ->whereIn('approvalid', [0,1,2]);
        }
        else{
            $data    = Mutasilogistik::where('unitTujuan', '=', Auth::user()->unit)->where('statusid', '=', 3)->whereIn('approvalid', [0,1])->with(['barang']);
        }
        return DataTables::of($data)
            ->addColumn('valueket', function ($data) {
                $valueket = '<center>' .
                            '<td><input type="text" class="form-control" id="valueket'.$data->id.'" name="valueket'.$data->id.'" placeholder="Alasan reject"></td>'.
                        '</center>';
                return $valueket;
            })
            ->addColumn('btn', function ($data) {
                if($data->approvalid < 1){
                $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->id . '\', 3, 1);" class="btn btn-sm btn-success" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                            '<a onclick="rejectdata(\'' . $data->id . '\', 3, 1);" class="btn btn-sm btn-danger" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                        '</div>' .
                    '</center>';
                return $btn;
            }else{
                return '';
            }
            })
            
            ->addColumn('btn2', function ($data) {
                $user    = Auth::user();
            if(($user->group_id == 1 || $user->group_id == 8|| $user->group_id == 6) ){
                    $btn = '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata(\'' . $data->id . '\', 3, 2);" class="btn btn-sm btn-success" title="Klik untuk Approve"><center><i class="icofont icofont-verification-check"></i></center></a>'.
                                '<a onclick="rejectdata(\'' . $data->id . '\', 3, 2);" class="btn btn-sm btn-danger" title="Klik untuk Tolak"><center><i class="icofont icofont-minus-circle"></i></center></a>'.
                            '</div>' .
                        '</center>';
            }
            else{
                $btn ='';
            }
                return $btn;
            })
            ->rawColumns(['valueket','btn', 'btn2'])
            ->make(true);
    }

    

    
}
