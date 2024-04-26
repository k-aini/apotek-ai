<?php

namespace App\Http\Controllers;
use App\CustomClass\CodeGenerator;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\CekPerangkat;
use App\Models\JenisCek;
use App\Models\ItMaintenace;
use App\Models\Inputaset;
use App\Models\ItMaintenaceDetail;
use Exception;
use Yajra\DataTables\DataTables;

class MaintenaceController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $code = 200;
    protected $response = array();
    protected $stat;

    public function __construct() 
    {
        $this->middleware('auth');
        $this->stat = [
            'Aktif',
            'Tidak',
        ];
    }

    public function index()
    {
        return view('it.maintenace.index', [
        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = DB::table('vwmaintenance')
                ->where('brgId', $request->id)->first();
        return view('it.maintenace.form', [
            'url' => url('/maintenace/insertData'),
            'data' => $data,
            'id'    =>$data->brgId,
            'nama'  =>$data->brgNama,
           
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = JenisCek::where('id', $request->id)->first();
        return view('it.maintenace.form', [
            'url' => url('/maintenace/updateData'),
            'data' => $data,
        ]);
    }

    public function formList(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        if ($user->group_id == 8) {
            $aksi=0;
        }
        else{
            $aksi=1;
        }
        return view('it.maintenace.formList', [
            'url' => url('/maintenace/validasiData'),
            'aksi'=>$aksi,
        ]);
    }

    public function formListMaintenance(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('it.maintenace.formListMaintenance', [
            'url' => url('/maintenace/detailMaintenance'),
            

        ]);
    }

    public function formDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = DB::table('vwmaintenance')
                ->where('id', $request->id)->first();
        $data2 = DB::table('itMaintenanceDetail')
                ->where('maintenance_id',  $request->id)
                ->get();
        return view('it.maintenace.formDetail', [
            'url'   => url('/maintenace/insertData'),
            'data'  => $data,
            'id'    =>$data->id,
            'nama'  =>$data->brgNama,
            'data2' => $data2,
           
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
    
            $validator = Validator::make($request->all(), [
                'nama'           => 'required',
                'nama_perangkat' => 'required',
                'unit'           => 'required',
            ]);
    
            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 202;
                return response()->json([
                    'metadata' => [
                        'message' => errorValidasi($validator->errors()),
                        'code'    => $this->code,
                    ],
                    'response' => $errors,
                ], $this->code);
            }
    
            DB::beginTransaction();
                $tgl_ = $request->tgl;
                $parts = explode('-', $tgl_);
                $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                $tgl = date_create_from_format('Y-m-d', $formattedTgl);
            $this->response = ItMaintenace::create([
                'unit_id'          => $request->unitasal_id,
                'ruangan_id'       => $request->ruanganasal_id,
                'barang_id'        => $request->barang_id,
                'nama'             => $request->nama_perangkat,
                'keterangan'       => $request->keterangan,
                'tgl_pengecekan'   => $tgl,
                'pengecekan_by'    => Auth::user()->name,
                'status'           => 1,
                'created_by'       => Auth::user()->name,
            ]);

            Inputaset::where('brgId', '=', $request->barang_id)->update([
                'maintenance'                      => 1
               
            ]);

    
            // Assuming $data is supposed to be an array or collection
           

            if ($data = DB::table('itJenisBersih')
                ->join('itCekPerangkat', 'itCekPerangkat.jenis_id', '=', 'itJenisBersih.id')
                ->where(DB::raw("SUBSTRING(itJenisBersih.nama, 1, 3)"), 'like', $request->nama . '%')
                ->get()) {
                foreach ($data as $row) {
                    $status = $request->has("status_{$row->id}") ? $request->input("status_{$row->id}") : 0;

                    ItMaintenaceDetail::create([
                        'maintenance_id'        => $this->response->id,
                        'barang_id'             => $request->barang_id,
                        'detail_pengecekan'     => $row->nama,
                        'detail_pengecekan_id'  => $row->id,
                        'status'                => $status,
                        'created_by'            => Auth::user()->name,
                    ]);
                }
            }
    
            $this->message = "Data berhasil disimpan";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 202;
        }
    
        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code'    => $this->code,
            ],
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
                'id'      => 'required|numeric',
                'nama'    => 'required',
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

            $this->response = JenisCek::where('id', '=', $request->id)->update([
                'nama'                      => $request->nama,
                'user_update'               => Auth::user()->name,
               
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

    public function validasiData(Request $request)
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


            //update validasi Gizi bahan masuk
            $this->response = ItMaintenace::where('id', '=', $request->id)->update([
                'status' => 2,
                'aproval_at'=>date('Y-m-d'),
                'updated_by'  => Auth::user()->username,
                'aproval_by' => Auth::user()->username,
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


    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        } 
        if (Auth::user()->unit == 1){
            $data = Inputaset::with(['lokasi'])
            ->where('brgSudahMutasi', 1)
            ->where('maintenance ', 0)
            ->where(function ($query) {
                $query->where('brgNama', 'like', 'CPU%')
                    ->orWhere('brgNama', 'like', 'monitor%')
                    ->orWhere('brgNama', 'like', '%ups%')
                    ->orWhere('brgNama', 'like', '%keybo%')
                    ->orWhere('brgNama', 'like', '%ROUTER%')
                    ->orWhere('brgNama', 'like', '%printer%');
            })
            ->get();
        }
        else{
            $data = Inputaset::with(['lokasi'])
            ->where('brgSudahMutasi', 1)
            ->where('maintenance ', 0)
            ->where('brgUnit',Auth::user()->unit)
            ->where(function ($query) {
                $query->where('brgNama', 'like', 'CPU%')
                    ->orWhere('brgNama', 'like', 'monitor%')
                    ->orWhere('brgNama', 'like', '%ups%')
                    ->orWhere('brgNama', 'like', '%keybo%')
                    ->orWhere('brgNama', 'like', '%ROUTER%')
                    ->orWhere('brgNama', 'like', '%printer%');
            })
            ->get();
        }
        
                
        
                return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                if (Auth::user()->unit == 1) {
                    $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-info btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="Mantenance "' .
                    ' data-post-id="' . $data->brgId . '"' .
                    ' data-action-url="maintenace/formAdd"' .
                    ' data-bs-target="#form-modal">' .
                    'Maintenance' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                } else {
                    return ''; 
                }
                
                
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableListMaintenance(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        if(Auth::user()->unit==1){
            $data = DB::table('vwmaintenance')
                ->where('status',  1)
                ->get();
        }
        else{
            $data = DB::table('vwmaintenance')
            ->where('status',  1)
            ->where('unit_id',Auth::user()->unit)
            ->get();
        }
       
        return DataTables::of($data)
        ->addColumn('checkbox', function ($data) {
            if (Auth::user()->group_id == 8) {
                return ''; 
            } else {
                return '<center>' .
                    '<a onclick="validasiData(\'' . $data->id . '\')" class="btn btn-sm btn-success" title="Klik untuk Validasi" <center><i class="icofont icofont-verification-check"></i> Validasi</center></a>'.
                    '</center>';
            }
        })
        ->rawColumns(['checkbox'])
        ->make(true);
    
    }

    public function tableList(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = DB::table('vwmaintenance')
                ->where('status',  2)
                ->get();




        return DataTables::of($data)
        ->addColumn('checkbox', function ($data) {
            $checkbox = '<center>' .
                                '<a  style="color:green;margin-right: 10px;"'.
                                ' data-bs-toggle="modal"' .
                                ' data-title="Detail Mantenance"' .
                                ' data-post-id="' . $data->id. '"' .    
                                ' data-action-url="maintenace/formDetail"' .
                                ' data-bs-target="#form-modal2"><center><i class="icofont icofont-paper"> Detail</i>'.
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
        $nama = Str::substr($request->nama, 0, 5);
        $table = DB::table('itJenisBersih')
                ->join('itCekPerangkat', 'itCekPerangkat.jenis_id', '=', 'itJenisBersih.id')
                ->where(DB::raw("SUBSTRING(itJenisBersih.nama, 1, 50)"), 'like', $nama.'%')
                ->get();

                // $nama = Str::substr($request->nama, 0, 5);
                // $table = DB::table('itJenisBersih')
                //         ->join('itCekPerangkat', 'itCekPerangkat.jenis_id', '=', 'itJenisBersih.id')
                //         ->where("itJenisBersih.nama",  "LIKE", "%.$nama.%")
                //         ->get();
        return DataTables::of($table)
            
            ->make(true);

    }

    public function tableDetailMaintenance(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = DB::table('itMaintenanceDetail')
                ->where('maintenance_id',  $request->id)
                ->get();
                return $data;
    }


    public function clear(Request $request)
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
            $this->response = Inputaset::where('maintenance', '=', 1)
                                ->update([
                                    'maintenance' => 0
                                ]);
            $this->message = "Data berhasil reset";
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


    


