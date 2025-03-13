<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Exception;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\RAD_BACA;
use App\Models\RAD_LINKS;
use App\Models\RE_ERM_RAD_IMAGE;
use App\Models\TEMP_IMPORTDATA;
use App\Models\RAD_HASIL;
use App\Models\vwRAD_HASIL;
use Yajra\DataTables\DataTables;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Crypt;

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
        $user = Auth::user();
        if($user->group_id == 1 || $user->group_id == 8 || $user->group_id == 19){
            $validasi = 1;
        }
        else{
            $validasi = 0;
        }

        return view('k-dicom.explorer.index', [
            'url' => url('/explorer/printData'),
            'val'   =>$validasi
        ]);
    }

    public function formDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data       = TEMP_IMPORTDATA::where('TEMP_ID', $request->id)->first();
        $reader     = DB::table('TTD_DRRAD')->get();

        $apiUrl = "http://53.2.0.2:8042/studies/{$data['TEMP_STUD']}";
        $credentials = base64_encode('KSHSEMARANG:K5hT!gaSm$g');

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $credentials,
        ])->get($apiUrl)->json();

        if($response){
            $apiseries = "http://53.2.0.2:8042/studies/{$data['TEMP_STUD']}/series";

            $serieslist = Http::withHeaders([
                'Authorization' => 'Basic ' . $credentials,
            ])->get($apiseries)->json();

        }

        return view('k-dicom.explorer.form', [
            'url' => url('/explorer/insertData'),
            'data'          => $data,
            'series'        => $serieslist,
            'reader'        => $reader,
        ]);
    }

    public function cetakPerSeries(Request $request)
    {
        return view('k-dicom.explorer.cetakseries', [
            'url' => url('/explorer/cetakSeries'),
            'id' => $request->id,
        ]);

    }

    public function formKirimLink(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = TEMP_IMPORTDATA::where('TEMP_ID', $request->id)->first();
        return view('k-dicom.explorer.kirimlink', [
            'url' => url('/explorer/sendLink'),
            'data' => $data,
        ]);
    }

    public function getBacaan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'idSer'    => 'required',
                'idStud'    => 'required',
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
            // $this->response = RAD_BACA::where('idStuBaca', $request->idStud)->where('idSerBaca', $request->idSer)->first();
            $this->response = RAD_BACA::where('idSerBaca', $request->idSer)->first();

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

    public function importData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();
            $apiUrl = 'http://53.2.0.2:8042/studies';
            $credentials = base64_encode('KSHSEMARANG:K5hT!gaSm$g');

            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $credentials,
            ])->get($apiUrl)->json();

            if ($response) {
                foreach ($response as $studyId) {
                    $studyExists = TEMP_IMPORTDATA::where('TEMP_STUD', $studyId)->exists();
                    if ($studyExists) {
                        continue;
                    }

                    $studyDetails = Http::withHeaders([
                        'Authorization' => 'Basic ' . $credentials,
                    ])->get("http://53.2.0.2:8042/studies/{$studyId}")->json();

                    if ($studyDetails) {
                        $patientId = $studyDetails['PatientMainDicomTags']['PatientID'];

                        $seriesList = Http::withHeaders([
                            'Authorization' => 'Basic ' . $credentials,
                        ])->get("http://53.2.0.2:8042/studies/{$studyId}/series")->json();

                        $modality = $seriesList[0]['MainDicomTags']['Modality'] ?? '-';
                        $manufact = $seriesList[0]['MainDicomTags']['Manufacturer'] ?? '-';

                        TEMP_IMPORTDATA::create([
                            'TEMP_STUD'        => $studyId,
                            'TEMP_STUDL'       => $studyDetails['MainDicomTags']['StudyInstanceUID'],
                            'TEMP_TGL_LAHIR'   => $studyDetails['PatientMainDicomTags']['PatientBirthDate'],
                            'TEMP_NAMA'        => $studyDetails['PatientMainDicomTags']['PatientName'],
                            'TEMP_RM'          => $patientId,
                            'TEMP_STUDD'       => $studyDetails['MainDicomTags']['StudyDescription'] ?? $manufact,
                            'TEMP_TGL_STUD'    => $studyDetails['MainDicomTags']['StudyDate'],
                            'TEMP_MODALI'      => $modality,
                            'TEMP_LASTMODIF'   => $studyDetails['MainDicomTags']['StudyTime'],
                            'MADE_BY'          => auth()->user()->username,
                            'MADE_AT'          => now()
                        ]);
                    }
                }
            }

            $this->response = $response;
            $this->message = "Data berhasil diimport";
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->message = errorMessage($e->getMessage());
            $this->code = 202;
        }

        return response()->json([
            'metadata' => [
                'message' => $this->message,
                'code' => $this->code,
            ],
            'response' => $this->response,
        ], $this->code);
    }

    public function generateQR(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            DB::beginTransaction();

            $n_path = public_path("storage/imgPACS/");
            if (!is_dir($n_path)) {
                mkdir($n_path, 0777, true);
            }
            
            $f_barcode = $this->generateQRCode($request->notrans, $request->nomer);
            RAD_BACA::where('idBaca', '=', $request->id)->update([
                'sc_barcode'    => $f_barcode,
            ]);

            $this->response = $request->id;
            $this->message  = "Berhasil Generate";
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

    public function sendLink(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'NO_TRANSAKSI'     => 'required',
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

            $links = [
                // "http://53.2.0.2:8042/ohif/viewer?url=../studies/".$request->ID_STUD."/ohif-dicom-json",
                "http://53.2.0.2:8042/stone-webviewer/index.html?study=".$request->ID_STUDLONG
            ];

            $exist = RAD_LINKS::where('RD_NOTRANSAKSI', $request->TRANS)->where('RD_PRODUKID', $request->KD_PRODUK)->count();
            if($exist > 0){
                RAD_LINKS::where('RD_NOTRANSAKSI', $request->TRANS)->delete();
                foreach($links as $link){
                    $this->response = RAD_LINKS::create([
                        'RD_NOTRANSAKSI'    => $request->TRANS,
                        'RD_KDPASIEN'       => $request->NORM,
                        'RD_PX'             => $request->PATIENTN,
                        'RD_TGLSTUD'        => $request->TGL_STUD,
                        'RD_PRODUKID'       => $request->KD_PRODUK,
                        'RD_PRODUKN'        => $request->PRODUKN,
                        'RD_LINKS'          => $link
                    ]);
                }
            }
            else{
                foreach($links as $link){
                    $this->response = RAD_LINKS::create([
                        'RD_NOTRANSAKSI'    => $request->TRANS,
                        'RD_KDPASIEN'       => $request->NORM,
                        'RD_PX'             => $request->PATIENTN,
                        'RD_TGLSTUD'        => $request->TGL_STUD,
                        'RD_PRODUKID'       => $request->KD_PRODUK,
                        'RD_PRODUKN'        => $request->PRODUKN,
                        'RD_LINKS'          => $link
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
            'metadata' => array(
                'message' => $this->message,
                'code' => $this->code,
            ),
            'response' => $this->response,
        ], $this->code);
    }

    public function listPasien(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('k-dicom.explorer.listpasien', [
            'url' => url('/explorer/printData'),
        ]);
    }

    public function cetakBill(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('k-dicom.explorer.cetakbill', [
            'urlbill' => url('/explorer/cetakDataBilling'),
        ]);
    }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'idStud'      => 'required',
                'idSerBaca'   => 'required',
                'idPat'       => 'required',
                'uidStud'     => 'required',
                'dokBaca'     => 'required',
                'transBill'   => 'required',
                // 'namaprod'    => 'required',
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
            $hasNum = RAD_BACA::where('idStuBaca', $request->idStud)->where('idSerBaca', $request->idSerBaca)->where('patIdBaca', $request->idPat)->exists();

            if($hasNum){
                $this->response = RAD_BACA::where('idStuBaca', '=', $request->idStud)->where('idSerBaca', $request->idSerBaca)->where('patIdBaca', '=', $request->idPat)->update([
                    'idStuBaca'         => $request->idStud,
                    'idStuLongBaca'     => $request->uidStud,
                    'idSerBaca'         => $request->idSerBaca,
                    'stuNmBaca'         => $request->nmStud,
                    'stuDateBaca'       => $request->dtStud,
                    'stuInstanBaca'     => 'RS Keluarga Sehat III Semarang',
                    'stuBirthDateBaca'  => $request->brtStud,
                    'patIdBaca'         => $request->idPat,
                    'patNmBaca'         => $request->patNm,
                    'bilNoTrans'        => $request->transBill,
                    'bilTglTrans'       => $request->tglBill,
                    'bilUnit'           => $request->unitBill,
                    'bilKdProduk'       => $request->kdProdBill,
                    'bilKdProdukN'      => $request->namaprod,
                    'bilNomor'          => $request->orderidBill,
                    'tempIdBaca'        => $request->tempPil,
                    'tempBaca'          => $request->template,

                    'last_updated'      => now(),
                ]);
            }
            else{
                $this->response = RAD_BACA::create([
                    'idStuBaca'         => $request->idStud,
                    'idStuLongBaca'     => $request->uidStud,
                    'idSerBaca'         => $request->idSerBaca,
                    'stuNmBaca'         => $request->nmStud,
                    'stuDateBaca'       => $request->dtStud,
                    'stuInstanBaca'     => 'RS Keluarga Sehat III Semarang',
                    'stuBirthDateBaca'  => $request->brtStud,
                    'patIdBaca'         => $request->idPat,
                    'patNmBaca'         => $request->patNm,
                    'bilNoTrans'        => $request->transBill,
                    'bilTglTrans'       => $request->tglBill,
                    'bilUnit'           => $request->unitBill,
                    'bilKdProduk'       => $request->kdProdBill,
                    'bilKdProdukN'      => $request->namaprod,
                    'bilNomor'          => $request->orderidBill,
                    'tempIdBaca'        => $request->tempPil,
                    'tempBaca'          => $request->template,
    
                    'readed_by'         => $request->dokBaca,
                    'created_by'        => auth::user()->username,
                    'last_updated'      => now(),
                ]);
            }

            $hasNumBill = RAD_HASIL::where('MRHNO_TRANSAKSI', $request->transBill)->where('MRHNOMER', $request->orderidBill)->exists();

            if($hasNumBill){
                RAD_HASIL::where('MRHNO_TRANSAKSI', '=', $request->transBill)->where('MRHNOMER', '=', $request->orderidBill)->where('MRHKD_PASIEN', '=', $request->idPat)->update([
                    'MRHNO_TRANSAKSI'       => $request->transBill,
                    'MRHNOMER'              => $request->orderidBill,
                    'MRHKD_PASIEN'          => $request->idPat,
                    'MRHKD_UNIT'            => $request->unitBill,
                    'MRHTGL_MASUK'          => $request->tglBill,
                    'MRHKD_PRODUK'          => $request->kdProdBill,
                    'MRHHASIL'              => $request->template,
                    'MRHKLINIS'             => '',
                ]);
            }
            else{
                RAD_HASIL::create([
                    'MRHNO_TRANSAKSI'       => $request->transBill,
                    'MRHNOMER'              => $request->orderidBill,
                    'MRHKD_PASIEN'          => $request->idPat,
                    'MRHKD_UNIT'            => $request->unitBill,
                    'MRHTGL_MASUK'          => $request->tglBill,
                    'MRHKD_PRODUK'          => $request->kdProdBill,
                    'MRHHASIL'              => $request->template,
                    'MRHKLINIS'             => '',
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

    public function saveRestSeries(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'idStud'      => 'required',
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

            $username = 'KSHSEMARANG';
            $password = 'K5hT!gaSm$g';
            $credentials = base64_encode($username . ':' . $password);
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $credentials,
            ])->get('http://53.2.0.2:8042/studies/' . $request->idStud)->body();
            
            $res = json_decode($response, true);
            
            if (isset($res['Series']) && is_array($res['Series'])) {
                foreach ($res['Series'] as $se) {
                    if (is_string($se)) {
                        $hasNum = RAD_BACA::where('idStuBaca', $request->idStud)->where('idSerBaca', $se)->exists();
                        if (!$hasNum) {
                            RAD_BACA::create([
                                'idStuBaca'         => $request->idStud,
                                'idStuLongBaca'     => $res['MainDicomTags']['StudyInstanceUID'],
                                'idSerBaca'         => $se,
                                'stuNmBaca'         => $res['MainDicomTags']['StudyDescription'] ?? '-',
                                'stuDateBaca'       => null,
                                'stuInstanBaca'     => $res['MainDicomTags']['InstitutionName'] ?? '-',
                                'stuBirthDateBaca'  => null,
                                'patIdBaca'         => $res['MainDicomTags']['PatientID'] ?? '-',
                                'patNmBaca'         => $res['MainDicomTags']['PatientName'] ?? '-',
                                'bilNoTrans'        => '-',
                                'bilTglTrans'       => null,
                                'bilUnit'           => '-',
                                'bilKdProduk'       => '-',
                                'bilNomor'          => '-',
                                'tempIdBaca'        => '-',
                                'tempBaca'          => '-',
                                'readed_by'         => 'RADIOLOGI',
                                'created_by'        => auth::user()->username,
                                'last_updated'      => now(),
                            ]);
                        }
                    }
                }
            } else {
                Log::error('Invalid response or no Series found in the response for idStud: ' . $request->idStud);
            }

            $this->response = "OKE";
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

    public function deleteStudy(Request $request)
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

            $apiUrl = 'http://53.2.0.2:8042/studies/'. $request->id;
            $credentials = base64_encode('KSHSEMARANG:K5hT!gaSm$g');

            $godelete = Http::withHeaders([
                'Authorization' => 'Basic ' . $credentials,
            ])->delete($apiUrl)->json();
            
            if($godelete){
                try {
                    $this->response = TEMP_IMPORTDATA::where('TEMP_STUD', '=', $request->id)->delete();
                    $this->message = "Data berhasil dihapus";
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->message = errorMessage($e->getMessage());
                    $this->code = 202;
                }
            }
            else{
                DB::rollBack();
                $this->message = "Gagal menghapus data melalui API.";
                $this->code = 202;
            }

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
        $user = Auth::user();
            if ($user->group_id == 1 || $user->group_id == 8 || $user->group_id == 19) {
                $data = TEMP_IMPORTDATA::all();
            } else {
                $dataexist = RAD_BACA::pluck('idStuBaca')->toArray();
                $data = TEMP_IMPORTDATA::whereIn('TEMP_STUD', $dataexist)->get();
            }
        $dataexist  = RAD_BACA::all();
        return DataTables::of($data)
            ->addColumn('dpjp', function ($data) use ($dataexist) {
                $dpjp = '-';

                $isRead = $dataexist->contains('idStuBaca', $data['TEMP_STUD']);
                    if ($isRead) {
                        $readData = $dataexist->where('idStuBaca', $data['TEMP_STUD'])->first();
                        $dpjp = !empty($readData['readed_by']) ? $readData['readed_by'] : '-';
                    }

                return $dpjp;
            })
            ->addColumn('btn', function ($data) use ($dataexist) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-success btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="BACA HASIL ALAT"' .
                    ' data-post-id="' . $data['TEMP_ID'] . '"' .
                    ' data-action-url="explorer/formDetail"' .
                    ' data-bs-target="#form-modal">' .
                    '<i class="icofont icofont-ui-check"></i>' .
                    '</button>' .
                    '</div>' .
                    '</center>';

                    $isRead = $dataexist->contains('idStuBaca', $data['TEMP_STUD']);
        
                    if ($isRead) {
                        $btn = 'Already Readed. ';
                        $btn .= '<a href="#" data-bs-toggle="modal" data-title="BACA HASIL ALAT" data-post-id="' . $data['TEMP_ID'] . '" data-action-url="explorer/formDetail" data-bs-target="#form-modal">';
                        $btn .= 'Show</a>';
                    }

                return $btn;
            })

            ->addColumn('cetak', function ($data) use ($dataexist) {
                $cetak = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<button class="btn btn-warning btn-sm"' .
                    ' data-bs-toggle="modal"' .
                    ' data-title="KIRIM LINK"' .
                    ' data-post-id="' . $data['TEMP_ID'] . '"' .
                    ' data-action-url="explorer/formKirimLink"' .
                    ' data-bs-target="#form-modal">' .
                    '<i class="icofont icofont-external-link"></i>' .
                    '</button>' .
                    '</div>' .
                    '</center>';
                    
                $isRead = $dataexist->contains('idStuBaca', $data['TEMP_STUD']);
                    
                if ($isRead) {
                    $cetak = '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">
                                <button class="btn btn-pill btn-warning" data-bs-toggle="modal" data-title="KIRIM LINK" data-post-id="'.$data['TEMP_ID'].'" data-action-url="explorer/formKirimLink" data-bs-target="#form-modal">
                                    <i class="icofont icofont-external-link"></i>
                                </button>
                                <button class="btn btn-pill btn-secondary" data-bs-toggle="modal" data-title="Cetak Per Series" data-post-id="'.$data['TEMP_STUD'].'" data-action-url="explorer/cetakPerSeries" data-bs-target="#form-modal">
                                    <i class="icon-printer"></i>
                                </button>
                               </div>
                            ';
                }

                return $cetak;
            })
            ->addColumn('btndel', function ($data) {
                $delete = 
                        '<center>' .
                            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                '<a onclick="deleteStudy(\'' . $data['TEMP_STUD'] . '\');" style="color:red;" title="Hapus study"><center><i class="icon-trash"></i></center></a>'.
                            '</div>' .
                        '</center>';
                return $delete;
            })
            ->rawColumns(['dpjp','btn', 'cetak', 'btndel'])
            ->make(true);
    }

    public function tableListPasien(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = RAD_BACA::all();
        return DataTables::of($data)
            ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="printERM(\'' . $data->idBaca . '\');" style="color:blue;" title="Print Hasil Pemeriksaan"><center><i class="icon-printer"></i></center></a>'.
                    '</div>' .
                    '</center>';
                return $btn;
            })
            ->rawColumns(['btn'])
            ->make(true);
    }

    public function tablePerSeries(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = RAD_BACA::where('idStuBaca', '=', $request->idstud)->get();
        return DataTables::of($data)
        ->addColumn('generate', function ($data) {
                if(empty($data['sc_barcode'])){
                    $generate = '<center>' .
                                '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                    '<a onclick="GenerateQR(\'' . $data->idBaca . '\', \'' . $data->bilNoTrans . '\', \'' . $data->bilNomor . '\');" style="color:black;" title="Generate QR untuk lihat gambar"><center><i class="icofont icofont-qr-code"></i></center></a>' .
                                '</div>' .
                                '</center>';
                }
                else{
                    $generate = '-';
                }
                

            return $generate;
        })
        ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                        '<a onclick="printPerSeries(\'' . $data->idSerBaca . '\');" style="color:blue;" title="Print Hasil Bacaan Per Series"><center><i class="icon-printer"></i></center></a>' .
                    '</div>' .
                    '</center>';
    
            return $btn;
        })
        ->rawColumns(['generate','btn'])
        ->make(true);
    }

    public function tableCetakBill(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = DB::connection('sqlsrv_bill')->select("
                SELECT a.FTNO_TRANSAKSI AS NOTRANS, a.FTKD_PASIEN AS NORM, a.FTKD_UNIT AS KDUNIT, a.FTTGL_TRANSAKSI AS TGLTRANS, b.FDTUPDATESERVER AS UPDATERS, b.FDTNOMER AS NOURUT, b.FDTKDPRODUKN AS NAMAPRODUK, e.NAMAPASIEN
                FROM TRANSAKSIPASIEN AS a 
                INNER JOIN TRANSAKSIPASIEND AS b ON a.FTNO_TRANSAKSI = b.FDTNO_TRANSAKSI 
                INNER JOIN KUNJUNGANPASIEN AS c ON a.FTNO_TRANSAKSI = c.KPNO_TRANSAKSI
                INNER JOIN DOKTER AS d ON c.KPKD_DOKTER = d.FMDDOKTER_ID
                INNER JOIN PASIEN AS e ON a.FTKD_PASIEN = e.KD_PASIEN
                WHERE a.FTKD_UNIT = 'PK019' AND b.FDTJENISTRANSAKSI = 'DB' AND b.FDTKDPRODUKN NOT LIKE '%BIAYA%'");
        return DataTables::of($data)
        ->addColumn('btnbill', function ($data) {
        $btn = '<center>' .
        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
        '<a onclick="printBill(\'' . $data->NOTRANS . '\', \'' . $data->NOURUT . '\');" style="color:blue;" title="Print Hasil Pemeriksaan Billing"><center><i class="icon-printer"></i></center></a>' .
        '</div>' .
        '</center>';

        return $btn;
        })
        ->rawColumns(['btnbill'])
        ->make(true);
    }

    public function printData(Request $request)
    {
        $data = $this->getData($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'CETAK-'.$data[0]->patIdBaca;
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $mpdf->setTitle($title);

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 5;
        $margin_bottom = 5;
        $paper_type = 'A4';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->Image(public_path("storage/image/kop_atas_bintang1.jpg"), 30, 0);

        $ttd = DB::table('TTD_DRRAD')->where('namaDokter', '=', $data[0]->additional_data->FMDDOKTERN)->first();

        $mpdf->WriteHTML(view('k-dicom.explorer.pdf', [
            'bacaan' => nl2br($data[0]->tempBaca),
            'data' => $data,
            'ttd'  => public_path($ttd->sourceTTD),
        ]));

        $mpdf->Output();
    }

    public function cetakSeries(Request $request)
    {
        $data = $this->getDataSeries($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'CETAK-'.$data[0]->patIdBaca;
        $mpdf = new Mpdf([
            'tempDir' =>  storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $mpdf->setTitle($title);

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 5;
        $margin_bottom = 5;
        $paper_type = 'A4';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->Image(public_path("storage/image/kop_atas_bintang1.jpg"), 30, 0);

        $ttd = DB::table('TTD_DRRAD')->where('namaDokter', '=', $data[0]->additional_data->FMDDOKTERN)->first();

        $mpdf->WriteHTML(view('k-dicom.explorer.pdf', [
            'bacaan'    => nl2br($data[0]->tempBaca),
            'data'      => $data,
            'ttd'       => public_path($ttd->sourceTTD),
            'barcode'   => public_path('storage/barcode/'.$data[0]->sc_barcode),
        ]));

        $mpdf->Output();
    }

    public function cetakDataBilling(Request $request)
    {
        $data = $this->getDataBill($request);

        if (!$data) {
            return response()->json([
                'metadata' => [
                    'code' => 404,
                    'message' => 'Data not found'
                ]
            ]);
        }

        $title = 'CETAK-' . $data[0]->FTNO_TRANSAKSI;
        $mpdf = new Mpdf([
            'tempDir' => storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        $mpdf->setTitle($title);

        $margin_left = 5;
        $margin_right = 5;
        $margin_top = 5;
        $margin_bottom = 5;
        $paper_type = 'A4';

        $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', $paper_type);
        $mpdf->Image(public_path("storage/image/kop_atas_bintang1.jpg"), 30, 0);

        $ttd = DB::table('TTD_DRRAD')->where('namaDokter', '=', $data[0]->additional_data->FMDDOKTERN)->first();

        $html = view('k-dicom.explorer.pdfbill', [
            'bacaan' => nl2br($data[0]->MRHHASIL),
            'data' => $data,
            'ttd' => public_path($ttd->sourceTTD),
        ])->render();

        $mpdf->WriteHTML($html);
        $pdfContent = $mpdf->Output('', 'S'); // Output as a string for AJAX response

        return response($pdfContent)->header('Content-Type', 'application/pdf');
    }

    private function getData($request)
    {
        $RadiImage = RAD_BACA::where('idBaca', '=', $request->idRad)
            ->get();

            $additionalData = DB::connection('sqlsrv_bill')
            ->table('KUNJUNGANPASIEN')
            ->join('PASIEN', 'KUNJUNGANPASIEN.KPKD_PASIEN', '=', 'PASIEN.KD_PASIEN')
            ->join('DOKTER', 'KUNJUNGANPASIEN.KPKD_DOKTER', '=', 'DOKTER.FMDDOKTER_ID')
            ->where('KUNJUNGANPASIEN.KPNO_TRANSAKSI', '=', $RadiImage[0]->bilNoTrans)
            ->get();

            $RadiImage->map(function ($item) use ($additionalData) {
                $additionalDatum = $additionalData->where('KPNO_TRANSAKSI', $item->bilNoTrans)->first();
                $item->additional_data = $additionalDatum;
                return $item;
            });
            
        return $RadiImage;
    }

    private function getDataSeries($request)
    {
        $RadiImage = RAD_BACA::where('idSerBaca', '=', $request->idSerBaca)
            ->get();

            $additionalData = DB::connection('sqlsrv_bill')
            ->table('KUNJUNGANPASIEN')
            ->join('PASIEN', 'KUNJUNGANPASIEN.KPKD_PASIEN', '=', 'PASIEN.KD_PASIEN')
            ->join('DOKTER', 'KUNJUNGANPASIEN.KPKD_DOKTER', '=', 'DOKTER.FMDDOKTER_ID')
            ->where('KUNJUNGANPASIEN.KPNO_TRANSAKSI', '=', $RadiImage[0]->bilNoTrans)
            ->get();

            $RadiImage->map(function ($item) use ($additionalData) {
                $additionalDatum = $additionalData->where('KPNO_TRANSAKSI', $item->bilNoTrans)->first();
                $item->additional_data = $additionalDatum;
                return $item;
            });
            
        return $RadiImage;
    }

    private function getDataBill($requestbill)
    {
        $RadiImage = DB::connection('sqlsrv_bill')
            ->table('TRANSAKSIPASIEN')
            ->join('RAD_HASIL', 'MRHNO_TRANSAKSI', '=', 'FTNO_TRANSAKSI')
            ->where('FTNO_TRANSAKSI', '=', $requestbill->idRad)
            ->where('MRHNOMER', '=', $requestbill->urut)
            ->get();

            $additionalData = DB::connection('sqlsrv_bill')
            ->table('KUNJUNGANPASIEN')
            ->join('PASIEN', 'KUNJUNGANPASIEN.KPKD_PASIEN', '=', 'PASIEN.KD_PASIEN')
            ->join('DOKTER', 'KUNJUNGANPASIEN.KPKD_DOKTER', '=', 'DOKTER.FMDDOKTER_ID')
            ->where('KUNJUNGANPASIEN.KPNO_TRANSAKSI', '=', $RadiImage[0]->FTNO_TRANSAKSI)
            ->get();

            $RadiImage->map(function ($item) use ($additionalData) {
                $additionalDatum = $additionalData->where('KPNO_TRANSAKSI', $item->FTNO_TRANSAKSI)->first();
                $item->additional_data = $additionalDatum;
                return $item;
            });
            
        return $RadiImage;
    }

    private function convertDate($dateStr) {
        if ($dateStr && strlen($dateStr) === 8) {
            return substr($dateStr, 0, 4) . '-' . substr($dateStr, 4, 2) . '-' . substr($dateStr, 6, 2);
        }
        return null; 
    }

    protected function generateQRCode($notrans, $nomer)
    {
        $filename  = uniqid('qrradiolog_', true) . '.png';
        $path      = public_path('storage/barcode/'.$filename);

        $url = url('hasilradiologi/' . Crypt::encrypt($notrans). '/'. Crypt::encrypt($nomer));
        $qr = QrCode::format('svg')
            ->color(0, 0, 0)
            ->size(200)
            ->eye('square')
            ->style('square')
            ->generate($url, $path);
        
        return $filename;
    }
    
}
