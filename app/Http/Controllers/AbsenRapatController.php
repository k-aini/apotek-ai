<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\Rapat;
use App\Models\User;
use App\Models\RapatPeserta;


use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class AbsenRapatController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $res_code = 200;
    protected $response = array();

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        
        return view('rapat.absensi.index', [
            
        ]);
    }

    public function show(Request $request) 
    {
        
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = RapatPeserta::where('id', $request->id)->first();
        return view('rapat.absensi.show', [
            'url'           => url('/absen/insertData'),
            'data'          => $data,
            'editdata'      => 1,
        ]);
    }

    public function show_keluar(Request $request) 
    {
        
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = RapatPeserta::where('id', $request->id)->first();
        return view('rapat.absensi.show_keluar', [
            'url'           => url('/absen/insertDataKeluar'),
            'data'          => $data,
            'editdata'      => 1,
        ]);
    }

    public function formIzin(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = RapatPeserta::where('id', $request->id)->first();
        return view('rapat.absensi.izin', [
            'url'           => url('/absen/updateIzin'),
            'data'          => $data,
            'editdata'      => 1,
        ]);
    }

    public function updateIzin(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'id' => 'required',
                'keterangan' => 'required',
                //'image' => 'image|file|max:10000',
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
            RapatPeserta::where('id', '=', $request->id)->update([
                'izinkan' => 0,
                'keterangan' => $request->keterangan,
                'updated_by' => auth::user()->name,
            ]);

            // Insert / Upload image
            $this->uploadImage($request->id, $request);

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

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'param' => 'required',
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
            $rapat = RapatPeserta::whereRaw("(  (LOWER(CONVERT(VARCHAR(32), HashBytes('MD5', id_booking), 2)) = '$request->param') )")->first();
            $cek= Rapat::whereRaw("(  (LOWER(CONVERT(VARCHAR(32), HashBytes('MD5', id_booking), 2)) = '$request->param') )")->first();
            
            if(!$rapat){
                throw new Exception("ID Rapat Tidak Ditemukan!");
            }
            $this->response = $rapat;
                $jamMulai = $cek->jam_mulai;
                $jamMasuk = DB::raw("convert(nvarchar, getdate(), 108)");

                if ($jamMasuk < $jamMulai) {
                    
                    $telat = 0;
                } else {
                    $telat = 1;
                }
            RapatPeserta::where('id_booking', '=', $rapat->id_booking)
            ->where('id_user',Auth::user()->id)
            ->update([
                'absen_masuk'   => DB::raw("convert(nvarchar, getdate(), 108)"),
                'telat'         => $telat,
                'updated_by'    => Auth::user()->name,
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

    public function absenkan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'id' => 'required',
                'id2' => 'required',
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
            DB::enableQueryLog();

            $rapat = RapatPeserta::where('id_booking', '=', $request->id2)
                ->where('id', $request->id)
                ->update([
                    'absen_masuk'   => DB::raw("convert(nvarchar, getdate(), 108)"),
                    'telat'         => 0,
                    'updated_by'    => Auth::user()->name,
                ]);
      
            
            $this->response = $rapat;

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

    public function insertDataKeluar(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'param' => 'required',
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
            $rapat = RapatPeserta::whereRaw("(  (LOWER(CONVERT(VARCHAR(32), HashBytes('MD5', id_booking), 2)) = '$request->param') )")->first();
            if(!$rapat){
                throw new Exception("ID Rapat Tidak Ditemukan!");
            }
            $this->response = $rapat;
            RapatPeserta::where('id_booking', '=', $rapat->id_booking)
            ->where('id_user',Auth::user()->id)
            ->update([
                'absen_keluar' => DB::raw("convert(nvarchar, getdate(), 108)"),
                'updated_by' => Auth::user()->name,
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user    = Auth::user();
        if (($user->group_id == 1 || $user->group_id == 9)){
            $data = DB::table('absensi_detail')
            ->select('absensi_detail.*','absensi_detail.telat as terlambat', 'ruangan.nama as ruanganNama', 'rapat_jenis.nama AS jenisRapat','rapat.tgl','rapat.pic','rapat.jam_mulai','rapat.jam_selesai','users.name','rapat.pembicara')
            ->join('rapat', 'absensi_detail.id_booking', '=', 'rapat.id_booking')
            ->join('ruangan', 'rapat.id_ruangan', '=', 'ruangan.id')
            ->join('rapat_jenis', 'rapat.jenis_rapat', '=', 'rapat_jenis.id')
            ->join('users', 'absensi_detail.id_user', '=', 'users.id')
            ->whereMonth('rapat.tgl', '=', date('m'))
            ->get();
        }
        else{
            $data = DB::table('absensi_detail')
            ->select('absensi_detail.*','absensi_detail.telat as terlambat', 'ruangan.nama as ruanganNama', 'rapat_jenis.nama AS jenisRapat','rapat.tgl','rapat.pic','rapat.jam_mulai','rapat.jam_selesai','users.name','rapat.pembicara')
            ->join('rapat', 'absensi_detail.id_booking', '=', 'rapat.id_booking')
            ->join('ruangan', 'rapat.id_ruangan', '=', 'ruangan.id')
            ->join('rapat_jenis', 'rapat.jenis_rapat', '=', 'rapat_jenis.id')
            ->join('users', 'absensi_detail.id_user', '=', 'users.id')
            ->where('absensi_detail.id_user', '=', $user->id)
            ->whereMonth('rapat.tgl', '=', date('m'))
            ->get();
        }
       
        return DataTables::of($data) 
        
        ->addColumn('btn', function ($data) {
            $user    = Auth::user();
            $btn = '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">';
            if (($user->group_id == 1 || $user->group_id == 9)){
                
                $btn .= '<a  style="color:white;"' .
                ' data-bs-toggle="modal"' .
                ' data-title="Masuk"' .
                ' data-post-id="' . $data->id . '"' .
                ' data-action-url="absen/show"' .
                ' data-bs-target="#form-modal" class="btn btn-sm btn-primary"><i class="icofont icofont-sign-in"></i> Masuk</a>';
                    if($data->terlambat!= null){
                        $btn .='';
                    }
                    else{
                        
                        $btn .= '<a  style="color:white;"' .
                        ' data-title="Masuk"' .
                        ' data-action-url="absenkan"' .
                        ' onclick="absenkan(\'' . $data->id . '\', \'' . $data->id_booking . '\');"   ' . 
                        ' class="btn btn-sm btn-success"><i class="icofont icofont-pencil"></i> Absenkan</a>';
                    }
               
        
                // $btn .= '
                // <button class="btn btn-sm btn-success" ' .
                //     ' onclick="absenkan(\'' . $data->id . '\');">' .
                //     '<i class="icofont icofont-pencil"></i>'.
                //     'Absenkan' .
                //     '</button>' .
                $btn .= '<a  style="color:white;"' .
                ' data-bs-toggle="modal"' .
                ' data-title="izin"' .
                ' data-post-id="' . $data->id . '"' .
                ' data-action-url="absen/formIzin"' .
                ' data-bs-target="#form-modal" class="btn btn-sm btn-warning"><i class="icofont icofont-edit"></i> izin</a>';
            } else{
                $btn .= '<a  style="color:white;"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Masuk"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="absen/show"' .
                    ' data-bs-target="#form-modal" class="btn btn-sm btn-primary"><i class="icofont icofont-sign-in"></i> Masuk</a>';
                    $btn .= '<a  style="color:white;"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="izin"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="absen/formIzin"' .
                    ' data-bs-target="#form-modal" class="btn btn-sm btn-warning"><i class="icofont icofont-edit"></i> izin</a>';
            }
                    
                    if ($data->pembicara != null){
                        $btn .= '<a  style="color:white;"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Hasil Rapat"' .
                        ' data-post-id="' . $data->id_booking . '"' .
                        ' data-action-url="absen/formHasil"' .
                        ' data-bs-target="#form-modal" class="btn btn-sm btn-info"><i class="icofont icofont-eye"></i> Notulen</a>';
                    }
                    else{
                        $btn .='';
                    }
            
            return $btn;
        })
        ->rawColumns([ 'btn'])
        ->make(true);
            
    }

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }


        $data =  Rapat::whereHas('booking', function ($query) {
                        $query->where('approval', 0);
                    })
                    ->with(['jenisrapat', 'ruangrapat', 'booking'])
                    ->get();

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->id . '\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i></center></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
       
        //dd($request->booking_id);
        $table = RapatPeserta::select([
            '*',
        ])
        ->where('id_booking', $request->booking_id)
        ->with(['group','user']);
        //dd($table->toSql());
        return DataTables::of($table)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-danger btn-sm btn-delete-detail">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function submitPeserta(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'peserta_rapat' => 'required|string',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->res_code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], 200);
            }
            
            DB::beginTransaction();
            
            $user   = user::where('id', $request->peserta_rapat)->first();
            $group  = Groups::where('id', $user->group_id)->first();
            
               
                $this->response = RapatPeserta::create([
                    'id_booking'            => $request->booking_id,
                    'id_user'               => $request->peserta_rapat,
                    'nama'                  => $user->name,
                    'id_group'              => $user->group_id,
                    'group_nama'            => $group->name,
                    'created_by'            => auth::user()->name,
                ]);
                $this->message = "Data berhasil disimpan";
            

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
            
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], 200);
    }

    public function deletePeserta(Request $request)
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
                $this->res_code = 201;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], 200);
            }
            DB::beginTransaction();
            $this->response = RapatPeserta::where('id', '=', $request->id)->delete();
            $this->message = "Data berhasil dihapus";
            
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 201;
            
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], 200);
    }

    protected function uploadImage($id, $request)
    {
        if ($request->hasFile('image')) {
            if ($request->file('image')->isValid()) {

                // $avatar = storage_path('izin');
                // if (!File::exists($avatar)) File::makeDirectory($avatar, 0777, true);

                // $file = $request->file('image');
                // $image = 'izin-' . $id . '.' . $file->getClientOriginalExtension();

                // array_map('unlink', glob($avatar . "/image-$id*"));

                // // $file->move($avatar, $image);
                // $file->storeAs('public/izin', $image);

                $image = NULL;
                if ($request->file('image')->isValid()) {
                    $file       = $request->file('image');
                    $filename   = 'izin-'. $id .'.'. $file->getClientOriginalExtension();
                    $image      = $filename;
                    $path       = public_path('storage/izin'); 
                    $file->move($path, $filename);
                }

                RapatPeserta::where('id', '=', $id)->update([
                    //'image' => $avatar . "/" . $image,
                    'suket' =>  $image,
                ]);
            }
        }
    }
}
