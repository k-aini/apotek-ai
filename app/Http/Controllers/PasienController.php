<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Pasien;
use App\Models\Referral;
use App\Models\Bank;
use App\Models\ReferralTipe;
use Exception;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class PasienController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();

    protected $jenis_kelamin = [
        'Laki-Laki',
        'Perempuan',
    ];
    
    protected $agama = [
        'Islam',
        'Kristen Protestan',
        'Kristen Katolik',
        'Hindu',
        'Buddha',
        'Khonghucu',
    ];

    protected $gol_darah = [
        'Tidak Tahu',
        'A',
        'B',
        'AB',
        'O',
    ];

    protected $pekerjaan = [
        "Belum Bekerja" ,
        "TNI / POLRI",
        "PNS",
        "Karyawan Swasta",
        "Guru",
        "Dosen",
        "Dokter / Tenaga Medis",
        "Wiraswasta",
        "Buruh",
        "Petani",
        "Nelayan",
        "Pelajar / Mahasiswa",
        "Legislatif",
        "Lain-Lain",
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('master.pasien.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('master.pasien.form', [
            'url' => url('/pasien/insertData'),
            'jenis_kelamin' => $this->jenis_kelamin,
            'gol_darah' => $this->gol_darah,
            'agama' => $this->agama,
            'pekerjaan' => $this->pekerjaan,
            'prov_id' => DB::table('provinsi')->get(),
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Pasien::where('id', $request->id)->first();
        return view('master.pasien.form', [
            'url' => url('/pasien/updateData'),
            'jenis_kelamin' => $this->jenis_kelamin,
            'gol_darah' => $this->gol_darah,
            'agama' => $this->agama,
            'pekerjaan' => $this->pekerjaan,
            'prov_id' => DB::table('provinsi')->get(),
            'data' => $data,
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama_pasien'   => 'required',
                'tgl_lahir'     => 'required|max:10',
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
            // throw new Exception(CodeGenerator::generateKodePasien($request->nama_pasien));
            // die;
            $this->response = Pasien::create([
                'no_rm'             => CodeGenerator::generateKodePasien($request->nama_pasien),
                'nama_pasien'       => $request->nama_pasien,
                'no_identitas'      => $request->no_identitas, 
                'asuransi_id'       => $request->asuransi_id, 
                'no_asuransi'       => $request->no_asuransi, 
                'tgl_lahir'         => dateconvert($request->tgl_lahir), 
                'tmp_lahir'         => $request->tmp_lahir, 
                'jenis_kelamin'     => $request->jenis_kelamin, 
                'agama'             => $request->agama, 
                'pekerjaan'         => $request->pekerjaan, 
                'gol_darah'         => $request->gol_darah, 
                'pendidikan'        => $request->pendidikan, 
                'alamat'            => $request->alamat, 
                'prov_id'           => $request->prov_id, 
                'kota_id'           => $request->kota_id, 
                'kec_id'            => $request->kec_id, 
                'kel_id'            => $request->kel_id, 
                'no_telp'           => $request->no_telp, 
                'email'             => $request->email, 
                'alergi'            => $request->alergi, 
                'penyakit'          => $request->penyakit, 
                'foto'              => $request->foto, 
                'user_id'           => Auth::user()->id,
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
                'nama_pasien'   => 'required',
                'tgl_lahir'     => 'required|max:10',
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

            $this->response = Pasien::where('id', '=', $request->id)->update([
                'nama_pasien'       => $request->nama_pasien,
                'no_identitas'      => $request->no_identitas, 
                'asuransi_id'       => $request->asuransi_id, 
                'no_asuransi'       => $request->no_asuransi, 
                'tgl_lahir'         => dateconvert($request->tgl_lahir), 
                'tmp_lahir'         => $request->tmp_lahir, 
                'jenis_kelamin'     => $request->jenis_kelamin, 
                'agama'             => $request->agama, 
                'pekerjaan'         => $request->pekerjaan, 
                'gol_darah'         => $request->gol_darah, 
                'pendidikan'        => $request->pendidikan, 
                'alamat'            => $request->alamat, 
                'prov_id'           => $request->prov_id, 
                'kota_id'           => $request->kota_id, 
                'kec_id'            => $request->kec_id, 
                'kel_id'            => $request->kel_id, 
                'no_telp'           => $request->no_telp, 
                'email'             => $request->email, 
                'alergi'            => $request->alergi, 
                'penyakit'          => $request->penyakit, 
                'foto'              => $request->foto, 
                'user_id'           => Auth::user()->id,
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
            $this->response = Pasien::where('id', '=', $request->id)->delete();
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


    public function formAddReferral(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $lastKode = DB::connection('sqlsrv_bill')->table('REFerral')->orderBy('id', 'desc')->value('id');
        $angkaBaru = $lastKode ? ((int) substr($lastKode, 1)) + 1 : 1;
        $newID = 'D' . str_pad($angkaBaru, 5, '0', STR_PAD_LEFT);
        return view('master.pasien.formReferral', [
            'url' => url('/pasien/insertDataReferral'),
            'newID' => $newID,
            'tipe' => ReferralTipe::all(),
            
        ]);
    }

    public function formEditReferral(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Referral::where('ID', $request->id)->first();
        return view('master.pasien.formReferral', [
            'url' => url('/pasien/updateDataReferral'),
            'data' => $data,
            'newID' => null,
            'tipe' => ReferralTipe::all(),
        ]);
    }

    public function insertDataReferral(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama_referral'     => 'required',
                'klinik'            => 'required',
                'tipe'            => 'required',
                'id_referral'       => 'required|max:10',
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
                ], 200);
            }
            DB::beginTransaction();
            $alamat = $request->input('alamat'); 
            $telp   = $request->input('no_telp');

            $this->response = Referral::create([
                'ID'            => $request->id_referral,
                'NAMA_DOKTER'   => $request->nama_referral,
                'TIPE'          => $request->tipe,
                'KLINIK'        => $request->klinik,
                'TELP'          => $telp[0] ?? null,
                'TELP2'         => $telp[1] ?? null,
                'ALAMAT'        => isset($alamat[0]) ? $alamat[0] : null,
                'ALAMAT2'       => isset($alamat[1]) ? $alamat[1] : null,
                'ALAMAT3'       => isset($alamat[2]) ? $alamat[2] : null,
                'BANK'          => $request->bank,
                'NOREK'         => $request->norek,
                'PIC'           => $request->pic,
               // 'CREATED_AT'    => now(), 
                'CREATED_BY'    => Auth::user()->name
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

    public function updateDataReferral(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama_referral'   => 'required',
                'klinik'     => 'required|max:20',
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

            $alamat = $request->input('alamat');
            $telp   = $request->input('no_telp'); 

            Referral::where('ID', $request->id_referral)->update([
                'NAMA_DOKTER' => $request->nama_referral,
                'ALAMAT'      => $alamat[0] ?? null,
                'ALAMAT2'     => $alamat[1] ?? null,
                'ALAMAT3'     => $alamat[2] ?? null,
                'TELP'        => $telp[0] ?? null,
                'TELP2'       => $telp[1] ?? null,
                'KLINIK'      => $request->klinik,
                'TIPE'        => $request->tipe,
                'BANK'        => $request->bank,
                'NOREK'       => $request->norek,
                'PIC'           => $request->pic,
                // 'UPDATED_AT'  => now(),
                'UPDATED_BY'  => Auth::user()->name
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

    public function deleteDataReferral(Request $request)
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
            $this->response = Referral::where('ID', '=', $request->id)->delete();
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

    public function formAddReferralTipe(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $lastKode = DB::connection('sqlsrv_bill')->table('REFERRAL_TIPE')->orderBy('id', 'desc')->value('id');
        $angkaBaru = $lastKode ? ((int) substr($lastKode, 1)) + 1 : 1;
        $newID = 'T' . str_pad($angkaBaru, 5, '0', STR_PAD_LEFT);
        return view('master.pasien.formReferralTipe', [
            'url' => url('/pasien/insertDataReferralTipe'),
            'newID' => $newID,
        ]);
    }

    public function formEditReferralTipe(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = ReferralTipe::where('ID', $request->id)->first();
        return view('master.pasien.formReferralTipe', [
            'url' => url('/pasien/updateDataReferralTipe'),
            'data' => $data,
            'newID' => null
        ]);
    }

    public function insertDataReferralTipe(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama'      => 'required',
                'id'        => 'required|max:10',
                'tipe_bonus'=> 'required'
            ]);
            if ($request->tipe_bonus == 'nominal') {
                $rules['BONUS'] = 'required|numeric|min:0';
            }

            if ($request->tipe_bonus == 'percent') {
                $rules['percent_value'] = 'required|numeric|min:0|max:100';
                $rules['max_nominal']   = 'required|numeric|min:0';
            }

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

            $this->response = ReferralTipe::create([
                'ID'            => $request->id,
                'NAMA'          => $request->nama,
                'TIPE_BONUS'    => $request->tipe_bonus,
                'BONUS'         => $request->tipe_bonus == 'nominal' ? $request->BONUS : 0,
                'PERCENT_VALUE' => $request->tipe_bonus == 'percent' ? $request->percent_value : 0,
                'MAX_NOMINAL'   => $request->tipe_bonus == 'percent' ? $request->max_nominal : 0,
                'CREATED_BY'    => Auth::user()->name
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

    public function updateDataReferralTipe(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama'      => 'required',
                'id'     => 'required|max:20',
                'tipe_bonus' => 'required|in:nominal,percent',
            ]);
            if ($request->tipe_bonus == 'nominal') {
                $rules['BONUS'] = 'required|numeric|min:0';
            }

            if ($request->tipe_bonus == 'percent') {
                $rules['percent_value'] = 'required|numeric|min:0|max:100';
                $rules['max_nominal']   = 'required|numeric|min:0';
            }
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

            ReferralTipe::where('ID', $request->id)->update([
                'NAMA'          => $request->nama,
                'TIPE_BONUS'    => $request->tipe_bonus,
                'BONUS'         => $request->tipe_bonus == 'nominal' ? $request->BONUS : 0,
                'PERCENT_VALUE' => $request->tipe_bonus == 'percent' ? $request->percent_value : 0,
                'MAX_NOMINAL'   => $request->tipe_bonus == 'percent' ? $request->max_nominal : 0,
                'UPDATED_BY'    => Auth::user()->id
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

    public function deleteDataReferralTipe(Request $request)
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
            $this->response = ReferralTipe::where('ID', '=', $request->id)->delete();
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Pasien::all();
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->KD_PASIEN . '"' .
                    ' data-action-url="pasien/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteData(\'' . $data->KD_PASIEN . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableMainReferral(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = Referral::query(); 

        return DataTables::of($data)
            ->addColumn('btn', function ($row) {
                $id = $row->ID; 

                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $id . '"' . 
                    ' data-action-url="pasien/formEditReferral"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteDataReferral(\'' . $id . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableMainReferralTipe(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data = ReferralTipe::query(); 

        return DataTables::of($data)
            ->addColumn('btn', function ($row) {
                $id = $row->ID; 

                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $id . '"' . 
                    ' data-action-url="pasien/formEditReferralTipe"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .
                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteDataReferralTipe(\'' . $id . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    
}
