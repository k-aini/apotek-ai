<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\GiziMenu;
use App\Models\GiziTester;
use App\Models\Pegawai;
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

    public function formPenilaian(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziTester::where('id', $request->id)->first();
        $dataDetail = GiziTesterDetail::where('GiziTester_id', $request->id)->first();    
        return view('gizi.tester-gizi.formPenilaian', [
            'url'           => url('/gizi-tester/insertPenilaian'),
            'data'          =>$data,
            'datadetail'    =>$dataDetail,
        ]);
    }

    public function Penilaian_detail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        //$data = GiziTester::where('id', $request->id)->first();
        return view('gizi.tester-gizi.penilain_detail', [
            'GiziTester_id' => $request->id,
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

            $tgl_tester = $request->tgl_tester;
                $format_dmy = 'd-m-Y';
                $format_ymd = 'Y-m-d';

                $tgl = date_create_from_format($format_dmy, $tgl_tester);

                if ($tgl !== false) {
                    $tgl = date_format($tgl, $format_ymd);
                    
                } else {
                    //echo "Format tanggal tidak valid: $tgl_tester";
                }


            
            $this->response = GiziTester::create([
                'gizimenu_id'       =>$request->gizimenu_id
                ,'nama_menu'        =>$request->nama
                ,'tanggal'          =>$tgl
                ,'unit'             =>Auth::user()->unit_name
                ,'boga_id'          =>$request->boga_id
                ,'boga_nama'        =>$request->boga_nama
                ,'keterangan'       =>$request->keterangan
                ,'tester_id'       =>json_encode($request->nama_tester)
                ,'created_by'       =>Auth::user()->name    
            ]);

            $nama_testers = $request->nama_tester;

            foreach ($nama_testers as $tester) {
                
                $pegawai = Pegawai::select('*')->where('id', $tester)->first();
               // dd($request->nama,$pegawai->nama,$tester,$tgl,Auth::user()->name);
                GiziTesterDetail::create([
                    'GiziTester_id'     => $this->response->id,
                    'gizimenu_id'       => $request->gizimenu_id,
                    'nama_menu'         => $request->nama,
                    'tester_nama'       => $pegawai->nama,
                    'pegawai_id'        => $tester,
                    'tgl_tester'        => $tgl,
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


    public function insertPenilaian(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'pegawai'        => 'required',
                'note'           => 'required|max:50',
                'penilaian'      => 'required|max:800',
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

            $this->response = GiziTesterDetail::where('GiziTester_id', '=', $request->id)
                                                ->where('pegawai_id','=',$request->pegawai)->update([
                'penilaian'         => $request->penilaian,
                'note'              => $request->note, 
                'tgl_tester'        => date('Y-m-d'), 
                'updated_by'        => Auth::user()->name, 
            ]);
            $this->response = GiziTester::where('id', '=', $request->id)->update([
                'lpenilaian'        => 1, 
                'updated_by'        => Auth::user()->name, 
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
            $this->response = GiziTesterDetail::where('GiziTester_id', '=', $request->id)->delete();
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
                

                    
                if ($data->lpenilaian == 0) {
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
                        '<button class="btn btn-danger btn-sm"' .
                        ' onclick="deleteData(\'' . $data->id . '\');">' .
                        'Hapus' .
                        '</button>' .
                        '</div>' .
                        '</center>';
                } else {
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
                        '</div>' .
                        '</center>';
                }
                
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableMain2(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = GiziTesterDetail::select([  '*'])
                                    ->with(['boga']);
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Nilai : ' . $data->nama_menu . '"' .
                    ' data-post-id="' . $data->id . '"' .
                    ' data-action-url="gizi-tester/formPenilaian"' .
                    ' data-bs-target="#form-modal">' .
                    'Nilai' .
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
        //dd($request->id);
        $table = GiziTesterDetail::select([  '*'])
                                    ->with(['tester'])
        ->where('GiziTester_id', $request->GiziTester_id)    ; 
     


        return DataTables::of($table)
           
            ->make(true);
    }
}
