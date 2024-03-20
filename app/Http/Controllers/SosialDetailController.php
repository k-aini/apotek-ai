<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\SosialDetail;
use App\Models\Sosial;
use App\Models\SosialSaldo;
use App\Models\SosialDetailSaldo;
use App\Models\BarangSatuan;
use Yajra\DataTables\DataTables;
use Exception;
use Illuminate\Validation\Rule;

class SosialDetailController extends Controller
{
    //
    protected $message = 'Data berhasil di proses';
    protected $res_code = 200;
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
        return view('sosial.sosial-detail.index', []);
    }

    public function formAdd(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('sosial.sosial-detail.form', [
            'url' => url('/sosialDetail/insertData'),
            'sosial' => Sosial::where('aktif', 1)->get(),
        ]);
    }

    public function formEdit(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = SosialDetail::where('id', $request->id)->first();
        return view('sosial.sosial-detail.form', [
            'url'           => url('/sosialDetail/updateData'),
            'stat'          => $this->stat,
            'data'          => $data,
        ]);
    }

    public function formApp(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('sosial.sosial-detail.formApp', [
            'url'           => url('/sosialDetail/approveData')
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'unit_id'   => 'required',
                'jumlah'    => 'required',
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

            $unitnama=sosial::where('id',$request->sosial_id)->first();;

            $this->response = SosialDetail::create([
                'unit_id'              => $request->unit_id,
                'sosial_id'            => $request->sosial_id,
                'sosial_nama'          => $unitnama->nama,
                'jumlah'               => $request->jumlah,
                'created_by'           => Auth::user()->name,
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

    public function updateData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nama' => ['required', 'string', 'max:255', Rule::unique('gizimenu')->ignore($request->id)],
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
            $harga_jual = floatval(str_replace(',', '', $request->harga_jual));
            $hpp = floatval(str_replace(',', '', $request->hpp));
            $this->response = SosialDetail::where('id', '=', $request->id)->update([
                'nama'              => $request->nama,
                'satuan'            => $request->satuan,
                'stat'              => $request->stat,
                'hpp'               => $hpp,
                'margin'            => ($harga_jual - $hpp),
                'harga_jual'        => $harga_jual ,
            ]);

            $this->message = "Data berhasil diupdate";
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
            $this->response = SosialDetail::where('id', '=', $request->id)->delete();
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

    public function validasiPenyerahan(Request $request)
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
                $this->res_code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], $this->res_code);
            }
            DB::beginTransaction();

        
            $this->response = Sosial::where('id', '=', $request->id)->update([
                'aktif'            => 2,
                'updated_by'        => Auth::user()->username,
            ]);

            $this->response = SosialDetail::where('sosial_id', '=', $request->id)->update([
                'diserahkan_by'       => Auth::user()->name,
                'diserahkan_at'       => date('Y-m-d'),
                'updated_by'        => Auth::user()->username,
            ]);

            $this->message = "Data berhasil divalidasi";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], $this->res_code);
    }

    public function validasiPenerimaan(Request $request)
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
                $this->res_code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => errorValidasi($validator->errors()),
                        'code' => $this->res_code,
                    ),
                    'response' => $errors,
                ], $this->res_code);
            }
            DB::beginTransaction();

            $this->response = Sosial::where('id', '=', $request->id)->update([
                'aktif'            => 0,
                'updated_by'        => Auth::user()->username,
            ]);
            $this->response = SosialDetail::where('sosial_id', '=', $request->id)->update([
                'diterima_by'       => Auth::user()->name,
                'diterima_at'       => date('Y-m-d'),
                'updated_by'        => Auth::user()->username,
            ]);
            $cek = SosialSaldo::first();
                if (!$cek) {
                    $this->response = SosialSaldo::create([
                        'saldo' => $request->jumlah,
                        'created_by' => Auth::user()->name,
                    ]);
                } else {
                    $this->response = $cek->update([
                        'saldo' => $request->jumlah + $cek->saldo,
                        'created_by' => Auth::user()->name,
                    ]);
                }
            $this->response = SosialDetailSaldo::create([
                'pendapatan'    => $request->jumlah,
                'pengeluaran'   =>0,
                'created_by'    => Auth::user()->name,
                'updated_by'    => Auth::user()->name,
                'ket'           =>'Dana Dari ='.$request->nama
            ]);
                



            $this->message = "Data berhasil divalidasi";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->res_code = 202;
        }


        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->res_code,
            ),
            'response' => $this->response,
        ], $this->res_code);
    }

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        $cek = SosialDetail::with(['unit', 'sosial']);

            if ($user->unit == 1 || $cek->first()->created_by == $user->name) {
                $table = SosialDetail::with(['unit', 'sosial']);
            } else {
                $table = SosialDetail::with(['unit', 'sosial'])
                                    ->where('unit_id', $user->unit);
            }       
        return DataTables::of($table)
        ->addColumn('btn', function ($data)  
        {
            if (Auth::user()->unit==1||$data->created_by==Auth::user()->name){
                if($data->sosial->aktif==0){
                    $btn='Dana Sudah Diterima ';
                }
                else if($data->sosial->aktif==2){
                    $btn='Dana Sudah Diserahkan ';
                }
                else{
                    $btn = '<center>' .
                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<button class="btn btn-info btn-sm"' .
                        ' data-bs-toggle="modal"' .
                        ' data-title="Edit Data : ' . $data->nama . '"' .
                        ' data-post-id="' . $data->id . '"' .
                        ' data-action-url="sosialDetail/formEdit"' .
                        ' data-bs-target="#form-modal">' .
                        'Edit' .
                        '</button>' .

                        '<button class="btn btn-danger btn-sm"' .
                        ' onclick="deleteData(\'' . $data->id . '\');">' .
                        'Hapus' .
                        '</button>' .
                        '</div>' .
                        '</center>';
                }
            }
            else{
                $btn='';
            }
                return $btn;
        })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tableApp(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $data =DB::table('vwSosialJumlah')
                ->get();



        return DataTables::of($data)
        
            ->addColumn('checkbox', function ($data) {
                if ($data->aktif == 1) {
                    $checkbox = '<center>' .
                        '<a onclick="validasiPenyerahan(\'' . $data->sosial_id . '\')" class="btn btn-sm btn-success" title="Klik untuk Penyerahan" <center><i class="icofont icofont-verification-check">Penyerahan Dana</i></a>';
                    
                } 
                else if ($data->aktif == 2) {
                    $checkbox = '<center>' .
                                '<a onclick="validasiPenerimaan(\'' . $data->sosial_id . '\', ' . $data->jumlah . ', \'' . $data->nama . '\')" class="btn btn-sm btn-primary" title="Klik untuk Penerimaan"> <i class="icofont icofont-verification-check">Penerimaan Dana</i></a> </center>';
                }
                
                else {

                    $checkbox = '<a href="javascript:void(0);" class="badge badge-success">Sudah DiConfirm</a>';
                }
                return $checkbox;
            })
            ->rawColumns(['valueket','suket2', 'checkbox'])
            ->make(true);
    }


}
