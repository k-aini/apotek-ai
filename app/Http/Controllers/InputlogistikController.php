<?php

namespace App\Http\Controllers;

use App\CustomClass\CodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\VwInputlogistik;
use App\Models\Inputlogistik;
use App\Models\Logistik_masuk;

use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class InputlogistikController extends Controller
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
        $group = Groups::where('id', $user->group_id)->first();
        if($group->name == 'LOGISTIK' || $group->name == 'Admin' || $group->name == 'Administrator'){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        

        return view('logistik.inputlogistik.index', [
            'validasi' => $validasi,

            'url2' => url('/inputlogistik/insertQty'),

        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('logistik.inputlogistik.form', [
            'url' => url('/inputlogistik/insertData'),

            'editdata' => 0,
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = VwInputlogistik::where('brgId', $request->id)->first();
        return view('logistik.inputlogistik.form', [
            'url' => url('/inputaset/updateData'),
            'data' => $data,
            'editdata' => 1,
        ]);
    }

    public function formValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = VwInputlogistik::where('brgValidasi', '=', 0)->get();
        return view('logistik.inputlogistik.validasi', [
            'url' => url('/inputlogistik/validasiData'),
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'brgJenis'          => 'required',
                'brgUnit'           => 'required',
                'brgTerima'  => 'required',
                'brgNama'           => 'required',
                'brgMerk'           => 'required',
                'brgTipe'           => 'required',
                'brgSN'             => 'required',
                'brgGaransi'        => 'required',

                'brgHarga'          => 'required',               
                'brgSupp'           => 'required',
                'brgKode'           => 'required',
                'brgStok'           => 'required',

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

            $this->response = Inputlogistik::create([
                'brgKode'                  => $request->brgKode,
                'brgNama'                  => $request->brgNama,               
                'brgMerk'                  => $request->brgMerk,
                'brgTipe'                  => $request->brgTipe,
                'brgSN'                    => $request->brgSN,
                //'brgStok'                  => $request->brgStok,
                'brgStok'                  => 0,
                'brgSatuan'                  => $request->brgSatuan,
                'brgJenis'               => $request->brgJenis,
                'brgUnit'                => $request->brgUnit,
                'brgHarga'               => $request->brgHarga,
                'brgValidasi'            => 0,
                'created_by'             => Auth::user()->username,
            ]);

            $this->response = Logistik_masuk::create([
                'brgKode'                  => $request->brgKode,
                'brgTanggalTerima'         => $request->brgTerima,
                'qty'                      =>  $request->brgStok,
                'brgGaransi'               => $request->brgGaransi,
                'brgSupp'                  => $request->brgSupp,
                'brgHarga'               => $request->brgHarga,

                'brgValidasi'            => 0,
                'created_by'             => Auth::user()->username,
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
                'brgId'             => 'required|numeric',
                'brgJenis'          => 'required',
                'brgUnit'           => 'required',
                'brgTerima'  => 'required',
                'brgNama'           => 'required',
                'brgMerk'           => 'required',
                'brgTipe'           => 'required',
                'brgSN'             => 'required',
                'brgGaransi'        => 'required',
                'brgHarga'          => 'required',

                'brgSupp'           => 'required',
                'brgKode'           => 'required',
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

            $this->response = Inputlogistik::where('brgId', '=', $request->brgId)->update([
                'brgKode'                  => $request->brgKode,
                'brgNama'                  => $request->brgNama,
                'brgTanggalTerima'         => $request->brgTerima,
               
                'brgMerk'                  => $request->brgMerk,
                'brgTipe'                  => $request->brgTipe,
                'brgSN'                    => $request->brgSN,
                'brgStok'                    => $request->brgStok,

                'brgGaransi'               => $request->brgGaransi,

                'brgJenis'               => $request->brgJenis,
                'brgUnit'                => $request->brgUnit,
                'brgSupp'                => $request->brgSupp,

                'brgHarga'               => $request->brgHarga,
                'brgSudahMutasi'         => 0,
                'brgValidasi'            => 0,
                'updated_by'             => Auth::user()->username,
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
            $this->response = Inputlogistik::where('brgId', '=', $request->id)->delete();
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


            //update validasi logistik masuk
            $this->response = Logistik_masuk::where('id', '=', $request->id2)->update([
                'brgValidasi' => 1,
                'updated_by'  => Auth::user()->username,
            ]);
   
            //update stock di tabel logistik
                    $datastocklama = Inputlogistik::select('brgStok')
                    ->whereRaw(" brgId  ='".$request->id."'")
                    ->first();
                   // $a=$datastocklama;
            $datastockmasuk = Logistik_masuk::select('qty')
                    ->whereRaw(" id  ='".$request->id2."'")
                    ->first(); 
            
                    $datastockbaru = $datastocklama->brgStok + $datastockmasuk->qty;

            $this->response = Inputlogistik::where('brgId', '=', $request->id)->update([
                'qty'           => $datastockbaru,
                'brgStok'       => $datastockbaru ,
                'updated_by'    => Auth::user()->username,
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

        /**$data = VwInputlogistik::with(['jenis', 'unit', 'supplier','logistik_masuk']);
        if((Auth::user()->group_id==6)  )
        {
            $data->whereRaw(" brgValidasi  ='1'");
       }
       */
         $data = VwInputlogistik::select('brgvalidasi','nama','brgKode','brgNama','brgMerk','brgTipe',
                        DB::raw('SUM(brgStok) as brgStok'),'image', 
                        DB::raw('SUM(brgHarga) as brgHarga'),
                        DB::raw('SUM(qty) as qty')) 
                        ->with(['jenis', 'unit', 'supplier', 'logistik_masuk'])
                        ->groupBy('brgKode', 'brgvalidasi','nama','brgNama','brgMerk','brgTipe','image'); 
     
        return DataTables::of($data) 

        
        


        ->addColumn('image', function ($data) {
           // $url= asset('storage/'.$data->image);
           $url = !empty($data->image) ? asset("storage/image/$data->image") : asset("storage/image/image-14.png") ;
           $image = '<img src="'.$url.'" border="0" width="40" class="img-rounded" align="center" />';
            return $image;
        })

        ->addColumn('status', function ($data) {
            if($data->brgvalidasi == 0){
                $status = '<center>' .
                            '<td>Belum di validasi K.Unit</td>'.
                         '</center>';
            }
            else if($data->brgvalidasi == 1){
                $status = '<center>' .
                            '<td>Sudah Validasi</td>'.
                        '</center>';
            }
            return $status;
            
        })


            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="clickedit(event)" style="color:green;margin-right: 10px;"'.
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .

                    ' data-post-id="' . $data->brgId . '"' .    

                    ' data-action-url="inputlogistik/formEdit/"' .
                    ' data-bs-target="#form-modal"><center><i class="icofont icofont-edit"></i></center></a>'.
                    '<a onclick="deleteData(\'' . $data->brgId . '\');" style="color:red;"><center><i class="icofont icofont-trash"></i></center></a>'.
                    '</div>' .
                    '</center>';


                    
                return $btn;
            })
            ->rawColumns(['image','status','btn'])

            ->make(true);
    }

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }


        $data = VwInputlogistik::where('brgValidasi', '=', 0)
                ->with(['jenis', 'unit', 'supplier','logistik_masuk']);

        return DataTables::of($data)
            ->addColumn('checkbox', function ($data) {
                $checkbox = '<center>' .
                                '<a onclick="validasiData(\'' . $data->brgId . '\',\''.$data->id_masuk.'\')" style="color:green;margin-right: 10px;"<i class="icofont icofont-checked"></i></a>'.

                            '</center>';
                return $checkbox;
            })
            ->rawColumns(['checkbox'])
            ->make(true);
    }


    public function insertQty(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'logistik_id'       => 'required',
                'qty'               => 'required',
                'brgTanggalTerima'         => 'required',
                'garansi'           => 'required',
                'supplier'          => 'required',
                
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

                    $this->response = Logistik_masuk::create([
                        'brgKode'                  => $request->logistik_id,
                        'brgTanggalTerima'         => $request->brgTanggalTerima,
                        'qty'                       => $request->qty,
                        'brgGaransi'               => $request->garansi,
                        'brgSupp'                => $request->supplier,
                        'brgHarga'               => $request->brgHarga,
                        'brgValidasi'            => 0,
                        'created_by'             => Auth::user()->username,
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

}
