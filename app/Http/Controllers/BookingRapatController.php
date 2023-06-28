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
use App\Models\BookingRapat;

use App\Models\User;
use App\Models\Groups;
use Exception;
use Session;
use Yajra\DataTables\DataTables;

class BookingRapatController extends Controller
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
        if($group->id == 3 || $group->id == 4 || $group->id == 1 ||$group->id == 6){ 
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }
        

        return view('rapat.booking.index', [
            'validasi' => $validasi,

            'url2' => url('/inputlogistik/insertQty'),

        ]);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('rapat.booking.form', [
            'url' => url('/bookingrapat/insertData'),
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = BookingRapat::where('id', $request->id)->first();
        return view('rapat.booking.form', [
            'url' => url('/bookingrapat/updateData'),
            'data' => $data,
            'editdata' => 1,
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
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'jenis_rapat'           => 'required',
                'tgl_rencana'           => 'required',
                'jam_mulai'             => 'required',
                'jam_selesai'           => 'required',
                'pic'                   => 'required',
                'id_ruangan'            => 'required',
                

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
            $tgl1 = $request->tgl_rencana;
            $parts = explode('-', $tgl1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);


            $this->response = BookingRapat::create([
                'jenis_rapat'                   => $request->id_jenis_rapat,
                'id_ruangan'                    => $request->id_ruangan,
                'tgl'                           => $tgl,               
                'jam_mulai'                     => $request->jam_mulai,
                'jam_selesai'                   => $request->jam_selesai,
                'pic'                           => $request->pic,
                'created_by'                    => Auth::user()->username,
                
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
                'brgJenis'          => 'required',
                'unit'              => 'required',
                'brgTerima'         => 'required',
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

            $brgTerima1 = $request->brgTerima;
                        $parts = explode('-', $brgTerima1);
                        if (count($parts) === 3) {
                            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
                            $tgl = date_create_from_format('Y-m-d', $formattedTgl);
                            if ($tgl !== false) {
                                
                            } else {
                                
                                $tgl = $request->brgTerima; 
                                // ...
                            }
                        } else {
                            $tgl = $request->brgTerima; 
                            
                        }

            $this->response = Inputlogistik::where('brgId', '=', $request->brgId)->update([
                'brgKode'                  => $request->brgKode,
                'brgNama'                  => $request->brgNama,               
                'brgMerk'                  => $request->brgMerk,
                'brgTipe'                  => $request->brgTipe,
                'brgSN'                    => $request->brgSN,
                'brgSatuan'                => $request->brgSatuan,
                'brgJenis'                 => $request->brgJenis,
                'brgUnit'                  => 0,
                'created_by'               => Auth::user()->username,
            ]);

            $this->response = Logistik_masuk::where('id', '=', $request->id_masuk)->update([
                'brgKode'                  => $request->brgKode,
                'brgTanggalTerima'         => $tgl,
                'qty'                      =>  $request->brgStok,
                'brgGaransi'               => $request->brgGaransi,
                'brgSupp'                  => $request->brgSupp,
                'brgHarga'                 => $request->brgHarga,
                'brgValidasi'              => 0,
                'created_by'               => Auth::user()->username,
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
            $this->response = BookingRapat::where('id', '=', $request->id)->delete();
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
            $this->response = BookingRapat::where('id', '=', $request->id)->update([
                'approval'          => 1,
                'approval_by'       =>Auth::user()->name,
                'updated_by'        => Auth::user()->username,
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
         $data = BookingRapat::select('*')
         ->with(['jenisrapat', 'ruangrapat'])
         ->get();     
     
        return DataTables::of($data) 


        ->addColumn('status', function ($data) {
            if($data->approval == 0){
                $status = '<center>' .
                            '<td>Belum di ACC Sekertaris</td>'.
                         '</center>';
            }
            else if($data->approval == 1){
                $status = '<center>' .
                            '<td>Sudah ACC</td>'.
                        '</center>';
            }
            return $status;
                
        })


            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="clickedit(event)" style="color:white;"'.
                    ' data-bs-toggle="modal"' .
                    ' data-title="Edit Data"' .
                    ' data-post-id="' . $data->id . '"' .   
                    ' data-action-url="bookingrapat/formEdit/"' .
                    ' data-bs-target="#form-modal" class="btn btn-sm btn-success"><center><i class="icofont icofont-edit"></i></center></a>'.
                    '<a onclick="deleteData(\'' . $data->id . '\');" class="btn btn-sm btn-danger" ;"><center><i class="icofont icofont-trash"></i></center></a>'.
                    '</div>' .
                    '</center>';


                    
                return $btn;
            })
            ->rawColumns(['status','btn'])

            ->make(true);
    }

    public function tableValidasi(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }


        $data = BookingRapat::where('approval', '=', 0)
                ->with(['jenisrapat', 'ruangrapat'])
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


    public function insertQty(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'logistik_id'       => 'required',
                'qty'               => 'required',
                'brgTanggalTerima'  => 'required',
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

            $brgTerima1 = $request->brgTanggalTerima;

            $parts = explode('-', $brgTerima1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tgl = date_create_from_format('Y-m-d', $formattedTgl);

                    $this->response = Logistik_masuk::create([
                        'brgKode'                  => $request->logistik_id,
                        'brgTanggalTerima'         => $tgl,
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
