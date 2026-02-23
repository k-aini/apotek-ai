<?php

namespace App\Http\Controllers;
use App\CustomClass\CodeGenerator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Crypt;
use App\Models\BarangUnit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ItDailyActivity;
use App\Models\User;
use App\Models\TTD_LAB;

use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class ItDailyController extends Controller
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
        if($user->unit == 1){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }

        $user = Auth::user();   
           
        return view('it.daily.index', [
            'url'           => url('/itdaily/insertData'),
            'unitname'      => Auth::user()->unit_name,
            'unit'          => Auth::user()->unit,
            'unitPilih'     => BarangUnit::all(),
            'validasi'      =>$validasi,
            
        ]);
    }

    public function formTrouble(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }

        return view('it.daily.form', [
            'url' => url('/itdaily/insertBaru'),
            'username'   => Auth::user()->username,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
        ]);
    }

    public function formGenerateQR(Request $request)
    {
        if (!$request->ajax()) { 
            return redirect('');
        }
        $pegawai = User::where('unit_name', '=', 'Laboratorium')->get();
        return view('it.daily.formgenerate', [
            'url'       => url('/itdaily/insertQR'),
            'pegawai'   => $pegawai,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = ItDailyActivity::where('id', $request->id)->first();
        return view('it.daily.formEdit', [
            'url'           => url('/itdaily/updateData'),
            'data'          => $data,
            'id'            =>$request->id,
            'unitid'     => Auth::user()->unit,
            'unitname'   => Auth::user()->unit_name,
            'username'   => Auth::user()->username,
            'user'          =>Auth::user()->name,
            'editdata'      => 1,
        ]);
    }

    public function insertQR(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'petugas'   => 'required',
                'ttd'       => 'image|mimes:jpg,jpeg,png',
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

            $check = TTD_LAB::where('name', $request->petugas)->first();
            if($check){
                $this->code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => 'MAAF PETUGAS SUDAH DIBUATKAN QR',
                        'code' => $this->code,
                    ),
                    'response' => $check,
                ], 200);
            }

            DB::beginTransaction();
            if ($request->hasFile('ttd')) {
                if ($request->file('ttd')->isValid()) {
                    $image = NULL;
                    $ran_id = rand(1, 40);
                    if ($request->file('ttd')->isValid()) {
                        $file       = $request->file('ttd');
                        $filename   = 'TTD-' . $ran_id . '.' . $file->getClientOriginalExtension();
                        $image      = $filename;
                        $path       = public_path('storage/itDaily/lab'); 
                        $file->move($path, $filename);
                    }

                    $f_barcode = $this->generateQRCode($ran_id);
                    if($f_barcode){
                        $this->response = TTD_LAB::create([
                            'name'      => $request->petugas,
                            'ran_id'    => $ran_id,
                            'QR'        => $f_barcode,
                            'ttd'       => $image,
                        ]);
                    }
                }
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

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'estimasi'      => 'required',
               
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
            if($request->aset_id==Null){
                $unit_id=$request->unit_id2;
                $ruangan=7;
            }
            else{
                $unit_id=$request->unit_id;
                $ruangan=$request->ruangan_id;
            }
            $tgl1 = $request->tgl;

            $parts = explode('-', $tgl1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);

            if ($request->id) {
                
                ItDailyActivity::where('id', $request->id)->update([
                    'barang_id'                 =>$request->aset_id,
                    'nama_barang'               => $request->barang_nama,
                    'SN'                        => $request->barang_sn,
                    'unit_id'                   => $unit_id,
                    'ruangan_id'                => $ruangan,
                    'ket_trouble'               => $request->ket_trouble,
                    'tindakan'                  => $request->tindakan,
                    'estimasi'                  => $request->estimasi,
                    'tanggal'                   => $tgl,
                    'faktor_id'                 => $request->faktor_id,
                    'image'                     => $request->gambar,
                    'created_by'                => Auth::user()->name,
                    'tindakan_by'               => Auth::user()->name,
                    
                ]);
                $this->message = "Data berhasil diubah";
            } else {

                $this->response = ItDailyActivity::create([
                    'jenis'                     => $request->jenis,
                    'activity'                  => $request->nama,
                    'barang_id'                 =>$request->aset_id,
                    'nama_barang'               => $request->barang_nama,
                    'SN'                        => $request->barang_sn,
                    'unit_id'                   => $unit_id,
                    'ruangan_id'                => $request->ruangan_id,
                    'ket_trouble'               => $request->ket_trouble,
                    'tindakan'                  => $request->tindakan,
                    'estimasi'                  => $request->estimasi,
                    'tanggal'                   => $tgl,
                    'faktor_id'                 => $request->faktor_id,
                    'image'                     => $request->gambar,
                    'created_by'                => Auth::user()->name,
                    'tindakan_by'               => Auth::user()->name,
                    
                ]);
                $this->uploadImage($this->response->id, $request);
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

    public function insertBaru(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'jenis'                 => 'required',
                'nama'                  => 'required',
                'tgl'                   => 'required',
                'estimasi'              => 'required',
                // 'image'                 =>'image|file|max:400', 
               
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
            
            if($request->aset_id==Null){
                $unit_id=1;
                $ruangan=7;
            }
            else{
                $unit_id=$request->unit_id;
                $ruangan=$request->ruangan_id;
            }

            $tgl1 = $request->tgl;

            $parts = explode('-', $tgl1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);

            $this->response = ItDailyActivity::create([
                'jenis'                     => $request->jenis,
                'activity'                  => $request->nama,
                'unit_id'                   => $unit_id,
                'ruangan_id'                => $ruangan,
                'SN'                        => $request->barang_sn,
                'estimasi'                  => $request->estimasi,
                'tanggal'                   => $tgl,
                'image'                     => $request->gambar,
                'approval'                  => 0,
                'created_by'                => Auth::user()->name,
                'tindakan_by'               => Auth::user()->name,
            ]);
            $this->response->barang_id = $this->response->id;
            $this->response->save();
            $this->uploadImage($this->response->id, $request);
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

    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                'jenis_trouble'     => 'required',
                'ket_trouble'       => 'required',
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
            
            $tglTrouble1 = $request->tgl;
            $parts = explode('-', $tglTrouble1);

            if (count($parts) === 3) {
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-d-m', $formattedTgl);
                if ($tgl !== false) {
                    $tglTrouble = $tgl->format('Y-m-d');
                } else {
                    $tglTrouble = $request->tgl; 
                }
            } else {
                $tglTrouble = $request->tgl;
            }

            $updatedData = [
                'nama_barang'   => $request->jenis_trouble,
                'unit_id'       => 1,
                'ruangan_id'    => 130,
                'ket_trouble'   => $request->ket_trouble,
                //'tindakan'      => $request->tindakan,
                'estimasi'      => $request->estimasi,
                'tanggal'       => $tglTrouble,
                'jenis_trouble' => $request->jenis_trouble,
                'image'         => $request->gambar,
                'created_by'    => Auth::user()->name,
                //'tindakan_by'   => Auth::user()->name,
            ];

            ItDailyActivity::where('id', $request->id)->update($updatedData);
            
            $this->response = ItDailyActivity::find($request->id);
            $this->response->barang_id = $request->id;
            $this->response->save();
            
            $this->uploadImage($request->id, $request);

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


    public function batalApprove(Request $request)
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
            $this->response = ItDailyActivity::where('id', $request->id)
                ->update([
                    'approval'              => 3,
                    'approval_at'           => date('Y-m-d H:i:s'),
                    'approval_by'           => Auth::user()->name,
                    'alasan_tolak'          => $request->alasan_tolak,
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
   

    public function approvedata(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id'                => 'required',
                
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
            $this->response = ItDailyActivity::where('id', $request->id)
                ->update([
                    'approval'              => 1,
                    'approval_by'           => Auth::user()->name,
                    'approval_at'           => date('Y-m-d H:i:s'),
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
        $user    = Auth::user();
        $oneMonthAgo = Carbon::now()->subMonth();
       if ($user->unit==1){
        $table = ItDailyActivity::with(['DetailBarang','unit']);
       }
       else{
        $table = ItDailyActivity::with(['DetailBarang','unit'])
                            ->where('unit_id',$user->unit);
       }
           
       
        
        return DataTables::of($table)
        ->addColumn('jenis', function ($data) {
            
            if ($data->jenis == 1) {
                $jenis = 'Aset';
            } 

            else {
                $jenis = 'Non Aset';
            }
            return $jenis;
        })

        ->addColumn('image', function ($data) {
            $url = !empty($data->image) ? asset("storage/itDaily/$data->image") : asset("storage/image/image-14.png");
            $image = '<a href="#" data-bs-toggle="modal" data-title="View Gambar" data-post-id="' . $data->id . '" data-action-url="itdaily/formGambar" data-bs-target="#form-modal">';
            $image .= '<img src="' . $url . '" border="0" width="40" class="img-rounded" align="center" />';
            $image .= '</a>';
            return $image;
        })
            ->addColumn('keterangan', function ($data) {
            
                if ($data->approval == 0) {
                    $keterangan = '<center>' .
                        '<td>pengerjaan</td>' .
                        '</center>';
                } 
    
                else {
                    $keterangan = '<center><td> Selesai</td></center>';
                }
                return $keterangan;
            })
            

            ->addColumn('btn', function ($data) 
                {
                    $user    = Auth::user();
                    if($user->group_id == 1 ||$user->group_id == 8 ) 
                        {                 
                            if($data->approval==0)
                            { 
                                $btn = '<center>'.
                                                // '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                                // '<a style="color:white;"' .
                                                // ' data-bs-toggle="modal"' .
                                                // ' data-title="Edit Data"' .
                                                // ' data-post-id="' . $data->id . '"' .
                                                // ' data-action-url="itdaily/formEdit"' .
                                                // ' data-bs-target="#form-modal" class="btn btn-sm btn-success"> Edit</a>'.
                                                // '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                                '<button class="btn btn-danger btn-sm"' .
                                                ' onclick="deleteData(\'' . $data->id . '\');">' .
                                                'Hapus' .
                                                '</button>' .
                                                '</div></center> <br/>' .
                                                '<center>' .
                                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                                '<a onclick="approvedata(\'' . $data->id . '\');" class="btn btn-sm btn-success" title="Approve K Admin"><center><i class="icofont icofont-verification-check">Selesai</i></center></a>'.
                
                                                '</center>';
                                        
                            }
                            else {
                                $btn='Selesai';
                            }
                        }
                              
                        return $btn;
                })

            ->rawColumns(['btn','keterangan','jenis','image'])
            ->make(true);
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
            $this->response = ItDailyActivity::where('id', '=', $request->id)->delete();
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


    protected function uploadImage($id, $request)
    {
        if ($request->hasFile('image')) {
            if ($request->file('image')->isValid()) {
                $image = NULL;
                if ($request->file('image')->isValid()) {
                    $file       = $request->file('image');
                    $filename   = 'daily-'. $id .'.'. $file->getClientOriginalExtension();
                    $image      = $filename;
                    $path       = public_path('storage/itDaily'); 
                    $file->move($path, $filename);
                }

                ItDailyActivity::where('id', '=', $id)->update([
                    'image' =>  $image,
                ]);
            }
        }
    }

    protected function generateQRCode($ran_id)
    {
        $filename  = 'QR-'.$ran_id.'.svg';
        $path      = public_path('storage/itDaily/lab/'.$filename);

        // $url = url('hasilradiologi/' . Crypt::encrypt($ran_id));
        $url = url('QRATLM/' . $ran_id);
        $qr = QrCode::format('svg')
            ->color(0, 0, 0)
            ->size(200)
            ->eye('square')
            ->style('square')
            ->generate($url, $path);
        
        return $filename;
    }

    

  
}
