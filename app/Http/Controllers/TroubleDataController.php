<?php

namespace App\Http\Controllers;
use App\CustomClass\CodeGenerator;
use App\Models\BarangUnit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ItTroubleData;
use App\Models\ItTroubleJenisAplikasi;
use App\Models\ItTroubleFaktor;

use Exception;
use Session;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class TroubleDataController extends Controller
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
        // Controller
        
        //$unit = $user->unit == 1 ? BarangUnit::all() : [];
        $unit = $user->unit == 1 ? BarangUnit::all() : $user->unit;
    
        return view('it.trouble-data.index', [
            'url'                       => url('/troubleData/insertData'),
            'unit'                      => $unit,
            'unitName'                  => $user->unit_name,
            'ItTroubleFaktor'           => ItTroubleFaktor::all(),
            'ItTroubleJenisAplikasi'    => ItTroubleJenisAplikasi::all(),
            'unitname'                  => $user->unit_name,
        ]);
    }
    public function formGambar(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = ItTroubleData::where('kd_trans', $request->id)->first();
        
    
        return view('it.trouble-data.formGambar', [
            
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
                'aplikasi_id'       => 'required',
                'tgl'               => 'required',
                'ket_trouble'       => 'required',
                'tindakan'          => 'required',
                'estimasi'          => 'required',
               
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
            $tglTrouble1 = $request->tgl;

            $parts = explode('-', $tglTrouble1);
            $formattedTgl = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $tglTrouble = date_create_from_format('Y-m-d', $formattedTgl);
            
           
            if(Auth::user()->unit == 1) {
                $unit = $request->unit_id;
                $app=0;
            } else {
                $unitcek = BarangUnit::where('nama', '=', $request->unit_id)->first();
                $unit = $unitcek->id;
                $app=1;
            }
            
            
            

            if ($request->id) {
                
                $exist = ItTroubleData::where('kd_trans', $request->id)->first();
                
                $this->response =ItTroubleData::where('kd_trans', $request->id)->update([
                    'aplikasi_id'               => $request->aplikasi_id,
                    'unit_id'                   => $unit ,
                    'ket_trouble'               => $request->ket_trouble,
                    'approval'                  => $app,
                    'tindakan'                  => $request->tindakan,
                    'estimasi'                  => $request->estimasi,
                    'tanggal'                   => $tglTrouble,
                    'faktor_id'                 => $request->faktor_id,
                    'image'                     => $request->gambar,
                    'created_by'                => Auth::user()->name,
                    'tindakan_by'               => Auth::user()->name,
                    
                ]);
                $this->uploadImage($exist->kd_trans, $request);
                $this->message = "Data berhasil diubah";
            } else {
                
                $this->response = ItTroubleData::create([
                    'kd_trans'                  =>now()->format('Ymd-His'),
                    'aplikasi_id'               => $request->aplikasi_id,
                    'unit_id'                   => $unit ,
                    'approval'                  => $app,
                    'ket_trouble'               => $request->ket_trouble,
                    'tindakan'                  => $request->tindakan,
                    'estimasi'                  => $request->estimasi,
                    'tanggal'                   => $tglTrouble,
                    'faktor_id'                 => $request->faktor_id,
                    'image'                     => $request->gambar,
                    'created_by'                => Auth::user()->name,
                    'tindakan_by'               => Auth::user()->name,
                ]);
                $this->uploadImage($this->response->kd_trans, $request);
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
                'tindakan'      => $request->tindakan,
                'estimasi'      => $request->estimasi,
                'tanggal'       => $tglTrouble,
                'jenis_trouble' => $request->jenis_trouble,
                'image'         => $request->gambar,
                'created_by'    => Auth::user()->name,
                'tindakan_by'   => Auth::user()->name,
            ];

            ItTroubleData::where('id', $request->id)->update($updatedData);
            
            $this->response = ItTroubleData::find($request->id);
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
            $this->response = ItTroubleData::where('kd_trans', $request->id)
                ->update([
                    'approval'                  => 2,
                    'status'                    => 2,
                    'approval_by'               => Auth::user()->name,
                    'approval_at'               => date('Y-m-d H:i:s'),
                    'updated_by'                => Auth::user()->name,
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
        $table = ItTroubleData::with(['aplikasi','unit','faktor']);
       }
       else{
        $table = ItTroubleData::with(['aplikasi','unit','faktor'])
                            ->where('unit_id',$user->unit);
       }
           
       
        
        return DataTables::of($table)
        ->addColumn('image', function ($data) {
            $url = !empty($data->image) ? asset("storage/itTroubleData/$data->image") : asset("storage/image/image-14.png");
            $image = '<a href="#" data-bs-toggle="modal" data-title="View Gambar" data-post-id="' . $data->kd_trans . '" data-action-url="troubleData/formGambar" data-bs-target="#form-modal">';
            $image .= '<img src="' . $url . '" border="0" width="40" class="img-rounded" align="center" />';
            $image .= '</a>';
            return $image;
        })

            ->addColumn('keterangan', function ($data) {
            
                if ($data->approval == 0) {
                    $keterangan = '<center>' .
                        '<td>Pengerjaan oleh IT</td>' .
                        '</center>';
                } 
                else {
                    $keterangan = '<center><td> Selesai</td></center>';
                }
                return $keterangan;
            })
            

            ->addColumn('btn', function ($data) {
                $user = Auth::user();
                $btn = '';
            
                if ($user->group_id == 1 ) {
                    if ($data->approval == 0||$data->approval == 1) {
                        $btn .= '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<button class="btn btn-info btn-sm btn-edit">' .
                            'Edit' .
                            '</button>' .
                            '<button class="btn btn-danger btn-sm"' .
                            ' onclick="deleteData(\'' . $data->kd_trans . '\');">' .
                            'Hapus' .
                            '</button>' .
                            '</div>' .
                            '</center>' .
                            '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<a onclick="approvedata(\'' . $data->kd_trans . '\');" class="btn btn-sm btn-success" title="Selesai"><center><i class="icofont icofont-verification-check">Selesai</i></center></a>' .
                            '</center>'. 
                            '</div>';
                    }
                      else {
                        $btn = 'Selesai';
                    }
                } 
                else if($user->group_id == 8){
                    if ($data->approval == 0) {
                        $btn .= '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                            '<button class="btn btn-info btn-sm btn-edit">' .
                            'Edit' .
                            '</button>' .
                            '<button class="btn btn-danger btn-sm"' .
                            ' onclick="deleteData(\'' . $data->kd_trans . '\');">' .
                            'Hapus' .
                            '</button>' .
                            '</div>' .
                            '</center>' . 
                            '</div>';
                    } 
                    else if($data->approval == 1){
                        $btn .= '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata(\'' . $data->kd_trans . '\');" class="btn btn-sm btn-success" title="Selesai"><center><i class="icofont icofont-verification-check">Selesai</i></center></a>' .
                                '</center>'. 
                                '</div>';
                    }
                      else {
                        $btn = 'Selesai';
                    }
                }
                else {
                    if ($data->approval == 0) {
                        $btn .= '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="approvedata(\'' . $data->kd_trans . '\');" class="btn btn-sm btn-success" title="Selesai"><center><i class="icofont icofont-verification-check">Selesai</i></center></a>' .
                                '</center>'. 
                                '</div>';
                    }
                    else if($data->approval == 1){
                        $btn='menunggu approval IT';
                    }
                     else {
                        $btn = 'Selesai';
                    }
                }
            
                return $btn;
            })
            

            ->rawColumns(['image','btn','keterangan'])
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
            $this->response = ItTroubleData::where('kd_trans', '=', $request->id)->delete();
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
                    $filename   = 'trouble-'. $id .'.'. $file->getClientOriginalExtension();
                    $image      = $filename;
                    $path       = public_path('storage/itTroubleData'); 
                    $file->move($path, $filename);
                }

                ItTroubleData::where('kd_trans', '=', $id)->update([
                    'image' =>  $image,
                ]);
            }
        }
    }



    

    

  
}
