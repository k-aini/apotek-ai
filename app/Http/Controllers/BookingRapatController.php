<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\CustomClass\CodeGenerator; 
use Twilio\Rest\Client;
use App\Models\Rapat;
use App\Models\User;
use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Models\RapatPeserta;
use App\Models\RapatJenis;
use App\Models\BookingRapat;
use App\Models\Manager;
use Carbon\Carbon;
use App\Models\Groups;
use Exception;
use Yajra\DataTables\DataTables;
use Mpdf\Mpdf;

class BookingRapatController extends Controller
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
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)->first();

        if ($group->id == 1 || $group->id == 9) {
            $validasi = 1;
        } else {
            $validasi = 0;
        }

        return view('rapat.booking.index', [
            'validasi'  => $validasi,
        ]);
    }

    public function absensi($id_booking)
    {
        $data = Rapat::select([
            'id', 'id_booking', 'id_ruangan', 'jenis_rapat', 'tgl', 'jam_mulai', 'jam_selesai', 'pic', 'pembicara', 'tema', 'aktif', 'created_by'
        ])
        ->where('id_booking', $id_booking)
        ->first();

        return view('rapat.booking.absen', [
            'url'           => url('/bookingrapat/updateabsen'),
            'absensi'       => $data,
            'id_booking'    => $id_booking,
            // 'qr'         => $this->generateQr($id_booking),
            'qr'            => $this->generateQrWithoutLogin($id_booking),
        ]);
    }

    public function printQrUndangan($id)
    {
        $data = RapatPeserta::with(['rapat'])->where('id', $id)->first();

        return view('rapat.booking.absen', [
            'url'           => url('/bookingrapat/updateabsenLuar'),
            'absensi'       => $data,
            'id_booking'    =>$id,
            'qr'            => $this->generateQrLuar($id),
        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('rapat.booking.form', [
            'url'           => url('/bookingrapat/insertData'),
            'jenis_rapat'   => RapatJenis::select(['id', 'nama'])->get(),
            'ruangan'       => Ruangan::select(['id', 'unit_id', 'nama'])->get(),
            'user'          => Auth::user()->name,
            'editdata'      => 0,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = Rapat::select([
            'id', 'id_booking', 'id_ruangan', 'jenis_rapat', 'tgl', 'jam_mulai', 'jam_selesai', 'pic', 'pembicara', 'tema', 'aktif', 'created_by'
        ])->where('id', $request->id)->first();
        
        return view('rapat.booking.form', [
            'url'           => url('/bookingrapat/updateData'),
            'data'          => $data,
            'jenis_rapat'   => RapatJenis::select(['id', 'nama'])->get(),
            'ruangan'       => Ruangan::select(['id', 'unit_id', 'nama'])->get(),
            'user'          => Auth::user()->name,
            'editdata'      => 1,
        ]);
    }

    public function formPeserta(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = Rapat::select([
            'id', 'id_booking', 'id_ruangan', 'jenis_rapat', 'tgl', 'jam_mulai', 'jam_selesai', 'pic', 'pembicara', 'tema', 'aktif', 'created_by'
        ])->where('id_booking', $request->id)->first();
        
        return view('rapat.booking.form_peserta', [
            'url'           => url('/bookingrapat/submitPeserta'),
            'data'          => $data,
            'jenis_rapat'   => RapatJenis::select(['id', 'nama'])->get(),
            'peserta'       => User::select(['id', 'name', 'username', 'group_id', 'pegawai_id', 'unit', 'unit_name'])->where('is_active', 1)->get(),
            'editdata'      => 1,
        ]);
    }

    public function formUndangan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = Rapat::where('id_booking', $request->id)->first();
        $ruangan = Ruangan::select(['id', 'unit_id', 'nama'])->where('id', $data->id_ruangan)->first();
        
        return view('rapat.booking.undangan', [
            'url'           => url('/bookingrapat/submitUndangan'),
            'data'          => $data,
            'ruangan'       => $ruangan->nama,
            'id'            => $request->id,
            'jenis_rapat'   => RapatJenis::select(['id', 'nama'])->get(),
            'peserta'       => User::select(['id', 'name', 'username', 'group_id', 'pegawai_id', 'unit', 'unit_name'])->where('is_active', 1)->get(),
            'editdata'      => 1,
        ]);
    }

    public function formUndanganpdf(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = Rapat::where('id_booking', $request->id)->first();
        $ruangan = Ruangan::select(['id', 'unit_id', 'nama'])->where('id', $data->id_ruangan)->first();
        
        return view('rapat.booking.undanganpdf', [
            'url'           => url('/bookingrapat/submitUndanganpdf'),
            'data'          => $data,
            'ruangan'       => $ruangan->nama,
            'id'            => $request->id,
            'jenis_rapat'   => RapatJenis::select(['id', 'nama'])->get(),
            'peserta'       => User::select(['id', 'name', 'username', 'group_id', 'pegawai_id', 'unit', 'unit_name'])->where('is_active', 1)->get(),
            'editdata'      => 1,
            'direktur'      => Manager::where('manager','Direktur')->where('is_active', 1)->first(),
        ]);
    }

    public function formValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = BookingRapat::where('approval', '=', 0)->get();

        return view('rapat.booking.validasi', [
            'url' => url('/bookingrapat/validasiData'),
            'data' => $data,
        ]);
    }

    public function formPembatalan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = Rapat::where('aktif', '=', 1)->get();

        return view('rapat.booking.pembatalan', [
            'url' => url('/bookingrapat/batalData'),
            'data' => $data,
        ]);
    }

    public function formPermohonanIzin(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = RapatPeserta::where('id_booking', $request->id)->first();

        return view('rapat.booking.izin_peserta', [
            'url'           => url('/bookingrapat/submitIzin'),
            'data'          => $data,
            'id_booking'    =>$request->id,
        ]);
    }

    public function formUndanganLuar(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = RapatPeserta::where('id_booking', $request->id)->first();

        return view('rapat.booking.undanganLuar', [
            'url'           => url('/bookingrapat/cetakUndanganLuar'),
            'data'          => $data,
            'id_booking'    =>$request->id,
        ]);
    }  

    public function formNote(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = Rapat::where('id_booking', $request->id)->first();
        
        return view('rapat.booking.form_notulen', [
            'url'           => url('/bookingrapat/submitNotulen'),
            'data'          => $data,
            'editdata'      => 1,
        ]);
    }

    public function formHasil(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = Rapat::where('id_booking', $request->id)->first();
        
        return view('rapat.booking.hasil_rapat', [
            'url'   => url('/bookingrapat/downloadRingkasanRapat'),
            'data'  => $data,
        ]);
    }

    public function alasanReschedule(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = BookingRapat::where('id_booking', $request->id)->first();
        
        return view('rapat.booking.alasan_resche', [
            'data'  => $data,
        ]);
    }

    public function show(Request $request) 
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = Rapat::where('id_booking', $request->id)->first();

        return view('rapat.booking.show', [
            'url'       => url('/bookingrapat/insertUndangan'),
            'data'      => $data,
            'editdata'  => 1,
        ]);
    }

    public function insertData(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $validator = Validator::make($request->all(), [
            'jenis_rapat'   => 'required',
            'tgl_rencana'   => 'required',
            'jam_mulai'     => 'required',
            'jam_selesai'   => 'required',
            'pic'           => 'required',
            'id_ruangan'    => 'required',
            'tema'          => 'required',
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

        try {
            DB::beginTransaction();

            $tgl1 = $request->tgl_rencana;
            
            $parts = explode('-', $tgl1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);

            $cekbooking = BookingRapat::where('tgl', '=', $tgl)
                ->where('approval', '=', 1)
                ->where('id_ruangan', '=', $request->id_ruangan)
                ->where(function ($query) use ($request) {
                    $query->where(function ($subquery) use ($request) {
                        $subquery->whereTime('jam_mulai', '<', $request->jam_selesai)
                            ->whereTime('jam_selesai', '>', $request->jam_mulai);
                    })->orWhere(function ($subquery) use ($request) {
                        $subquery->whereTime('jam_mulai', '>=', $request->jam_mulai)
                            ->whereTime('jam_mulai', '<', $request->jam_selesai);
                    });
                })
                ->exists();

            if ($cekbooking) {
                // Jika jadwal beririsan, kirim respon gagal
                $this->code = 202;
                $this->message = 'Ruangan sudah terisi. Silakan pilih jadwal lain.';
                return response()->json([
                    'metadata' => [
                        'message' => $this->message,
                        'code' => $this->code,
                    ],
                    'response' => null,
                ], $this->code);
            }

            $user = Auth::user();
            $this->response = BookingRapat::create([
                'id_booking'    => $request->booking_id,
                'id_ruangan'    => $request->id_ruangan,
                'tgl'           => $tgl,
                'jam_mulai'     => $request->jam_mulai,
                'jam_selesai'   => $request->jam_selesai,
                'created_by'    => $user->name,
            ]);

            $this->response = Rapat::create([
                'jenis_rapat'   => $request->jenis_rapat,
                'id_booking'    => $request->booking_id,
                'id_ruangan'    => $request->id_ruangan,
                'tgl'           => $tgl,
                'jam_mulai'     => $request->jam_mulai,
                'jam_selesai'   => $request->jam_selesai,
                'pic'           => $request->pic,
                'created_by'    => $user->name,
                'tema'          => $request->tema,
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

    public function insertUndangan(Request $request)
    {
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

        try {
            DB::beginTransaction();
            
            $rapat = RapatPeserta::whereRaw("(  (LOWER(CONVERT(VARCHAR(32), HashBytes('MD5', id_user), 2)) = '$request->param') )")->first();
            $cek= Rapat::where('id_booking', $rapat->id_booking)->first();
            
            if(!$rapat){
                throw new Exception("ID Peserta Tidak Ditemukan!");
            }

            $this->response = $rapat;
            $jamMulai = $cek->jam_mulai;
            $jamMasuk = DB::raw("convert(nvarchar, getdate(), 108)");

            if ($jamMasuk > $jamMulai) {
                $telat = 1;
            } else {
                $telat = 0;
            }

            RapatPeserta::where('id_booking', '=', $rapat->id_booking)
            ->where('id_user',$rapat->id_user)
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

    public function updateData(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $validator = Validator::make($request->all(), [
            'jenis_rapat'   => 'required',
            'tgl_rencana'   => 'required',
            'jam_mulai'     => 'required',
            'jam_selesai'   => 'required',
            'pic'           => 'required',
            'id_ruangan'    => 'required',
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

        try {
            DB::beginTransaction();

            $tgl_booking = $request->tgl_rencana;
            $parts = explode('-', $tgl_booking);
            
            if (count($parts) === 3) {
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                
                if ($tgl !== false) {
                } else {
                    $tgl = $request->tgl_rencana;
                }
            } else {
                $tgl = $request->tgl_rencana;
            }

            $user = Auth::user();

            $this->response = BookingRapat::where('id_booking', '=', $request->booking_id)->update([
                'id_booking'    => $request->booking_id,
                'id_ruangan'    => $request->id_ruangan,
                'tgl'           => $tgl,
                'jam_mulai'     => $request->jam_mulai,
                'jam_selesai'   => $request->jam_selesai,
                'approval'      => 0,
                'updated_by'    => $user->name,
            ]);

            $this->response = Rapat::where('id_booking', '=', $request->booking_id)->update([
                'jenis_rapat'   => $request->jenis_rapat,
                'id_booking'    => $request->booking_id,
                'id_ruangan'    => $request->id_ruangan,
                'tgl'           => $tgl,
                'jam_mulai'     => $request->jam_mulai,
                'jam_selesai'   => $request->jam_selesai,
                'pic'           => $request->pic,
                'updated_by'    => $user->name,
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

    public function deleteData(Request $request)
    {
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
        
        try {
            DB::beginTransaction();

            $this->response = BookingRapat::where('id_booking', '=', $request->id)->delete();
            $this->response = Rapat::where('id', '=', $request->id)->delete();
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

        try {
            DB::beginTransaction();

            $user = Auth::user();

            $this->response = BookingRapat::where('id', '=', $request->id)->update([
                'approval'      => 1,
                'approval_by'   => $user->name,
                'approval_at'   => Carbon::now(),
                'updated_by'    => $user->username,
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

    public function tolakValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'ket' => 'required',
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

        try {
            DB::beginTransaction();

            $user = Auth::user();

            $this->response = BookingRapat::where('id', '=', $request->id)->update([
                'approval'      => 2,
                'alasan'        => $request->ket,
                'approval_by'   => $user->name,
                'approval_at'   => Carbon::now(),
                'updated_by'    => $user->username,
            ]);

            $this->message = "Data berhasil diTolak";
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

    public function pembatalanData(Request $request)
    {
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
        
        try {
            DB::beginTransaction();

            $user = Auth::user();
   
            $this->response = BookingRapat::where('id', '=', $request->id)->update([
                'approval'      => 0,
                'approval_by'   => $user->name,
                'approval_at'   => Carbon::now(),
                'updated_by'    => $user->username,
            ]);

            $this->message = "Data berhasil dibatalkan";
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

    public function validasiIzin(Request $request)
    {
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

        try {
            DB::beginTransaction();

            $user = Auth::user();

            $this->response = RapatPeserta::where('id', '=', $request->id)->update([
                'izinkan'       => 1,
                'izinkan_by'    => $user->name,
                'izinkan_at'    => Carbon::now(),
                'updated_by'    => $user->username,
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

    public function tolakIzin(Request $request)
    {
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

        try {
            DB::beginTransaction();

            $user = Auth::user();

            $this->response = RapatPeserta::where('id', '=', $request->id)->update([
                'izinkan'       => 2,
                'alasan'        =>$request->ket,
                'izinkan_by'    => $user->name,
                'izinkan_at'    => Carbon::now(),
                'updated_by'    => $user->username,
            ]);

            $this->message = "Data berhasil di tolak";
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

    public function belum_absen(Request $request)
    {
        $absensi = RapatPeserta::where('id_booking', $request->content)->whereNull('absen_masuk')->get();
        
        return view('rapat.booking.belum_absen', [
            'absensi' => $absensi
        ]);
    }

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $user = Auth::user();
        
        if (($user->group_id == 1 || $user->group_id == 9)){
            $data = Rapat::select(
                ['id', 'id_booking', 'id_ruangan', 'jenis_rapat', 'tgl', 'jam_mulai', 'jam_selesai', 'pic', 'pembicara', 'tema', 'aktif', 'created_by']
            )
            ->with(['jenisrapat:id,nama', 'ruangrapat:id,unit_id,nama', 'booking:id,approval,id_booking'])
            ->where('aktif', 1)
            ->get();
        } else {
            $data = Rapat::select(
                'id', 'id_booking', 'id_ruangan', 'jenis_rapat', 'tgl', 'jam_mulai', 'jam_selesai', 'pic', 'pembicara', 'tema', 'aktif', 'created_by'
            )
            ->with(['jenisrapat:id,nama', 'ruangrapat:id,unit_id,nama', 'booking:id,approval,id_booking'])
            ->where('aktif', 1)
            ->where('created_by', $user->name)
            ->get();
        }
        
        return DataTables::of($data)
            ->addColumn('status', function ($data) {
                if ($data->booking->approval == 0) {
                    $status = '<center>' . '<td> Belum di ACC Sekretariat </td>' . '</center>';
                } else if ($data->booking->approval == 1) {
                    $status = '<center>' . '<td> Sudah ACC </td>' . '</center>';
                } else if ($data->booking->approval == 2) {
                    $status = '<center>' . '<td> Tolak </td>' . '</center>';
                } else {
                    $status = '<center><td></td></center>';
                }
                return $status;
            })
            ->addColumn('btn', function ($data) {
                $btn = '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">';
                if ($data->booking->approval == 0) {
                    $btn .= '<a style="color:white;"' .
                        ' data-bs-toggle="modal"' . 
                        ' data-title="Edit Data"' .
                        ' data-post-id="' . $data->id . '"' .
                        ' data-action-url="bookingrapat/formEdit"' .
                        ' data-bs-target="#form-modal" class="btn btn-sm btn-success"><i class="icofont icofont-edit"></i> Edit</a>';
                    $btn .= '<a onclick="deleteData(\'' . $data->id . '\');" class="btn btn-sm btn-danger"><i class="icofont icofont-trash"></i> Delete</a>';
                } else if ($data->booking->approval == 2) {
                    $btn .= '<a style="color:white;"' .
                        ' data-bs-toggle="modal"' . 
                        ' data-title="Reschedule jadwal"' .
                        ' data-post-id="' . $data->id_booking . '"' .
                        ' data-action-url="bookingrapat/alasanReschedule"' .
                        ' data-bs-target="#form-modal" class="btn btn-sm btn-warning"><i class="icofont icofont-eye"></i> Alasan</a>';
                    $btn .= '<a style="color:white;"' .
                        ' data-bs-toggle="modal"' . 
                        ' data-title="Reschedule jadwal"' .
                        ' data-post-id="' . $data->id . '"' .
                        ' data-action-url="bookingrapat/formEdit"' .
                        ' data-bs-target="#form-modal" class="btn btn-sm btn-primary"><i class="icofont icofont-edit"></i> Reschedule</a>';       
                } else if ($data->booking->approval == 1) {
                    $btn .= '<div class="btn-group btn-group-sm" role="group">';
                    $btn .= '<button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Absen</button>';
                    $btn .= '<div class="dropdown-menu">';
                    $btn .= '<a class="dropdown-item" href="' . url('bookingrapat/absensi/' . $data->id_booking) . '" target="_blank">Masuk</a>';
                    // $btn .= '<a  style="color:black;"' .
                    //         ' data-bs-toggle="modal"' .
                    //         ' data-title="Masuk"' .
                    //         ' data-post-id="' . $data->id_booking . '"' .
                    //         ' data-action-url="bookingrapat/show"' .
                    //         ' data-bs-target="#form-modal" class="btn btn-light"> Scan undangan</a>';
                    $btn .= '</div>';
                    $btn .= '<button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-target="#form-modal">Aksi</button>';
                    $btn .= '<div class="dropdown-menu">';
                    $btn .= '<a class="dropdown-item" data-bs-toggle="modal"  data-title="Peserta Rapat"  data-post-id="' . $data->id_booking . '" data-action-url="bookingrapat/formPeserta" data-bs-target="#form-modal">Peserta</a>';
                    $btn .= '<a class="dropdown-item" data-bs-toggle="modal"  data-title="Undangan Rapat"  data-post-id="' . $data->id_booking . '" data-action-url="bookingrapat/formUndangan" data-bs-target="#form-modal">Undangan</a>';
                    // $btn .= '<a class="dropdown-item" data-bs-toggle="modal"  data-title="Undangan Rapat pdf"  data-post-id="' . $data->id_booking . '" data-action-url="bookingrapat/formUndanganpdf" data-bs-target="#form-modal">Undangan pdf new</a>';
                    // $btn .= '<a href= url("/bookingrapat/cetakUndangan"/ . $data->id_booking)  target="_blank" class="btn btn-primary mt-2 ml-auto">Undangan baru</a>';
                    $btn .= '<a class="dropdown-item" href="' . url('bookingrapat/cetakUndangan/' . $data->id_booking) . '" target="_blank">Undangan PDF</a>';
                    $btn .= '<a class="dropdown-item" data-bs-toggle="modal"  data-title="Cetak Undangan Luar"  data-post-id="' . $data->id_booking . '" data-action-url="bookingrapat/formUndanganLuar" data-bs-target="#form-modal">Cetak Undangan Luar</a>';
                    $btn .= '<a class="dropdown-item" href="' . url('bookingrapat/absensiPdf/' . $data->id_booking) . '" target="_blank">PDF Absen</a>';
                    $btn .= '<a class="dropdown-item" data-bs-toggle="modal"  data-title="Izin Peserta"  data-post-id="' . $data->id_booking . '" data-action-url="bookingrapat/formPermohonanIzin" data-bs-target="#form-modal">Lihat Permohonan Izin</a>';

                    if ($data->pembicara != null) {
                        //$btn .= '<a class="dropdown-item" href="' . url('bookingrapat/download/' . $data->id_booking) . '">Unduh Ringkasan Rapat</a>';
                        $btn .= '<a class="dropdown-item" data-bs-toggle="modal"  data-title="Hasil Rapat"  data-post-id="' . $data->id_booking . '" data-action-url="bookingrapat/formHasil" data-bs-target="#form-modal">Hasil Rapat</a>';
                    }
                    $btn .= '</div>';
                    $btn .= '<a  style="color:white;"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Masukkan Notulen"' .
                        ' data-post-id="' . $data->id_booking . '"' .
                        ' data-action-url="bookingrapat/formNote"' .
                        ' data-bs-target="#form-modal" class="btn btn-sm btn-success"><i class="icofont icofont-edit"></i> Notulen</a>';
                    $btn .= '</div>';
                } else {
                    $btn .= '';
                }

                return $btn;
            })
            ->rawColumns(['status', 'btn'])
            ->make(true);
    }

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data =  Rapat::whereHas('booking', function ($query) {
            $query->where('approval', 0);
        })->with(['jenisrapat', 'ruangrapat', 'booking'])->get();

        return DataTables::of($data)
        ->addColumn('valueket', function ($data) {
            $valueket = '<center>' .
                '<td><input type="text" class="form-control" id="valueket' . $data->booking->id . '" name="valueket' . $data->booking->id . '" placeholder="Alasan tolak"></td>' .
                '</center>';
            return $valueket;
        })
        ->addColumn('checkbox', function ($data) {
            $checkbox = '<center>' .
                '<a onclick="validasiData(\'' . $data->booking->id . '\')" class="btn btn-sm btn-success" title="Klik untuk Validasi"><center><i class="icofont icofont-verification-check"></i></center></a>';

            $checkbox .= '<a onclick="tolakValidasi(\'' . $data->booking->id . '\')" class="btn btn-sm btn-danger" title="Klik untuk Tolak"><center><i class="icofont icofont-ui-close"></i></center></a>' .
                '</center>';
                
            return $checkbox;
        })
        ->rawColumns(['valueket','checkbox'])->make(true);
    }

    public function tablePembatalan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data =  Rapat::whereHas('booking', function ($query) {
            $query->where('aktif', 1);
        })->with(['jenisrapat', 'ruangrapat', 'booking'])->get();

        return DataTables::of($data)
        ->addColumn('checkbox', function ($data) {
            $checkbox = '<center>' .
                '<a onclick="pembatalanData(\'' . $data->booking->id . '\')" class="btn btn-sm btn-success" title="Klik untuk Validasi"><center><i class="icofont icofont-bin"></i></center></a>';

            return $checkbox;
        })->rawColumns(['checkbox'])->make(true);
    }

    public function tableIzin(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = RapatPeserta::where('id_booking', $request->id_booking)
        ->whereIn('izinkan', [0, 1])
        ->with(['rapat', 'user', 'group'])
        ->get();
        
        return DataTables::of($data)
        ->addColumn('valueket', function ($data) {
            $valueket = '<center>' .
                '<td><input type="text" class="form-control" id="valueket'.$data->id.'" name="valueket'.$data->id.'" placeholder="Alasan tolak"></td>'.
                '</center>';
            return $valueket;
        })
        ->addColumn('suket2', function ($data) {
            $suket2 = '<center>' .
                '<a onclick="suket(\'' . $data->id . '\')" class="btn btn-sm btn-success" title="Klik Untuk Unduh Surat Izin" <center>Unduh</center></a>' .
                '</center>';  
            return $suket2;
        })
        ->addColumn('checkbox', function ($data) {
            if ($data->izinkan == 0) {
                $checkbox = '<center>' .
                    '<a onclick="validasiIzin(\'' . $data->id . '\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i></a>';
                $checkbox .= 
                    '<a onclick="tolakIzin(\'' . $data->id . '\')" class="btn btn-sm btn-danger" title="Klik untuk Tolak"><i class="icofont icofont-ui-close"></i></center></a>' .
                    '</center>';
            } else {
                $checkbox = '<a href="javascript:void(0);" class="badge badge-success">Di izinkan</a>';
            }
            return $checkbox;
        })
        ->rawColumns(['valueket','suket2', 'checkbox'])->make(true);
    }

    public function tableUndanganLuar(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = RapatPeserta::where('id_booking', $request->id_booking)
        ->where('group_nama', 'LUAR')
        ->whereNotNull('no_tlpluar')
        ->with(['rapat'])
        ->get();

        return DataTables::of($data)
        ->addColumn('print', function ($data) {
            $print = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<a  href="' . url('bookingrapat/cetakqrLuar/' . $data->id) . '" target="_blank"> <i class="icon-printer"></i>Print</a>'.
                // '<a onclick="printQRLuar(\'' . $data->id . '\');" style="color:blue;" title="Print QR"><center><i class="icon-printer"></i>Print</center></a>'.
                '</div>' .
                '</center>';
            return $print;
        })
        ->rawColumns([ 'print'])
        ->make(true);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $table = RapatPeserta::select([
            'id', 'id_booking', 'id_user', 'id_group', 'group_nama', 'nama', 'id_unit', 'unit_name'
        ])->where('id_booking', $request->booking_id)->get();
        
        return DataTables::of($table)
        ->addColumn('btn', function ($data) {
            $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-danger btn-sm btn-delete-detail">' . 'Hapus' . '</button>' .
                '</div>' .
                '</center>';
            return $btn;
        })->rawColumns(['btn'])->make(true);
    }

    public function tableAbsen(Request $request,$id_booking)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
          
        $table = RapatPeserta::select([
            'id', 'id_booking', 'id_user', 'id_group', 'group_nama', 'nama', 'absen_masuk', 'telat', 'absen_keluar', 'izinkan', 'izinkan_by', 'izinkan_by', 'suket', 'keterangan', 'qr_undangan', 'no_tlpluar', 'alasan', 'signature', 'id_unit', 'unit_name'
        ])
        ->with(['group:id,name', 'user:id,name,group_id,unit,unit_name','rapat:id,id_booking,tgl'])
        ->where('id_booking', $id_booking)
        ->get();

        $waktu = Rapat::select([
            'id', 'id_booking', 'id_ruangan', 'jenis_rapat', 'tgl', 'jam_mulai', 'jam_selesai', 'pic', 'pembicara', 'tema', 'aktif', 'created_by'
        ])
        ->where('id_booking', $id_booking)
        ->first();
            
        $waktu_sekarang = $waktu->tgl . ' ' . $waktu->jam_mulai;
        $waktu_end = $waktu->tgl . ' ' . $waktu->jam_selesai;
        
        return DataTables::of($table)
            ->addColumn('jam_masuk1', function ($table) use ($waktu_sekarang) {
                $jam_masuk = $table->rapat->tgl . ' ' . $table->absen_masuk;
                if ($table->absen_masuk == null) {
                    if ($table->izinkan == null) {
                        $jam_masuk1 = '';
                    } else {
                        $jam_masuk1 = '';
                    }
                } else {
                    if (strtotime($waktu_sekarang) > strtotime($jam_masuk)) {
                        $jam_masuk1 = $table->absen_masuk;
                    } else {
                        $jam_masuk1 = $table->absen_masuk;
                    }
                }
                return $jam_masuk1;
            })
            ->addColumn('jam_keluar1', function ($table) {
                if ($table->absen_keluar == null) {
                    if ($table->izinkan == null) {
                        $jam_keluar1 = '';
                    } else {
                        $jam_keluar1 = '';
                    }
                } else {
                    if ($table->izinkan == [0, 1]) {
                        $jam_keluar1 = 'izin';
                    } else {
                        $jam_keluar1 = $table->absen_keluar;
                    }
                }
                return $jam_keluar1;
            })
            ->addColumn('signature', function ($table) {
                if ($table->signature != null && $table->signature != '') {
                    $signature = '<img src="' . $table->signature . '" alt="Signature by ' . $table->nama . '" style="width: auto; height: 80px;">';
                } else {
                    $signature = '';
                }
                return $signature;
            })
            ->addColumn('status', function ($table) use ($waktu_sekarang, $waktu_end) {
                if ($table->izinkan == null) {
                    if ($table->absen_masuk == null) {
                        $waktu_now = date('Y-m-d H:i:s', time());
                        if (strtotime($waktu_now) > strtotime($waktu_end)) {
                            $status = '<a class="badge badge-danger">Tidak Hadir</a>';
                        } else{
                            $status = '<a class="badge badge-secondary">Belum Absen</a>';
                        }
                    } 
                    else {
                        $jam_masuk = $table->rapat->tgl . ' ' . $table->absen_masuk;
                       if (strtotime($jam_masuk) > strtotime($waktu_sekarang)) {
                            $status = '<a class="badge badge-warning">Telat</a>';
                        } else {
                            $status = '<a class="badge badge-success">Sudah Absen</a>';
                        }
                    }
                } else {
                    if ($table->izinkan == 0) {
                        $status = '<a class="badge badge-dark">Izin Pending</a>';
                    } else if ($table->izinkan == 1) {
                        $status = '<a class="badge badge-info">Di Izinkan</a>';
                    } else if ($table->izinkan == 2) {
                        $status = '<a class="badge badge-danger">Izin Ditolak</a>';
                    }
                }
                return $status;
            })
            ->rawColumns(['status', 'jam_masuk1', 'jam_keluar1', 'signature'])
            ->make(true);
    }

    public function submitPeserta(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        if ($request->peserta_rapat) {
            $validator = Validator::make($request->all(), [
                'peserta_rapat' => 'required|string',
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'namaluar'      => 'required|string',
                'notelpluar'    => 'required|regex:/^62\d+$/',
            ]);
        }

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

        try {
            DB::beginTransaction();

            $created_by = Auth::user();

            if($request->namaluar) {
                $generateqr = $this->generateQRUndangan(CodeGenerator::generatePesertaLuar());
                $this->response = RapatPeserta::create([
                    'id_booking'   => $request->booking_id,
                    'id_user'      => CodeGenerator::generatePesertaLuar(),
                    'nama'         => $request->namaluar, 
                    'id_group'     => 15,
                    'group_nama'   => 'LUAR',
                    'qr_undangan'  => $generateqr,
                    'no_tlpluar'   => $request->notelpluar,
                    'created_by'   => $created_by->username,
                ]);                        
            }
            else {
                $user   = User::select([
                    'id', 'name', 'group_id'
                ])
                ->where('is_active', '=', 1)
                ->where('id', $request->peserta_rapat)
                ->with('groups:id,name')->first();

                $peserta = RapatPeserta::firstOrCreate(
                    ['id_booking' => $request->booking_id, 'id_user' => $user->id],
                    [
                        'id_booking'    => $request->booking_id,
                        'id_user'       => (string)$user->id,
                        'nama'          => $user->name,
                        'id_group'      => (int)$user->group_id,
                        'group_nama'    => $user->groups->name,
                        'created_by'    => $created_by->name,
                    ]
                );

                if ($peserta->wasRecentlyCreated) {
                    $this->message = "Data berhasil disimpan!";
                } else {
                    $this->message = "Peserta sudah terdaftar!";
                }
            }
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

    public function submitUndangan(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $validator = Validator::make($request->all(), [
            'isiundangan' => 'required',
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

        try {    
            DB::beginTransaction();
            
            $getpeserta = RapatPeserta::where('id_booking', '=', $request->booking_id)->with(['user'])->get();
            $detailRapat = Rapat::where('id_booking', '=', $request->booking_id)->first();
            $notelp = [];
            
            foreach ($getpeserta as $key => $peserta) {
                $pegawai  = Pegawai::where('id', '=', $peserta->user->pegawai_id)->first();
                $notelp[] = $pegawai->telp;
            }

            $telpString = implode(',', $notelp);
            $curl       = curl_init();
            $token      = env('TOKEN_WHATSAPP');

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.fonnte.com/send',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array(
                    'target'  => $telpString,
                    'message' => $request->isiundangan, 
                    // 'url' => url('bookingrapat/cetakUndangan/' . $request->booking_id), 
                    // 'filename' => 'SuratUndangan '.$detailRapat->tema.'.pdf', //optional, only works on file and audio
                    'delay'   => '2-3'
                ),
                CURLOPT_HTTPHEADER => array(
                    'Authorization: '.$token //change TOKEN to your actual token
                ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            
            $this->message = "Undangan berhasil dikirimkan";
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

    public function submitNotulen(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $validator = Validator::make($request->all(), [
            'booking_id'      => 'required|string',
            'pembicara'       => 'required|string',
            'document'        => 'file|mimes:doc,docx',
            'hasil_rapat'     => 'required|string',
            'tindak_lanjut'   => 'required|string',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            $this->res_code = 201;
            return response()->json([
                'metadata' => array(
                    'message' => errorValidasi($errors),
                    'code' => $this->res_code,
                ),
                'response' => $errors,
            ], 200);
        }

        try {
            DB::beginTransaction();

            $user = Auth::user();

            if ($request->file('document')) {
                $file       = $request->file('document');
                $fileName   = $file->getClientOriginalName();
                $filePath   =  $fileName;
                $file->move(public_path('rapat'), $fileName);

                $this->response = Rapat::where('id_booking', '=', $request->booking_id)->update([
                    'pembicara'         => $request->pembicara,
                    'ringkasan_rapat'   => $filePath,
                    'keputusan'         => $request->hasil_rapat,
                    'tindak_lanjut'     => $request->tindak_lanjut,
                    'created_by'        => $user->name,
                    'aktif'             => 0,
                ]);
            } else {
                $this->response = Rapat::where('id_booking', '=', $request->booking_id)->update([
                    'pembicara'         => $request->pembicara,
                    'ringkasan_rapat'   => null,
                    'keputusan'         => $request->hasil_rapat,
                    'tindak_lanjut'     => $request->tindak_lanjut,
                    'created_by'        => $user->name,
                    'aktif'             => 0,
                ]);
            }

            $this->response = RapatPeserta::where('id_booking', '=', $request->booking_id)->update([
                'absen_keluar' => DB::raw("convert(nvarchar, getdate(), 108)"),
                'updated_by' => $user->name,
            ]);

            // $this->response = Rapat::where('id_booking', '=', $request->booking_id)->update([
            //         'pembicara'             => $request->pembicara,
            //         'ringkasan_rapat'       => $request->file('document') ? $request->file('document')->getClientOriginalName() : null,
            //         'keputusan'             => $request->hasil_rapat,
            //         'tindak_lanjut'         => $request->tindak_lanjut,
            //         'created_by'            => auth::user()->name,
            //     ]);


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

        try {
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

    public function suket($id)
    {
        $data = RapatPeserta::find($id);

        if ($data) {
            $fileName = $data->suket;
            $filePath = 'storage/izin/' . $fileName;
            if (file_exists($filePath)) {
                return response()->download($filePath);
            }
        }

        abort(404);
    }

    public function downloadRingkasanRapat($id_booking)
    {
        $rapat = Rapat::where('id_booking', $id_booking)->first();

        if ($rapat) {
            $fileName = $rapat->ringkasan_rapat;
            $filePath = public_path('rapat/' . $fileName);

            if (file_exists($filePath)) {
                return response()->download($filePath);
            }
        }

        abort(404);
    }

    public function cetakqr($id_booking)
    {
        $result = Rapat::select([
            'rapat.id', 'id_booking', 'tgl', 'jam_mulai', 'jam_selesai', 'pic', 'tema', 'pembicara', 'ruangan.nama AS ruang'
        ])
        ->where('id_booking', $id_booking)
        ->leftjoin('ruangan', 'ruangan.id','=', 'id_ruangan')
        ->first();

        return view('rapat.booking.cetak-qr', [
            'id_booking'    => $id_booking,
            'result'       => $result,
            // 'qr' => $this->generateQr($id_booking),
            'qr' => $this->generateQrWithoutLogin($id_booking),
        ]);
    }

    public function cetakqrLuar($id)
    {
        $data = RapatPeserta::with(['rapat'])
            ->where('id', $id)
            ->first();

        return view('rapat.booking.cetak-qr-luar', [
            'id'            => $id,
            'absensi'       => $data,
            // 'qr'            => $this->generateQr($id),
            'qr'            => $this->generateQrWithoutLogin($id),
        ]);
    }

    public function cetakUndangan($id_booking)
    {
        $cabang = DB::table('users')
        ->join('pegawai', 'users.pegawai_id', '=', 'pegawai.id')
        ->join('cabang', 'pegawai.cabang_id', '=', 'cabang.id')
        ->where('users.id', '=', 9,) // Condition to retrieve 'nama' where users.id = '9'
        ->select('cabang.nama')
        ->first();
        $data = Rapat::with('jenisrapat')
        ->where('id_booking', $id_booking)
        ->leftjoin('ruangan', 'ruangan.id','=', 'id_ruangan')
        ->first();
        $peserta = RapatPeserta::select([
            'id', 'id_booking', 'id_user', 'id_group', 'group_nama', 'nama', 'id_unit', 'unit_name'
        ])->where('id_booking', $id_booking)
        // ->join('users', 'users.id', '=', 'absensi_detail.id_user')
        ->orderByRaw("CASE WHEN unit_name = 'Struktural' THEN 0 ELSE 1 END")
        ->orderBy('unit_name', 'asc')
        ->get();

        $t1 = Carbon::now()->setTimeFromTimeString($data->jam_mulai);
        $t2 = Carbon::now()->setTimeFromTimeString($data->jam_selesai);

        $f1 = $t1->format('H:i');
        $f2 = $t2->format('H:i');

        $title = 'Surat Undangan Rapat - ' . $data->tema;
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        // Set header HTTP
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $mpdf->setTitle($title);
        // $mpdf->SetHTMLHeader('<img src="'.asset('storage/image/kop_atas.jpg').'" border="0" width="100%" hight="50" class="img-rounded" align="center" />');

        // $mpdf->SetHTMLFooter('<img src="'.asset('storage/image/kop_bawah.jpg').'" border="0" width="100%" hight="50" class="img-rounded" align="center" />');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'A4';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->Image(public_path('storage/image/kop_atas_bintang1.jpg'), 10, 5, 200, 24);
        $mpdf->WriteHTML(view('rapat.booking.cetak-undangan', [
            'data'          => $data,
            'tanggal'       => Carbon::parse($data->tgl)->translatedFormat('d F Y'),
            'cabang'        => $cabang,
            'f1'            => $f1,
            'f2'            => $f2,
        ]));
        $mpdf->Image(public_path('storage/image/kop_bawah.jpg'), 5, 262, 200, 28);

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('rapat.booking.cetak-lampiran', [
            'peserta'       => $peserta,
        ]));

        $mpdf->Output();
    }

    public function downloadNotulen($id_booking)
    {
        $cabang = DB::table('users')
        ->join('pegawai', 'users.pegawai_id', '=', 'pegawai.id')
        ->join('cabang', 'pegawai.cabang_id', '=', 'cabang.id')
        ->where('users.id', '=', 9,) // Condition to retrieve 'nama' where users.id = '9'
        ->select('cabang.nama')
        ->first();
        return view('rapat.booking.downloadNotulen', [
            'data'              => Rapat::with('jenisrapat')
                                    ->where('id_booking', $id_booking)
                                    ->first(),
            'totalHadir'        => DB::table('absensi_detail')
                                    ->where('id_booking',  $id_booking)
                                    ->whereNotNull('absen_masuk')
                                    ->count('nama'),
            'totalTdkHadir'     => DB::table('absensi_detail')
                                    ->where('id_booking',  $id_booking)
                                    ->whereNull('absen_masuk')
                                    ->count('nama'),
            'izin'              => DB::table('absensi_detail')
                                    ->where('id_booking',  $id_booking)
                                    ->whereNotNull('izinkan')
                                    ->count('nama'),
            'cabang'            => $cabang,
        ]);
    }

    private function generateQr($param)
    {
        $md5 = md5($param);

        //$str = file_get_contents(public_path('storage/image/image-9.png'));

        $qr = QrCode::format('svg')
            ->color(12, 72, 140)
            ->size(200)
            ->eye('circle')
            ->style('dot')
            ->generate($md5);
        return $qr;
        
        //storage_path('qrcode/' . $md5 . '.png');
        // file_put_contents(storage_path('qrcode/' . $md5 . '.png'), $qr);

        // return 'data:image/png;base64,' . base64_encode(file_get_contents(storage_path('qrcode/' . $md5 . '.png')));
    }

    private function generateQrWithoutLogin($param)
    {
        $md5 = "https://kshsemarang.kshgroup.co.id/absensi-rapat/" . md5($param);
        
        $qr = QrCode::format('svg')
        // ->color(12, 72, 140)
        ->backgroundColor(225, 255, 255, 0)
        ->size(240)
        // ->eye('circle')
        // ->style('dot')
        ->generate($md5);
        
        return $qr;
    }

    public function absensiPdf(Request $request)
    {
        $data = $this->getData($request);
        
        if (!$data) {
            return redirect('');
        }
        
        $title = 'Presensi';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $header = headerPdf($title, 'My RS', 'Jl. puri anjasmoro', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1);
        $mpdf->showWatermarkImage = true;
        $mpdf->SetHTMLFooter('
            <table width="100%">
                <tr>
                    <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                    <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
                </tr>
            </table>');

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'Legal';

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->WriteHTML(view('rapat.booking.data_absen_pdf', [
            'data' => $data,
           
     
        ]));

        $mpdf->Output();
    }

    private function getData($request)
    {
        $absen_rapat = RapatPeserta::with(['group', 'user', 'rapat'])
        ->whereRaw("id_booking = '".$request->id_booking."'")
        ->get();

        return $absen_rapat;
    }
       
    public function getPeserta(Request $request)
    {
        if($request->unit == 0){
            if ($request->tipe2 == '') {
                $tipe1 = !empty($request->tipe1) ? $request->tipe1 : 'ITKSH3SMG';
                $pegawai1 = Pegawai::where('tipepegawai', '=', $tipe1)->get();
                
                try {
                    DB::beginTransaction();

                    $created_by = Auth::user()->username;

                    if(!empty($pegawai1)){
                        foreach($pegawai1 as $peg){
                            $getuser = User::select([
                                'id', 'name', 'group_id', 'unit', 'unit_name'
                            ])
                            ->where('is_active', '=', 1)
                            ->where('pegawai_id', '=', $peg->id)
                            ->with('groups:id,name')
                            ->first();
                            
                            if (!empty($getuser)) {
                                $peserta = RapatPeserta::firstOrCreate(
                                    ['id_booking' => $request->booking_id, 'id_user' => $getuser->id],
                                    [
                                        'id_booking'    => $request->booking_id,
                                        'id_user'       => (string)$getuser->id,
                                        'id_unit'       => $getuser->unit,
                                        'unit_name'     => $getuser->unit_name,
                                        'nama'          => $getuser->name,
                                        'id_group'      => $getuser->groups->id,
                                        'group_nama'    => $getuser->groups->name,
                                        'created_by'    => $created_by,
                                    ]
                                );

                                if ($peserta->wasRecentlyCreated) {
                                    $this->message = "Data berhasil disimpan!";
                                } else {
                                    $this->message = "Peserta sudah terdaftar!";
                                }
                            } else {
                                continue;
                            }
                        }
                    }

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
            else {
                $tipe1 = !empty($request->tipe1) ? $request->tipe1 : 'ITKSH3SMG';
                $tipe2 = !empty($request->tipe2) ? $request->tipe2 : 'ITKSH3SMG';
                $pegawai1 = Pegawai::where('tipepegawai', '=', $tipe1)->get();
                $pegawai2 = Pegawai::where('tipepegawai', '=', $tipe2)->get();
                
                $created_by = Auth::user()->username;

                try {
                    DB::beginTransaction();
                    if(!empty($pegawai1)){
                        foreach($pegawai1 as $peg1){
                            $getuser1  = User::where('pegawai_id', '=', $peg1->id)->first();
                            $getgroup1 = Groups::where('id', '=', $getuser1->group_id)->first();

                            $countuser1 = RapatPeserta::where('id_user', '=', $getuser1->id)->count();
                            if($countuser1 == 0){
                                $this->response = RapatPeserta::create([
                                    'id_booking'    => $request->booking_id,
                                    'id_user'       => $getuser1->id,
                                    'nama'          => $getuser1->name,
                                    'id_group'      => $getgroup1->id,
                                    'group_nama'    => $getgroup1->name,
                                    'created_by'    => $created_by,
                                ]);
                            }
                        }
                    }

                    if(!empty($pegawai2)){
                        foreach($pegawai2 as $peg2){
                            $getuser2  = User::where('pegawai_id', '=', $peg2->id)->first();
                            $getgroup2 = Groups::where('id', '=', $getuser2->group_id)->first();

                            $countuser2 = RapatPeserta::where('id_user', '=', $getuser2->id)->count();
                            if($countuser2 == 0){
                                $this->response = RapatPeserta::create([
                                    'id_booking'    => $request->booking_id,
                                    'id_user'       => $getuser2->id,
                                    'nama'          => $getuser2->name,
                                    'id_group'      => $getgroup2->id,
                                    'group_nama'    => $getgroup2->name,
                                    'created_by'    => $created_by,
                                ]);
                            }     
                        }
                    }
                    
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
        }
        else{
            $getuser = User::select([
                'id', 'name', 'group_id', 'unit', 'unit_name'
            ])
            ->where('is_active', '=', 1)
            ->where('unit', '=', $request->unit)
            ->where('username', '<>', 'administrator')
            ->with('groups:id,name')
            ->get();

            if(!empty($getuser)){
                try {
                    DB::beginTransaction();
                    $created_by = Auth::user()->username;

                    foreach ($getuser as $user){
                        RapatPeserta::firstOrCreate(
                            ['id_booking' => $request->booking_id, 'id_user' => $user->id],
                            [
                                'id_booking'    => $request->booking_id,
                                'id_user'       => (string)$user->id,
                                'id_unit'       => $user->unit,
                                'unit_name'     => $user->unit_name,
                                'nama'          => $user->name,
                                'id_group'      => $user->groups->id,
                                'group_nama'    => $user->groups->name,
                                'created_by'    => $created_by,
                            ]
                        );
                    }
                    
                    $this->message = "Data berhasil disimpan";
                    DB::commit();
                } catch (Exception $e) {
                    DB::rollBack();
                    $this->message = errorMessage($e->getMessage());
                    $this->res_code = 201;
                }
            }
            return response()->json([
                'metadata' => array(
                    'message' => $this->message,
                    'code' => $this->res_code,
                ),
                'response' => $this->response,
            ], 200);
        }
    }

    public function destroyAllPeserta(Request $request)
    {
        try {
            DB::beginTransaction();
            $this->response = RapatPeserta::where('id_booking', '=', $request->booking_id)->delete();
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

    protected function generateQRUndangan($param)
    {

        $filename = md5($param). '.jpeg';
        $path      = public_path('storage/undangan/'.$filename);
        
        $qr = QrCode::format('svg')
        ->color(12, 72, 140)
        ->size(200)
        ->eye('circle')
        ->style('dot')
        ->generate($param);
        
        file_put_contents($path, $qr);
        
        return $filename;
    }

    public function printQrUndangan1(Request $request){
        $data = $this->getData($request);

        if (!$data) {
            return redirect('');
        }
        
        $title = 'Barcode QR';
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        // Set header HTTP
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $header = headerPdf($title, 'KSH SEMARANG', 'Jl. Puri Anjasmoro No.G1 / 28, Tawangsari, Kec. Semarang Barat', 'Semarang');
        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($header);

        $mpdf->SetWatermarkImage(public_path('/storage/image/image-14.png'), 0.1,);
        $mpdf->showWatermarkImage = true;

        $mpdf->SetHTMLFooter('
        <table width="100%">
            <tr>
                <td width="70%"><i><small>Dicetak Tanggal : {DATE d-m-Y H:i:s} , Oleh : ' . Auth::user()->name . '</small></i></td>
                <td width="30%" style="text-align: right;"><i><small>Halaman {PAGENO} / Dari {nbpg}</small></i></td>
            </tr>
        </table>');

        $margin_left = 5; 
        $margin_right = 5;
        $margin_top = 25;
        $margin_bottom = 5;
        $paper_type = 'A6';

        $mpdf->AddPage('L', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        // $mpdf->WriteHTML(view('aset.mutasiout.pdf', [
        //     'data' => $data,
        // ]));
        $mpdf->Image(public_path('storage/undangan/'.$data[0]->qr_undangan), 30, 10, 50, 50);

        $mpdf->Output();
    }

    public function tableUnitPeserta(Request $request) {
        if (!$request->ajax()) {
            return redirect('');
        }

        $table = RapatPeserta::select([
            'id_unit', 'unit_name'
        ])
        ->where('id_booking', $request->booking_id)
        ->groupBy(['id_unit', 'unit_name'])
        ->get();
        
        return DataTables::of($table)
        ->addColumn('btn', function ($data) {
            $btn = '<center>' .
                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                '<button class="btn btn-danger btn-sm btn-delete-unit">' . 'Hapus' . '</button>' .
                '</div>' .
                '</center>';
            return $btn;
        })->rawColumns(['btn'])->make(true);
    }

    public function deleteUnitPeserta(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $validator = Validator::make($request->all(), [
            'id_unit' => 'required|string',
            'id_booking' => 'required|string',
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

        try {
            DB::beginTransaction();
            if ($request->id_unit == '-1') {
                $this->response = RapatPeserta::where('unit_name', '=', 'Struktural')->where('id_booking', '=', $request->id_booking)->delete();
            } else {
                $this->response = RapatPeserta::where('id_unit', '=', $request->id_unit)->where('id_booking', '=', $request->id_booking)->delete();
            }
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
}