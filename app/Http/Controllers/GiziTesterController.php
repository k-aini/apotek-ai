<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\GiziMenu;
use App\Models\GiziTester;
use App\Models\GiziTesterDetail;
use App\Models\Groups;
use Exception;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class GiziTesterController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();

    protected $jenis_kelamin = [
        'Laki-Laki',
        'Perempuan',
    ];
   
        


  
    

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)->first();

        if ($group && in_array($group->id, [13, 5, 1, 8])) {
            $user = 1;
        } else {
            $user = 0;
        }

        if($group->id == 13 || $group->id == 1 ||$group->id == 8){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }

        return view('gizi.tester-gizi.index', [
            'validasi'              => $validasi,
            'menu'                  => GiziMenu::all(),
            'url'                   => url('/gizi-tester/insertData'),
            'user'                  => $user,
        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('gizi.tester-gizi.form', [
            'url' => url('/gizi-tester/insertData'),
        ]);
    }

    public function Penilaian_detail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziTester::where('id', $request->id)->first();
        return view('gizi.tester-gizi.penilain_detail', [
            'tester_id' => $request->id,
        ]);

    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'gizimenu_id'   => 'required',
                'boga_id'       => 'required',
            ]);
            //dd($request->nama_tester);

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
            
            $this->response = GiziTester::create([
                'gizimenu_id'       =>$request->gizimenu_id
                ,'nama_menu'        =>$request->nama
                ,'tanggal'          =>$request->tgl_tester
                ,'unit'             =>Auth::user()->unit_name
                ,'boga_id'          =>$request->boga_id
                ,'boga_nama'        =>$request->boga_nama
                ,'keterangan'       =>$request->keterangan
                ,'tester_id'       =>json_encode($request->nama_tester)
                ,'created_by'       =>Auth::user()->name    
            ]);

            $nama_testers = $request->nama_tester;
            $pegawai_ids = json_encode($nama_testers);

            foreach ($nama_testers as $tester) {
                

               // dd($nama_testers);
                GiziTesterDetail::create([
                    'GiziTester_id'     => $this->response->id,
                    'gizimenu_id'       => $request->gizimenu_id,
                    'nama_menu'         =>$request->nama,
                    'tester_nama'       => $request->nama,
                    'pegawai_id'        =>$tester,
                    'tgl_tester'        => $request->tgl_tester,
                    'created_by'        => Auth::user()->name,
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

            $this->response = GiziTester::where('id', '=', $request->id)->update([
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
            $this->response = GiziTester::where('id', '=', $request->id)->delete();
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
        $data = GiziTester::all();
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Penilaian Gizi : ' . $data->nama_menu . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="gizi-tester/Penilaian_detail"' .
                    ' data-bs-target="#form-modal">' .
                    'Penilaian' .
                    '</button>' .

                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data : ' . $data->nama . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="gizimenu/formEdit"' .
                    ' data-bs-target="#form-modal">' .
                    'Edit' .
                    '</button>' .

                    '<button class="btn btn-danger btn-sm"' .
                    ' onclick="deleteData(\'' . $data->id . '\');">' .
                    'Hapus' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $table = GiziTesterDetail::where('tester_id', $request->gizimenu_id)
        ->select([
            '*',      
        ]);
     


        return DataTables::of($table)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    // '<button class="btn btn-info btn-sm btn-edit-detail">' .
                    // 'Edit' .
                    // '</button>' .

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
}
