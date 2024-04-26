<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Exception;
use App\Models\RAD_BACA;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class ExplorerOrthancController extends Controller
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
        return view('k-dicom.explorer.index', []);
    }

    public function formDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $apiUrl      = 'http://53.2.0.210:8042/series';
        $username    = 'KSHSEMARANG';
        $password    = 'K5hT!gaSm$g';
        $credentials = base64_encode($username . ':' . $password);

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Basic ' . $credentials,
        ));
    
        $response = curl_exec($ch);
        $res = json_decode($response, true);
        curl_close($ch);

        $data = [];
        $studies = [];
        $patient = [];
        foreach ($res as $key => $r) {
            $ch1 = curl_init('http://53.2.0.210:8042/series/' . $r);
            curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch1, CURLOPT_HTTPHEADER, array(
                'Authorization: Basic ' . $credentials,
            ));
            $response1 = curl_exec($ch1);
            $res1 = json_decode($response1, true);
            curl_close($ch1);

            if($res1['ParentStudy'] == $request->id){
                $data[] = $res1;

                $ch2 = curl_init('http://53.2.0.210:8042/series/' . $r. '/patient');
                curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch2, CURLOPT_HTTPHEADER, array(
                    'Authorization: Basic ' . $credentials,
                ));
                $response2 = curl_exec($ch2);
                $res2 = json_decode($response2, true);
                curl_close($ch2);
                $patient[] = $res2;

                $ch3 = curl_init('http://53.2.0.210:8042/series/' . $r. '/study');
                curl_setopt($ch3, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch3, CURLOPT_HTTPHEADER, array(
                    'Authorization: Basic ' . $credentials,
                ));
                $response3 = curl_exec($ch3);
                $res3 = json_decode($response3, true);
                curl_close($ch3);
                $studies[] = $res3;
            }
        }

        $reader = DB::table('TTD_DRRAD')->get();

        return view('k-dicom.explorer.form', [
            'url' => url('/explorer/insertData'),
            'id' => $request->id,
            'data' => $data,
            'patient' => $patient,
            'studies' => $studies,
            'reader' => $reader,
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'idStud'     => 'required',
                'idPat'     => 'required',
                'uidStud'     => 'required',
                'dokBaca'     => 'required',
                'tempPil'     => 'required',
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

            $this->response = RAD_BACA::create([
                'idStuBaca'         => $request->idStud,
                'idStuLongBaca'     => $request->uidStud,
                'stuNmBaca'         => $request->nmStud,
                'stuDateBaca'       => $request->dtStud,
                'stuInstanBaca'     => $request->inStud,
                'stuBirthDateBaca'  => $request->brtStud,
                'patIdBaca'         => $request->idPat,
                'patNmBaca'         => $request->patNm,
                'tempIdBaca'        => $request->tempPil,
                'tempBaca'          => $request->template,

                'readed_by'         => $request->dokBaca,
                'created_by'        => auth::user()->username,
                'last_updated'      => now(),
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $apiUrl      = 'http://53.2.0.210:8042/studies';
        $username    = 'KSHSEMARANG';
        $password    = 'K5hT!gaSm$g';
        $credentials = base64_encode($username . ':' . $password);

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Basic ' . $credentials,
        ));
    
        $response = curl_exec($ch);
        $res = json_decode($response, true);
        curl_close($ch);

        $data = [];
        foreach ($res as $key => $r) {
            $ch1 = curl_init('http://53.2.0.210:8042/studies/' . $r);
            curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch1, CURLOPT_HTTPHEADER, array(
                'Authorization: Basic ' . $credentials,
            ));
            $response1 = curl_exec($ch1);
            $res1 = json_decode($response1, true);
            curl_close($ch1);
        
            $ch2 = curl_init('http://53.2.0.210:8042/studies/' . $r . '/series');
            curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch2, CURLOPT_HTTPHEADER, array(
                'Authorization: Basic ' . $credentials,
            ));
            $response2 = curl_exec($ch2);
            $res2 = json_decode($response2, true);
            curl_close($ch2);
        
            $data[$r] = [
                'study' => $res1,
                'series' => $res2,
            ];
        }

        $dataexist = RAD_BACA::all();
        return DataTables::of($data)
            ->addColumn('btn', function ($data) use ($dataexist) {
                $study = $data['study'];
                $series = $data['series'];

                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="BACA HASIL ALAT"' .
                    ' data-post-id="' . $study['ID'] . '"' .
                    ' data-action-url="explorer/formDetail"' .
                    ' data-bs-target="#form-modal">' .
                    '<i class="icofont icofont-ui-check"></i>' .
                    '</button>' .
                    '</div>' .
                    '</center>';

                $isRead = $dataexist->contains('idStuBaca', $study['ID']);

                if ($isRead) {
                    $btn = 'Readed by ' . $dataexist->where('idStuBaca', $study['ID'])->first()->readed_by;
                }

                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }
}
