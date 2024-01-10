<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\BarangJenis;
use App\Models\BarangGolongan;
use App\Models\Kasbon;
use Exception;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Storage;
use Mpdf\Mpdf;

class KasbonController extends Controller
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
        return view('keuangan.kasbon.index', []);
    }

    public function formAdd(Request $request)
    {
        
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('keuangan.kasbon.form', [
            'url'       => url('/kasbon/insertData'),
            'editdata'  => 0,
            'user'      =>auth::user()->name,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Kasbon::where('id', $request->id)->first();
        return view('keuangan.kasbon.form', [
            'url' => url('/kasbon/updateData'),
            'data' => $data,
            'editdata' => 1,
        ]);
    }

    public function formAcc(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Kasbon::where('id', $request->id)
                        ->with('unit')->first();
        return view('keuangan.kasbon.formKeuangan', [
            'url'       => url('/kasbon/updateKeuangan'),
            'data'      => $data,
            'user'      =>auth::user()->name,
        ]);
    }

    public function formGambar(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
    
        $data = Kasbon::findOrFail($request->id);
    
        return view('keuangan.kasbon.formGambar', [
            
            'data' => $data,
        ]);
    }
    

    public function formPengembalian(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Kasbon::where('id', $request->id)
                        ->with('unit')->first();
        return view('keuangan.kasbon.formPengembalian', [
            'url'       => url('/kasbon/updatePengembalian'),
            'data'      => $data,
            'user'      =>auth::user()->name,
        ]);
    }

    public function insertData(Request $request)
    {
        
        try {
            
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'diberikan'     => 'required',
                'jumlah'        => 'required',
                'keperluan'        => 'required',
                'pemohon'        => 'required',
                 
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
            $tgl_kasbon = $request->tgl_kasbon;
                $format_dmy = 'd-m-Y';
                $format_ymd = 'Y-m-d';

                $tgl = date_create_from_format($format_dmy, $tgl_kasbon);

                if ($tgl !== false) {
                    $tgl = date_format($tgl, $format_ymd);
                    
                } else {
                    
                }
            
            $this->response = Kasbon::create([
                'unit_pemohon'          => auth::user()->unit,
                'tgl_kasbon'            =>$tgl,
                'diberikan'             =>$request->diberikan,
                'jumlah'                =>$request->jumlah,
                'keperluan'             =>$request->keperluan,
                'pemohon'               =>$request->pemohon,
                'created_by'            =>auth::user()->name,
 
            ]);
            //dd($this->response->id);
			// Insert / Upload image
 			$this->uploadImage($this->response->id, $request);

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
                'diberikan'         => 'required',
                'jumlah'            => 'required',
                'keperluan'         => 'required',
                'pemohon'           => 'required',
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
            $tgl_kasbon = $request->tgl_kasbon;
                $format_dmy = 'd-m-Y';
                $format_ymd = 'Y-m-d';

                $tgl = date_create_from_format($format_dmy, $tgl_kasbon);

                if ($tgl !== false) {
                    $tgl = date_format($tgl, $format_ymd);
                    
                } else {
                    $tgl =$request->tgl_kasbon;
                }

            $this->response = Kasbon::where('id', '=', $request->id)->update([
                'unit_pemohon'          => auth::user()->unit,
                'tgl_kasbon'            =>$tgl,
                'diberikan'             =>$request->diberikan,
                'jumlah'                =>$request->jumlah,
                'keperluan'             =>$request->keperluan,
                'pemohon'               =>$request->pemohon,
                'updated_by'            =>Auth::user()->name,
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

    public function updateKeuangan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'tgl_acc'             => 'required',
                'jumlah_acc'          => 'required',
                'keperluan'           => 'required',
                'disetujui'           => 'required',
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
            $tgl_kasbon = $request->tgl_kasbon;
                $format_dmy = 'd-m-Y';
                $format_ymd = 'Y-m-d';

                $tgl = date_create_from_format($format_dmy, $tgl_kasbon);

                if ($tgl !== false) {
                    $tgl = date_format($tgl, $format_ymd);
                    
                } else {
                    $tgl =$request->tgl_kasbon;
                }

            $this->response = Kasbon::where('id', '=', $request->id)->update([
                'tgl_penerimaan'        =>$tgl,
                'disetujui'             =>$request->disetujui,
                'jumlah_acc'            =>$request->jumlah_acc,
                'updated_by'            =>Auth::user()->name,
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

    public function updatePengembalian(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'jumlah_pakai'      => 'required',
                'ket_pakai'         => 'required',
                'tgl_kembali'       => 'required',
                'diserahkan'        => 'required', 
                'image'             =>'image|file|max:400', 
               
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
            $tgl_kembali = $request->tgl_kembali;
            $format_dmy = 'd-m-Y';
            $format_ymd = 'Y-m-d';

            $tgl = date_create_from_format($format_dmy, $tgl_kembali);

            if ($tgl !== false) {
                $tgl = date_format($tgl, $format_ymd);
                
            } else {
                $tgl =$request->tgl_kembali;
            }

            $this->response = Kasbon::where('id', '=', $request->id)->update([
                                    'diberikan'           =>'RS.KS',
                                    'diserahkan'          => auth::user()->name,
                                    'tgl_kembali'         =>$tgl,
                                    'uraian'              =>$request->uraian,
                                    'ket_pakai'           =>$request->ket_pakai,
                                    'jumlah_pakai'        =>$request->jumlah_pakai,
                                    'cash_kembali'        =>$request->cash_kembali,
                                    'jumlah_kembali'      =>$request->jumlah_kembali,
                                    'updated_by'          =>Auth::user()->name,
                                ]);  
                                           

           $this->uploadImage($request->id, $request);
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

            $this->response = Kasbon::where('id', '=', $request->id)->delete();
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

    public function approveBukti(Request $request)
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

            $this->response = Kasbon::where('id', '=', $request->id)->update([
                'app_bukti_at'            =>date("Y-m-d"),
                'app_bukti'               =>1,
                'app_bukti_by'            =>Auth::user()->name,
            ]);
            $this->message = "Bukti berhasil diApproval";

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
    public function tolakBukti(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                'alasan_tolak'      => 'required',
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
            $this->response = Kasbon::where('id', $request->id)
                ->update([
                    'app_bukti'             => 0,
                    'app_bukti_at'          => date('Y-m-d'),
                    'app_bukti_by'          => Auth::user()->name,
                    'alasan_tolak_bukti'    => $request->alasan_tolak,
                    'updated_by'            => Auth::user()->name,
                ]);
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

    public function approveBuktiSpi(Request $request)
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

            $this->response = Kasbon::where('id', '=', $request->id)->update([
                'app_buktiSpi_at'               =>date("Y-m-d"),
                'app_bukti'                     =>2,
                'app_buktiSpi_by'               =>Auth::user()->name,
            ]);
            $this->message = "Bukti berhasil diApproval";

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
    public function tolakBuktiSpi(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                'alasan_tolak'      => 'required',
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
            $this->response = Kasbon::where('id', $request->id)
                ->update([
                    'app_bukti'             => 0,
                    'app_buktiSpi_at'       => date('Y-m-d'),
                    'app_buktiSpi_by'       => Auth::user()->name,
                    'alasan_tolak_bukti'    => $request->alasan_tolak,
                    'updated_by'            => Auth::user()->name,
                ]);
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        
        $data = Kasbon::select(['*'])
                    ->with(['unit']);
                $user    = Auth::user();
                if( $user->unit == 1 ||  $user->unit == 24 ||  $user->unit == 59) 
                 {
                   
                }
                else {
                    $data->whereRaw("unit_pemohon  ='".Auth::user()->unit."'");
                }
                

        return DataTables::of($data)
        
        // ->addColumn('image', function ($data) {
        //    $url = !empty($data->bukti_nota) ? asset("storage/kasbon/$data->bukti_nota") : asset("storage/image/image-14.png") ;
        //    $image = '<img src="'.$url.'" border="0" width="40" class="img-rounded" align="center" />';
        //     return $image;
        // })

        ->addColumn('image', function ($data) {
            $url = !empty($data->bukti_nota) ? asset("storage/kasbon/$data->bukti_nota") : asset("storage/image/image-14.png");
            $image = '<a href="#" data-bs-toggle="modal" data-title="view Nota" data-post-id="' . $data->id . '" data-action-url="kasbon/formGambar" data-bs-target="#form-modal">';
            $image .= '<img src="' . $url . '" border="0" width="40" class="img-rounded" align="center" />';
            $image .= '</a>';
            return $image;
        })
        

        ->addColumn('keterangan', function ($data) {
            
            if ($data->disetujui == NULL) {
                $keterangan = '<center>' .
                    'Pengajuan ke Keuangan' .
                    '</center>';
            } 
            else if ($data->disetujui == 'TOLAK') {
                $keterangan = '<center>' .
                    'Pengajuan Di Tolak' .
                    '</center>';
            } 
            else {
                if($data->ket_pakai==NULL){
                    $keterangan ='ACC KASBON';
                }
                else{
                    if($data->tgl_penerimaan== NULL){
                        $keterangan = '<center>PENGAJUAN KE SPI </center>';
                    }
                    if($data->tgl_penerimaan== 2){
                        $keterangan = '<center>PENGAJUAN BUKTI PENERIMAAN </center>';
                    }
                    else{
                        $keterangan = '<center>ACC</center>';
                    }
                }
            }
            return $keterangan;
        })

       

            ->addColumn('btn', function ($data) {
                if(Auth::user()->unit==1){
                    if( $data->jumlah_acc==Null){
                        $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Edit Kasbon"' .
                        ' data-post-id="' . $data->id . '"' .
                        ' data-action-url="kasbon/formEdit"' .
                        ' data-bs-target="#form-modal">' .
                        'Edit' .
                        '</button>' .
                        '<button class="btn btn-success btn-sm"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Approval Kasbon"' .
                        ' data-post-id="' . $data->id . '"' .
                        ' data-action-url="kasbon/formAcc"' .
                        ' data-bs-target="#form-modal">' .
                        'Approval' .
                        '</button>' .   
                        '<button class="btn btn-danger btn-sm"' .
                        ' onclick="deleteData(\'' . $data->id . '\');">' .
                        'Hapus' .
                        '</button>' .
                        '</div>' .
                        '</center>';
                    }
                    else{
                        if($data->ket_pakai==NULL){

                            $btn ='<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<button class="btn btn-info btn-sm"' .
                            ' data-bs-toggle="modal"' .
                            ' data-title="Form Bukti"' .
                            ' data-post-id="' . $data->id . '"' .
                            ' data-action-url="kasbon/formPengembalian"' .
                            ' data-bs-target="#form-modal">' .
                            'Form Bukti' .
                            '</button>' .
                            '</div>' .
                            'Unit Belum upload bukti' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a href="' . url('kasbon/cetakBonSementara/' . $data->id) . '" class="btn btn-info btn-sm" target="_blank">' .
                            'Cetak Bon Sementara' .
                            '</a>' .
                            '</div>' .
                            '</center>';
                        }
                        else{
                            if($data->app_bukti==Null||$data->app_bukti==2){
                                $btn ='<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<button class="btn btn-info btn-sm"' .
                            ' onclick="approveBukti(\'' . $data->id . '\');">' .
                            'approve Bukti' .
                            '</button>'.
                            '<button class="btn btn-danger btn-sm"' .
                            ' onclick="tolakBukti(\'' . $data->id . '\');">' .
                            'Tolak Bukti' .
                            '</button>'.
                            '</div>' .
                            '</center>';
                            }
                            else if($data->app_bukti==1){
                                $btn ='<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a href="' . url('kasbon/cetakBukti/' . $data->id) . '" class="btn btn-warning btn-sm" target="_blank">' .
                                'Cetak Bukti penerimaan' .
                                '</a>' .
                                '</div>' .
                                '</center>';
                            }
                            else{
                                $btn ='Sudah ditolak oleh: <b>'.$data->app_bukti_by.'</b> mohon upload kembali bukti';
                            }
                            
                        }
                        //$btn=$data->ket_pakai;
                    }
                    
                }
                else if(Auth::user()->unit==24){
                    
                            if( $data->jumlah_acc==Null){
                                $btn = '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' . 
                                '<button class="btn btn-success btn-sm"' .
                                ' data-bs-toggle="modal"' .
                                ' data-title="Approval Kasbon"' .
                                ' data-post-id="' . $data->id . '"' .
                                ' data-action-url="kasbon/formAcc"' .
                                ' data-bs-target="#form-modal">' .
                                'Approval' .
                                '</button>' .   
                                '</div>' .
                                '</center>';
                            }
                            else{
                                if($data->ket_pakai==NULL){
                                    $btn = 'Unit Belum upload bukti' .
                                    '<center>' .
                                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                    '<a href="' . url('kasbon/cetakBonSementara/' . $data->id) . '" class="btn btn-info btn-sm" target="_blank">' .
                                    'Cetak Bon Sementara' .
                                    '</a>' .
                                    '</div>' .
                                    '</center>';
                                }
                                else{
                                
                                    if($data->app_bukti==Null){
                                        $btn ='Belum di ACC SPI';
                                    }
                                    else if($data->app_bukti==1){
                                        $btn ='<center>' .
                                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                        '<a href="' . url('kasbon/cetakBukti/' . $data->id) . '" class="btn btn-warning btn-sm" target="_blank">' .
                                        'Cetak Bukti penerimaan' .
                                        '</a>' .
                                        '</div>' .
                                        '</center>';
                                    }
                                    else if ($data->app_bukti==2){
                                        $btn ='<center>' .
                                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                        '<button class="btn btn-info btn-sm"' .
                                        ' onclick="approveBukti(\'' . $data->id . '\');">' .
                                        'approve Bukti' .
                                        '</button>'.
                                        '<button class="btn btn-danger btn-sm"' .
                                        ' onclick="tolakBukti(\'' . $data->id . '\');">' .
                                        'Tolak Bukti' .
                                        '</button>'.
                                        '</div>' .
                                        '</center>';
                                    }
                                    
                                    else{
                                        $btn ='Sudah ditolak oleh: <b>'.$data->app_bukti_by.'</b> mohon upload kembali bukti';
                                    }
                                }
                            }
                        
                            
                }

                else if(Auth::user()->unit==59){
                        
                            if($data->app_bukti==Null){
                                $btn ='<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<button class="btn btn-info btn-sm"' .
                            ' onclick="approveBuktiSpi(\'' . $data->id . '\');">' .
                            'approve Bukti' .
                            '</button>'.
                            '<button class="btn btn-danger btn-sm"' .
                            ' onclick="tolakBuktiSpi(\'' . $data->id . '\');">' .
                            'Tolak Bukti' .
                            '</button>'.
                            '</div>' .
                            '</center>';
                            }
                            else if($data->app_bukti==1){
                                $btn ='<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a href="' . url('kasbon/cetakBukti/' . $data->id) . '" class="btn btn-warning btn-sm" target="_blank">' .
                                'Cetak Bukti penerimaan' .
                                '</a>' .
                                '</div>' .
                                '</center>';
                            }
                            else{
                                $btn ='Sudah ditolak oleh: <b>'.$data->app_bukti_by.'</b> mohon upload kembali bukti';
                            }
                        
                    
                
                    
        }
               
                else{
                    if( $data->jumlah_acc==Null){
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Kasbon"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="kasbon/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteData(\'' . $data->id . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                    }
                    else{
                        if($data->app_bukti==Null){
                            $btn ='<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Form Bukti"' .
                        ' data-post-id="' . $data->id . '"' .
                        ' data-action-url="kasbon/formPengembalian"' .
                        ' data-bs-target="#form-modal">' .
                        'Form Bukti' .
                        '</button>' .
                        '</div>' .
                        '</center>';
                        }
                        else if($data->app_bukti==2){
                            $btn ='<center>' .
                            'Sudah DI acc SPI'.
                            '</center>';
                        }
                        else if($data->app_bukti==1){
                            $btn ='<center>' .
                                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                        '<a href="' . url('kasbon/cetakBukti/' . $data->id) . '" class="btn btn-warning btn-sm" target="_blank">' .
                                        'Cetak Bukti penerimaan' .
                                        '</a>' .
                                        '</div>' .
                                        '</center>';
                        }
                        else{
                            $btn ='Sudah ditolak oleh: <b>'.$data->app_bukti_by.'</b> mohon upload kembali bukti'.
                            '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<button class="btn btn-info btn-sm"' .
                            ' data-bs-toggle="modal"' .
                            ' data-title="Form Bukti"' .
                            ' data-post-id="' . $data->id . '"' .
                            ' data-action-url="kasbon/formPengembalian"' .
                            ' data-bs-target="#form-modal">' .
                            'Form Bukti' .
                            '</button>' .
                            '</div>' .
                            '</center>';
                        }

                        
                    }
                }
               
                return $btn;
            })
            ->rawColumns(['image','btn','keterangan'])
            ->make(true);
            
    }

    protected function uploadImage($id, $request)
    {
        if ($request->hasFile('image')) {
            if ($request->file('image')->isValid()) {
                $image = NULL;
                if ($request->file('image')->isValid()) {
                    $file       = $request->file('image');
                    $filename   = 'kasbon-'. $id .'.'. $file->getClientOriginalExtension();
                    $image      = $filename;
                    $path       = public_path('storage/kasbon'); 
                    $file->move($path, $filename);
                }

                Kasbon::where('id', '=', $id)->update([
                    'bukti_nota' =>  $image,
                ]);
            }
        }
    }
    public function cetakBonSementara($id)
    {
       
        $data = Kasbon::where('id', $id)   
        ->first();
      

       

        $title = 'Cetak Bon Sementara';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        // Set header HTTP
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $mpdf->setTitle($title);
        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'A5';

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->Image(public_path('storage/image/kop_atas.jpg'), 10, 0, 200, 25);
        $mpdf->WriteHTML(view('keuangan.kasbon.cetakBonSementara', [
            'data'          => $data,
          
        ]));
        

        $mpdf->Output();
    }

    public function cetakBukti($id)
    {
       
        $data = Kasbon::where('id', $id) 
        ->with('unit')  
        ->first();
      

       

        $title = 'Cetak Bon Sementara';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        // Set header HTTP
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $mpdf->setTitle($title);
        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'A5';

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->Image(public_path('storage/image/kop_atas.jpg'), 10, 0, 200, 20);
        $mpdf->WriteHTML(view('keuangan.kasbon.cetakBukti', [
            'data'          => $data,
          
        ]));
        

        $mpdf->Output();
    }

  

}
