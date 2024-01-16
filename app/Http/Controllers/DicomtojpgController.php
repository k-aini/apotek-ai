<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\BarangUnit;
use App\Models\Prosesdicom;
use App\Models\Groups;
use Exception;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

use Selective\ImageType\ImageType;

class DicomtojpgController extends Controller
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
        return view('k-dicom.dicomtojpg.index', []);
    }

    public function formUpload(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Prosesdicom::where('id', $request->id)->first();
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890!@#$%^&*()-=_+';
        $randomString = '';
        $length = 20;
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }

        return view('k-dicom.dicomtojpg.form', [
            'url' => url('/dicomreader/uploadData'),
            'rand' => $randomString,
        ]);
    }

    public function formProses(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('k-dicom.dicomtojpg.proses', [
            'url' => url('/dicomreader/prosesData'),
        ]);
    }

    public function prosesData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            DB::beginTransaction();

            $this->response = Prosesdicom::create([
                'id_trans'      => $request->id_trans,
                'id_pasien'     => $request->id_pasien,
                'namapasien'    => $request->namapasien,
                'tgl_masuk'     => $request->tgl_masuk,
                'created_by'    => Auth::user()->username,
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

    public function uploadData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id_unit_barang'      => 'required|numeric',
                'nama_unit_barang'    => 'required',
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

            $this->response = BarangUnit::where('id', '=', $request->id_unit_barang)->update([
                'nama'    => $request->nama_unit_barang,
                'user_edit'=>auth::user()->name,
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

    public function prosesDicom(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            // Jalankan skrip Python dengan data yang diterima
            $output = shell_exec("python ".public_path('apiorthanc.py')." $request->norm $request->notrans $request->namapasien");

            return response()->json(['output' => $output]);
                    
            // DB::beginTransaction();
            // $this->response = Prosesdicom::where('id', '=', $request->id)->update([
            //     'token'         => $request->random_string,
            //     'updated_by'    =>auth::user()->username,
                
            // ]);
            // DB::commit();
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
            $this->response = Prosesdicom::where('id', '=', $request->id)->delete();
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

    public function showSeries(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
            $apiUrl     = 'http://53.2.0.210:8042/series';
            $username   = 'KSHSEMARANG';
            $password   = 'Ksh3sm12g';
            $series     = $array = explode(",", $request->series);
        
            $credentials = base64_encode($username . ':' . $password);
            $data        = [];
            foreach ($series as $key => $r) {
                $ch = curl_init($apiUrl.'/'.$r);
    
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                    'Authorization: Basic ' . $credentials,
                ));

                $response = curl_exec($ch);
                $res      = json_decode($response, true);

                array_push($data, $res);
                curl_close($ch);
            }

        return DataTables::of($data)
            ->make(true);
    }

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

            $apiUrl1 = 'http://53.2.0.210:8042/studies';
            $username = 'KSHSEMARANG';
            $password = 'Ksh3sm12g';
    
            $credentials = base64_encode($username . ':' . $password);
    
            $ch = curl_init($apiUrl1);
    
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization: Basic ' . $credentials,
            ));
    
            $response = curl_exec($ch);
            $res = json_decode($response, true);

            curl_close($ch);
            $study = [];
            $series = [];
            foreach ($res as $key => $r) {
                $ch1= curl_init('http://53.2.0.210:8042/studies/'.$r);
    
                curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch1, CURLOPT_HTTPHEADER, array(
                    'Authorization: Basic ' . $credentials,
                ));

                $response1 = curl_exec($ch1);
                $res1 = json_decode($response1, true);

                array_push($study, $res1);
            }

        return DataTables::of($study)
            ->make(true);
    }

    public function tableProses(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $user = Auth::user();
        $group = Groups::where('id', $user->group_id)->first();
        if ($group->id == 1) {
            $data = DB::connection('sqlsrv2')->table('RAD_HASIL')->select('MRHNO_TRANSAKSI', 'MRHKD_PASIEN', 'MRHTGL_MASUK', 'NAMAPASIEN')->join('PASIEN', 'KD_PASIEN', '=', 'MRHKD_PASIEN')->groupBy('MRHNO_TRANSAKSI', 'MRHKD_PASIEN', 'MRHTGL_MASUK', 'NAMAPASIEN')->get();
        }
        else{
            $data = DB::connection('sqlsrv2')->table('RAD_HASIL')->select('MRHNO_TRANSAKSI', 'MRHKD_PASIEN', 'MRHTGL_MASUK', 'NAMAPASIEN')->join('PASIEN', 'KD_PASIEN', '=', 'MRHKD_PASIEN')->groupBy('MRHNO_TRANSAKSI', 'MRHKD_PASIEN', 'MRHTGL_MASUK', 'NAMAPASIEN')->where('MRHTGL_MASUK', '=', date('Y-m-d'))->get();
        }
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                            '<a onclick="prosesdata(\'' . $data->MRHNO_TRANSAKSI . '\')" class="btn btn-sm btn-info" title="Klik untuk proses data"><center><i class="icofont icofont-verification-check"></i></center></a>';
                        '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }
}
