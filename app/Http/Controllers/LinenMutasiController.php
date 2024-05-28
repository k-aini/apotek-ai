<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\LinenHistory;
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

class LinenMutasiController extends Controller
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
        
        return view('linen.mutasi.index', [
            'mutasiawal' => $mutasiawal,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        if($user->unit == 1||$user->unit == 36){
            $info = 0;
        }
        else{
            $info = 1;
        }
        $data = LinenHistory::where('id', $request->id)->first();
        $aset = BarangUnit::where('nama', 'LIKE', '%linen%')->first();
        return view('linen.mutasi.mutasi', [
            'url' => url('/linenJenis/updateData'),
            'data' => $data,
            'username'          => Auth::user()->username,
            'unitId'            => Auth::user()->unit,
            'idLinen'           => $aset->id, 
            'info'              =>$info,
            'nmLinen'           => $aset->nama,
            'jenis'             => $this->jenis,
        ]);
    }

    public function formListBarang(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }

        return view('linen.mutasi.listbarang', []);
    }

    public function formbarangLinen(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }

        return view('linen.mutasi.listbarangLinen', []);
    }

    public function formMutasi(Request $request)
    {  
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        if($user->unit == 1||$user->unit == 36){
            $info = 0;
        }
        else{
            $info = 1;
        }
        
        $aset = BarangUnit::where('nama', 'LIKE', '%linen%')->first();
        return view('linen.mutasi.mutasi', [
            'idLinen'           => $aset->id, 
            'nmLinen'           => $aset->nama,
            'info'              =>$info,
            'jenis'             => $this->jenis,
            'url'               => url('/linen-mutasi/insertMutasi'),
            'username'          => Auth::user()->username,
            'unitId'            => Auth::user()->unit,
        ]);
    }


    public function insertMutasi(Request $request)  
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'unit_nama'             =>'required',
                'unit_tujuan_id1'       => 'required',
                'unit_tujuan_id'       => 'required',
                'jenis_sub_id1'         => 'required',
                'jenis'                 => 'required',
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
            if($request->unit_id==36 ||$request->unit_id==1){
                $test=36;
                $status=2;
                $pinjam=0;
                $ket='-';
                $unitPinjam=NULL;
            }
            else{ 
                if( $request->unit_tujuan_id1==36)
                {
                    $status=1;
                    $pinjam=0;
                    $ket='-';
                    $unitPinjam=NULL;
                }
                else{
                    $status=3;
                    $pinjam=1;
                    $ket='Pinjam';
                    $unitPinjam=$request->unit_id;
                }
                
                $test=$request->unit_id;
            }
            $tgl_beli1 = $request->tgl_serah;
            $parts = explode('-', $tgl_beli1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                $this->response = LinenHistory::create([
                        'no_history'        => now()->format('Ymd-His')
                        ,'jenis_id'         => $request->jenis_id
                        ,'jenis_sub_id'     => $request->jenis_sub_id1
                        ,'unit_tujuan_id'   => $request->unit_tujuan_id1
                        ,'unit_asal_id'     => $test
                        ,'ukuran'           => $request->ukuran
                        ,'qty'              => $request->qty
                        ,'pic'              => Auth::user()->name
                        ,'tgl_serah'        => $tgl
                        ,'approval'         => 0
                        ,'status'           => $status
                        ,'keterangan'       => $request->keterangan
                        ,'created_by'       =>  Auth::user()->name
                        
                    ]);
                $cekstockunit  =linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id1)
                                            ->where('unit_id', '=', $request->unit_tujuan_id1)
                                            ->where('status','=',1)
                                            ->first();

                                            
                $cekstockasal  =linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id1)
                                            ->where('unit_id', '=', $test)->first();
              


                    if(!$cekstockunit){
                        $this->response = linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id1)
                                                            ->where('unit_id', '=', $test)
                                                            ->update([
                                                                'qty'                       => ($cekstockasal->qty-$request->qty),
                                                                'updated_by'                => Auth::user()->username,
                            ]);
                        $this->response = LinenStockUnit::create([
                            'no_trans'          =>now()->format('Ymd-His')
                            ,'jenis_id'         => $request->jenis_id
                            ,'jenis_sub_id'     => $request->jenis_sub_id1
                            ,'unit_id'          => $request->unit_tujuan_id1
                            ,'status'           => 1
                            ,'pinjam'           => $pinjam
                            ,'ket'              => $ket
                            ,'unit_pinjam'      => $unitPinjam
                            ,'ukuran'           => $request->ukuran
                            ,'qty'              => $request->qty
                            ,'created_by'       => Auth::user()->name
                        ]);
                    }
                    else
                    {  
                        $this->response = linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id1)
                                        ->where('unit_id', '=', $test)
                                        ->update([
                                            'qty'                       => ($cekstockasal->qty-$request->qty),
                                            'updated_by'                => Auth::user()->username,
                                        ]);
                        $this->response = linenStockUnit::where('jenis_sub_id', '=', $request->jenis_sub_id1)
                                        ->where('unit_id', '=', $request->unit_tujuan_id1)
                                        ->update([
                                            'qty'                       => ($cekstockunit->qty+$request->qty),
                                            'updated_by'                => Auth::user()->username,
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }
        $user    = Auth::user();
        if($user->unit == 36 || $user->unit == 1 ){
            $data    = LinenHistory::where('approval', '=', 0)
                                    ->with(['jenisSub','jenis','unitTujuan','unitAsal'])
                                    ->get();
       }
        else{
            $data = LinenHistory::where('approval', 0)
                                ->where(function ($query) {
                                    $query->where('unit_tujuan_id', Auth::user()->unit)
                                        ->orWhere('unit_asal_id', Auth::user()->unit);
                                })
                                ->with(['jenisSub', 'jenis', 'unitTujuan', 'unitAsal']);
        }
        return DataTables::of($data)
        ->addcolumn('ket',function($data)
        {
            if($data->status==1)
            {
                $ket='Kirim Pencucian';
            }
            else if($data->status==2)
            {
                $ket='Kirim';
            }
            else{
                $ket='pinjam';
            }
            return $ket;
        })
        ->addColumn('btn', function ($data) {
            if(Auth::user()->unit==1){
                
                $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-success btn-sm"' .
                ' onclick="validasiData(\'' . $data->id . '\');">' .
                'Approval' .
                '</button>.
                <button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->jenisSub->jenis_nama_sub . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="linen-mutasi/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>';
            }
            else {
                if($data->unit_tujuan_id==Auth::user()->unit)
                {
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' onclick="validasiData(\'' . $data->id . '\');">' .
                    'Approval' .
                    '</button>';
                }
                else{
                    $btn ='Menunggu validasi unit tujuan';
                }
            }
            

            $btn .= '</div>' .
                '</center>';
            return $btn;
        })
        ->rawColumns(['btn','ket'])
            ->make(true);
        
    }

    public function tableStock(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        if ($user->unit == 1 || $user->unit == 36) {
            $data = LinenStockUnit::with(['jenisSub', 'jenis', 'unit','unitPinjam'])
                                    ->where('qty', '>', 0)
                                    ->get();
        } else {
            $data = LinenStockUnit::where(function ($query) use ($user) {
                                $query->where('unit_id', $user->unit)
                                    ->orWhere('unit_pinjam', $user->unit);
                            })
                            ->with(['jenisSub', 'jenis', 'unit', 'unitPinjam'])
                            ->where('qty', '>', 0)
                                ->get();
        }

       
        return DataTables::of($data)
        ->addcolumn('status',function($data)
        {
            if($data->unit_pinjam==Auth::user()->unit){
                if($data->pinjam==1)
                {
                    $status='Dipinjam oleh: '.$data->unitPinjam->nama;
                }
                else{
                    $status='';
                }
            }
            else{
                if($data->pinjam==1)
                {
                    $status='Pinjam dari '.$data->unitPinjam->nama;
                }
                else{
                    $status='';
                }
            }
            
            return $status;
        })
        ->rawColumns(['status'])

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
            
            $this->response = LinenHistory::where('id', '=', $request->id)->update([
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
