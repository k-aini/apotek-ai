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
use Illuminate\Support\Facades\File;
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

    public function index(Request $request)
    {
        $user = Auth::user();
        if($user->group_id == 1 || $user->group_id == 8 || $user->group_id == 19) {
            $validasi = 1;
        } else {
            $validasi = 0;
        }

        $search = $request->get('search');
        $data = TEMP_IMPORTDATA::query()
            ->when($search, function ($query, $search) {
                return $query->where('TEMP_NAMA', 'like', '%' . $search . '%')
                            ->orWhere('TEMP_RM', 'like', '%' . $search . '%');
            })
            ->orderBy('MADE_AT', 'DESC')
            ->paginate(10);
        
            foreach ($data as $key => $val) {
                $check_read = RAD_HASIL::where('MRHNO_TRANSAKSI', $val->TEMP_TRANS)
                                        ->where('MRHNOMER', $val->TEMP_NOMER)
                                ->first();
                if($check_read){
                    $val->read = 'True';
                    $val->notrans = $check_read->MRHNO_TRANSAKSI;
                    $val->nomer = $check_read->MRHNOMER;
                }

                if($val->TEMP_BC == NULL){
                    $val->bc = 'True';
                }
                else{
                    $val->bc = 'False';
                }
            }

        return view('k-dicom.explorer.index-card', [
            'url' => url('/explorer/printData'),
            'val' => $validasi,
            'data' => $data
        ]);
    }

    // public function formDetail(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }

    //     $data       = TEMP_IMPORTDATA::where('TEMP_ID', $request->id)->first();
    //     $reader     = DB::table('TTD_DRRAD')->get();

    //     $apiUrl = "http://53.2.0.8:8042/studies/{$data['TEMP_STUD']}";
    //     $credentials = base64_encode('KSHSEMARANG:K5hT!gaSm$g');

    //     $response = Http::withHeaders([
    //         'Authorization' => 'Basic ' . $credentials,
    //     ])->get($apiUrl)->json();

    //     if($response){
    //         $apiseries = "http://53.2.0.8:8042/studies/{$data['TEMP_STUD']}/series";

    //         $serieslist = Http::withHeaders([
    //             'Authorization' => 'Basic ' . $credentials,
    //         ])->get($apiseries)->json();

    //     }

    //     return view('k-dicom.explorer.form', [
    //         'url' => url('/explorer/insertData'),
    //         'data'          => $data,
    //         'series'        => $serieslist,
    //         'reader'        => $reader,
    //     ]);
    // }

    public function formDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $data       = TEMP_IMPORTDATA::where('TEMP_ID', $request->id)->first();
        $data_bill  = RAD_HASIL::where('MRHNO_TRANSAKSI', $data->TEMP_TRANS)
                        ->where('MRHNOMER', $data->TEMP_NOMER)
                        ->first();

        $check_rj   = DB::connection('sqlsrv_bill')
                        ->table('ERMRADMINTA')
                        ->JOIN('KUNJUNGANPASIEN', 'notrans', '=', 'KPNO_TRANSAKSI')
                        ->whereBetween('tanggal', [
                            \Carbon\Carbon::parse($data->TEMP_TGL_STUD)->subDays(3)->startOfDay()->format('Y-m-d'),
                            \Carbon\Carbon::parse($data->TEMP_TGL_STUD)->endOfDay()->format('Y-m-d')
                        ])
                        ->where('norm', $data->TEMP_RM)
                        ->first();

        if(!empty($check_rj)){
            $get_diagn   = DB::connection('sqlsrv_rj')
                            ->table('t_diagnosarm')->select('diagnosadetail_diagnosarm')->where('notrans_diagnosarm', $check_rj->notrans)->first();
            $data->diag  = !empty($get_diagn->diagnosadetail_diagnosarm) ? $get_diagn->diagnosadetail_diagnosarm : '' ;
        }
        else{
            $check_ri        = DB::connection('sqlsrv_ri')
                                ->table('RE_ERM_REQ_LABRAD')
                                ->whereBetween('TANGGAL_PERMINTAAN', [
                                    \Carbon\Carbon::parse($data->TEMP_TGL_STUD)->startOfDay()->format('Y-m-d H:i:s'),
                                    \Carbon\Carbon::parse($data->TEMP_TGL_STUD)->addDay()->endOfDay()->format('Y-m-d H:i:s')
                                ])
                                ->where('KD_PASIEN', $data->TEMP_RM)
                                ->where('IS_LABORAT', 0)
                                ->first();

            if(!empty($check_ri)){
                $get_diagn       = DB::connection('sqlsrv_ri')
                                    ->table('RE_ERM_AS_AWAL')->select('DIAG_PRIMER')->where('TRANS', $check_ri->TRANS)->first();
                $data->diag      = !empty($get_diagn->DIAG_PRIMER) ? $get_diagn->DIAG_PRIMER : '';
            }
            else{
                $data->diag      = '';
            }
        }

        return view('k-dicom.explorer.form-card', [
            'url' => url('/explorer/insertData'),
            'data'          => $data,
            'data_bill'     => $data_bill,
        ]);
    }

    public function formKirimRIS(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        return view('k-dicom.explorer.form-kirim', [
            'url' => url('/explorer/kirimData'),
        ]);
    }

    // public function cetakPerSeries(Request $request)
    // {
    //     return view('k-dicom.explorer.cetakseries', [
    //         'url' => url('/explorer/cetakSeries'),
    //         'id' => $request->id,
    //     ]);

    // }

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

    public function formLabel(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('k-dicom.explorer.label', [
            'url' => url('/explorer/cetakLabel'),
        ]);
    }

    public function formTandaTerima(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = TEMP_IMPORTDATA::where('TEMP_ID', $request->id)->first();
        return view('k-dicom.explorer.tandaterima', [
            'url' => url('/explorer/submitTerima'),
            'data' => $data,
        ]);
    }

    public function formImport(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = [];
        $apiUrl = 'http://53.2.0.8:8042/studies';
        $credentials = base64_encode('KSHSEMARANG:K5hT!gaSm$g');

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $credentials,
        ])->get($apiUrl)->json();

        if ($response) {
            foreach ($response as $studId) {
                $exist = TEMP_IMPORTDATA::where('TEMP_STUD', '=', $studId)->exists();
                if($exist){
                    continue;
                }

                $dets = Http::withHeaders([
                    'Authorization' => 'Basic ' . $credentials,
                ])->get("http://53.2.0.8:8042/studies/{$studId}")->json();
                
                if($dets){
                    $idPat = $dets['PatientMainDicomTags']['PatientID'];

                    $detse = Http::withHeaders([
                        'Authorization' => 'Basic ' . $credentials,
                    ])->get("http://53.2.0.8:8042/studies/{$studId}/series")->json();

                    if($detse){
                        $modality = $detse[0]['MainDicomTags']['Modality'] ?? '-';
                        $manufact = $detse[0]['MainDicomTags']['Manufacturer'] ?? '-';

                        $data[] = [
                            'studid'        => $studId,
                            'patid'         => $idPat,
                            'name'          => $dets['PatientMainDicomTags']['PatientName'],
                            'date'          => date('Y-m-d', strtotime($dets['MainDicomTags']['StudyDate'])),
                            'desc'          => $dets['MainDicomTags']['StudyDescription'] ?? $manufact,
                            'moda'          => $modality,
                        ];
                    }
                }
            }
        }

        return view('k-dicom.explorer.importdata', [
            'url' => url('/explorer/importData'),
            'data' => $data,
        ]);
    }

    public function formImportStudies(Request $request) {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $data = [];
        $apiUrl = 'http://53.2.0.8:8042/tools/find';
        $credentials = base64_encode('KSHSEMARANG:K5hT!gaSm$g');
        $formattedDate = date('Ymd');
        
        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $credentials,
        ])->post($apiUrl, [
            'Level' => 'Study',
            'Query' => [
                'StudyDate' => $formattedDate,
            ]
        ])->json();

        if ($response) {
            foreach ($response as $studId) {
                $exist = TEMP_IMPORTDATA::where('TEMP_STUD', '=', $studId)->exists();
                if($exist){
                    continue;
                }

                $dets = Http::withHeaders([
                    'Authorization' => 'Basic ' . $credentials,
                ])->get("http://53.2.0.8:8042/studies/{$studId}")->json();
                
                if($dets){
                    $idPat = $dets['PatientMainDicomTags']['PatientID'];

                    $detse = Http::withHeaders([
                        'Authorization' => 'Basic ' . $credentials,
                    ])->get("http://53.2.0.8:8042/studies/{$studId}/series")->json();

                    if($detse){
                        $modality = $detse[0]['MainDicomTags']['Modality'] ?? '-';
                        $manufact = $detse[0]['MainDicomTags']['Manufacturer'] ?? '-';

                        $data[] = [
                            'studid'        => $studId,
                            'patid'         => $idPat,
                            'name'          => $dets['PatientMainDicomTags']['PatientName'],
                            'date'          => date('Y-m-d', strtotime($dets['MainDicomTags']['StudyDate'])),
                            'desc'          => $dets['MainDicomTags']['StudyDescription'] ?? $manufact,
                            'moda'          => $modality,
                        ];
                    }
                }
            }
        }

        return view('k-dicom.explorer.importdata', [
            'url' => url('/explorer/formImportStudies'),
            'data' => $data,
        ]);
    }

    public function tableImportStudies(Request $request) {
        if (!$request->ajax()) {
            return redirect('');
        }
        
        $data = [];
        $apiUrl = 'http://53.2.0.8:8042/tools/find';
        $credentials = base64_encode('KSHSEMARANG:K5hT!gaSm$g');
        $formattedDate = date('Ymd', strtotime($request->studies_date));
        
        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $credentials,
        ])->post($apiUrl, [
            'Level' => 'Study',
            'Query' => [
                'StudyDate' => $formattedDate,
            ]
        ])->json();

        if ($response) {
            foreach ($response as $studId) {
                $exist = TEMP_IMPORTDATA::where('TEMP_STUD', '=', $studId)->exists();
                if($exist){
                    continue;
                }

                $dets = Http::withHeaders([
                    'Authorization' => 'Basic ' . $credentials,
                ])->get("http://53.2.0.8:8042/studies/{$studId}")->json();
                
                if($dets){
                    $idPat = $dets['PatientMainDicomTags']['PatientID'];

                    $detse = Http::withHeaders([
                        'Authorization' => 'Basic ' . $credentials,
                    ])->get("http://53.2.0.8:8042/studies/{$studId}/series")->json();

                    if($detse){
                        $modality = $detse[0]['MainDicomTags']['Modality'] ?? '-';
                        $manufact = $detse[0]['MainDicomTags']['Manufacturer'] ?? '-';

                        $data[] = [
                            'studid'        => $studId,
                            'patid'         => $idPat,
                            'name'          => $dets['PatientMainDicomTags']['PatientName'],
                            'date'          => date('Y-m-d', strtotime($dets['MainDicomTags']['StudyDate'])),
                            'desc'          => $dets['MainDicomTags']['StudyDescription'] ?? $manufact,
                            'moda'          => $modality,
                        ];
                    }
                }
            }
        }

        return response()->json([
            'metadata' => array(
                'message' => $this->message,
                'data' => $data,
            ),
            'response' => $this->response,
        ], 200);
    }

    // public function getBacaan(Request $request)
    // {
    //     try {
    //         if (!$request->ajax()) {
    //             return redirect('');
    //         }
    //         $validator = Validator::make($request->all(), [
    //             'idSer'    => 'required',
    //             'idStud'    => 'required',
    //         ]);

    //         if ($validator->fails()) {
    //             $errors = json_decode($validator->errors(), true);
    //             $this->code = 202;
    //             return response()->json([
    //                 'metadata' => array(
    //                     'message' => errorValidasi($validator->errors()),
    //                     'code' => $this->code,
    //                 ),
    //                 'response' => $errors,
    //             ], $this->code);
    //         }
    //         DB::beginTransaction();
    //         // $this->response = RAD_BACA::where('idStuBaca', $request->idStud)->where('idSerBaca', $request->idSer)->first();
    //         $this->response = RAD_BACA::where('idSerBaca', $request->idSer)->first();

    //         $this->message = "Data berhasil disimpan";
    //         DB::commit();
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         $this->message = errorMessage($e->getMessage());
    //         $this->code = 202;
    //     }


    //     return response()->json([
    //         'metadata' => array(
    //             'message' => $this->message,
    //             'code' => $this->code,
    //         ),
    //         'response' => $this->response,
    //     ], $this->code);

    // }

    // public function importData(Request $request)
    // {
    //     try {
    //         if (!$request->ajax()) {
    //             return redirect('');
    //         }

    //         DB::beginTransaction();
    //         $apiUrl = 'http://53.2.0.8:8042/studies';
    //         $credentials = base64_encode('KSHSEMARANG:K5hT!gaSm$g');

    //         $response = Http::withHeaders([
    //             'Authorization' => 'Basic ' . $credentials,
    //         ])->get($apiUrl)->json();

    //         if ($response) {
    //             foreach ($response as $studyId) {
    //                 $studyExists = TEMP_IMPORTDATA::where('TEMP_STUD', $studyId)->exists();
    //                 if ($studyExists) {
    //                     continue;
    //                 }

    //                 $studyDetails = Http::withHeaders([
    //                     'Authorization' => 'Basic ' . $credentials,
    //                 ])->get("http://53.2.0.8:8042/studies/{$studyId}")->json();

    //                 if ($studyDetails) {
    //                     $patientId = $studyDetails['PatientMainDicomTags']['PatientID'];

    //                     $seriesList = Http::withHeaders([
    //                         'Authorization' => 'Basic ' . $credentials,
    //                     ])->get("http://53.2.0.8:8042/studies/{$studyId}/series")->json();

    //                     $modality = $seriesList[0]['MainDicomTags']['Modality'] ?? '-';
    //                     $manufact = $seriesList[0]['MainDicomTags']['Manufacturer'] ?? '-';

    //                     TEMP_IMPORTDATA::create([
    //                         'TEMP_STUD'        => $studyId,
    //                         'TEMP_STUDL'       => $studyDetails['MainDicomTags']['StudyInstanceUID'],
    //                         'TEMP_TGL_LAHIR'   => $studyDetails['PatientMainDicomTags']['PatientBirthDate'],
    //                         'TEMP_NAMA'        => $studyDetails['PatientMainDicomTags']['PatientName'],
    //                         'TEMP_RM'          => $patientId,
    //                         'TEMP_STUDD'       => $studyDetails['MainDicomTags']['StudyDescription'] ?? $manufact,
    //                         'TEMP_TGL_STUD'    => $studyDetails['MainDicomTags']['StudyDate'],
    //                         'TEMP_MODALI'      => $modality,
    //                         'TEMP_LASTMODIF'   => $studyDetails['MainDicomTags']['StudyTime'],
    //                         'MADE_BY'          => auth()->user()->username,
    //                         'MADE_AT'          => now()
    //                     ]);
    //                 }
    //             }
    //         }

    //         $this->response = $response;
    //         $this->message = "Data berhasil diimport";
    //         DB::commit();
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         $this->message = errorMessage($e->getMessage());
    //         $this->code = 202;
    //     }

    //     return response()->json([
    //         'metadata' => [
    //             'message' => $this->message,
    //             'code' => $this->code,
    //         ],
    //         'response' => $this->response,
    //     ], $this->code);
    // }

    public function getDetailLabel(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'id'    => 'required',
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
            $this->response = DB::connection('sqlsrv_bill')
                                ->table('TRANSAKSIPASIEND')
                                ->select('FDTKDPRODUKN', 'FDTKD_PRODUK', 'FDTNOMER', 'FDTNO_TRANSAKSI')
                                ->where('FDTNO_TRANSAKSI', $request->id)
                                ->where('FDTKD_UNIT', 'PK019')
                                ->where('FDTKDPRODUKN', 'NOT LIKE','%PK019%')
                                ->where('FDTJENISTRANSAKSI','DB')
                                ->get();
        
            $this->message = "Data berhasil didapat";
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

    public function checkBacaan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }

            $validator = Validator::make($request->all(), [
                'id'    => 'required',
                'trans'    => 'required',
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

            $data = RAD_HASIL::where('MRHNO_TRANSAKSI', $request->trans)->where('MRHNOMER', $request->id)->first();
            if(!$data){
                $this->response = [
                    'status' => 205,
                    'data'   => [],
                ];
                $message = 'Data belum terbaca';
            }
            else{
                if (empty(trim($data->MRHHASIL))) {
                    $this->response = [
                        'status' => 205,
                        'data'   => $data,
                    ];
                    $message = 'Data Berhasil didapat tetapi hasil masih kosong';
                } else {
                    $this->response = [
                        'status' => 200,
                        'data'   => $data,
                    ];
                    $message = 'Data Berhasil didapat';
                }
            }
        
            $this->message = $message;
        } catch (Exception $e) {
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
            $apiUrl = 'http://53.2.0.8:8042/studies';
            $credentials = base64_encode('KSHSEMARANG:K5hT!gaSm$g');

            foreach($request->data as $data){
                $response = Http::withHeaders([
                    'Authorization' => 'Basic ' . $credentials,
                ])->get($apiUrl.'/'.$data)->json();

                if($response){
                    $patientId = $response['PatientMainDicomTags']['PatientID'];

                    $seriesList = Http::withHeaders([
                        'Authorization' => 'Basic ' . $credentials,
                    ])->get("http://53.2.0.8:8042/studies/{$data}/series")->json();

                    $modality = $seriesList[0]['MainDicomTags']['Modality'] ?? '-';
                    $manufact = $seriesList[0]['MainDicomTags']['Manufacturer'] ?? '-';

                    $check_data = TEMP_IMPORTDATA::where('TEMP_STUD', $data)->exists();

                    if(!$check_data){
                        TEMP_IMPORTDATA::create([
                            'TEMP_STUD'        => $data,
                            'TEMP_STUDL'       => $response['MainDicomTags']['StudyInstanceUID'],
                            'TEMP_TGL_LAHIR'   => $response['PatientMainDicomTags']['PatientBirthDate'],
                            'TEMP_NAMA'        => $response['PatientMainDicomTags']['PatientName'],
                            'TEMP_RM'          => $patientId,
                            'TEMP_STUDD'       => $response['MainDicomTags']['StudyDescription'] ?? $manufact,
                            'TEMP_TGL_STUD'    => $response['MainDicomTags']['StudyDate'],
                            'TEMP_MODALI'      => $modality,
                            'TEMP_LASTMODIF'   => $response['MainDicomTags']['StudyTime'],
                            'MADE_BY'          => auth()->user()->username,
                            'MADE_AT'          => now()
                        ]);
                    }
                }
            }

            $this->response = $request->data;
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

            $validator = Validator::make($request->all(), [
                'id'         => 'required',
                'notrans'    => 'required',
                'nomer'      => 'required',
            ]);

            if ($validator->fails()) {
                $errors = json_decode($validator->errors(), true);
                $this->code = 202;
                return response()->json([
                    'metadata' => array(
                        'message' => "MAAF SILAHKAN INPUT BACAAN TERLEBIH DAHULU TERLEBIH DAHULU",
                        'code' => $this->code,
                    ),
                    'response' => $errors,
                ], $this->code);
            }

            DB::beginTransaction();

            $n_path = public_path("storage/imgPACS/");
            if (!is_dir($n_path)) {
                mkdir($n_path, 0777, true);
            }
            
            $f_barcode = $this->generateQRCode($request->transBill, $request->orderidBill);
            if($f_barcode){
                TEMP_IMPORTDATA::where('TEMP_ID', $request->id)->update([
                    'TEMP_BC'       => $f_barcode,
                ]);
            }

            $this->response = $request->transBill;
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
                // "http://53.2.0.8:8042/ohif/viewer?url=../studies/".$request->ID_STUD."/ohif-dicom-json",
                "http://53.2.0.8:8042/stone-webviewer/index.html?study=".$request->ID_STUDLONG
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

    public function submitTerima(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'ID'                => 'required',
                'TEMP_TGL_AMBIL'    => 'required',
                'TEMP_AN'           => 'required',
                'signat'            => 'required',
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
            $imageData = base64_decode(preg_replace('/^data:image\/\w+;base64,/', '', $request->signat));

            $n_path = public_path("storage/ttdambil/");
            if (!is_dir($n_path)) {
                mkdir($n_path, 0777, true);
            }

            $fileName = 'tanda_tangan_' . time() . '.png';
            $filePath = $n_path . $fileName;
            $saveFile = file_put_contents($filePath, $imageData);

            if($saveFile !== false){
                TEMP_IMPORTDATA::where('TEMP_ID', $request->ID)->update([
                    'TEMP_TTD'          => $fileName,
                    'TEMP_TGL_AMBIL'    => date('Y-m-d', strtotime($request->TEMP_TGL_AMBIL)),
                    'TEMP_AN'           => $request->TEMP_AN,
                ]);
            }
            else{
                DB::rollBack();
                $this->message = "Tidak Berhasil Menyimpan TTD!";
                $this->code = 202;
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

    // public function listPasien(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     return view('k-dicom.explorer.listpasien', [
    //         'url' => url('/explorer/printData'),
    //     ]);
    // }

    public function cetakBill(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('k-dicom.explorer.cetakbill', [
            'urlbill' => url('/explorer/cetakDataBilling'),
        ]);
    }

    // public function insertData(Request $request)
    // {
    //     try {
    //         if (!$request->ajax()) {
    //             return redirect('');
    //         }
    //         $validator = Validator::make($request->all(), [
    //             'idStud'      => 'required',
    //             'idSerBaca'   => 'required',
    //             'idPat'       => 'required',
    //             'uidStud'     => 'required',
    //             'dokBaca'     => 'required',
    //             'transBill'   => 'required',
    //             // 'namaprod'    => 'required',
    //         ]);

    //         if ($validator->fails()) {
    //             $errors = json_decode($validator->errors(), true);
    //             $this->code = 202;
    //             return response()->json([
    //                 'metadata' => array(
    //                     'message' => errorValidasi($validator->errors()),
    //                     'code' => $this->code,
    //                 ),
    //                 'response' => $errors,
    //             ], $this->code);
    //         }
    //         DB::beginTransaction();
    //         $hasNum = RAD_BACA::where('idStuBaca', $request->idStud)->where('idSerBaca', $request->idSerBaca)->where('patIdBaca', $request->idPat)->exists();

    //         if($hasNum){
    //             $this->response = RAD_BACA::where('idStuBaca', '=', $request->idStud)->where('idSerBaca', $request->idSerBaca)->where('patIdBaca', '=', $request->idPat)->update([
    //                 'idStuBaca'         => $request->idStud,
    //                 'idStuLongBaca'     => $request->uidStud,
    //                 'idSerBaca'         => $request->idSerBaca,
    //                 'stuNmBaca'         => $request->nmStud,
    //                 'stuDateBaca'       => $request->dtStud,
    //                 'stuInstanBaca'     => 'RS Keluarga Sehat III Semarang',
    //                 'stuBirthDateBaca'  => $request->brtStud,
    //                 'patIdBaca'         => $request->idPat,
    //                 'patNmBaca'         => $request->patNm,
    //                 'bilNoTrans'        => $request->transBill,
    //                 'bilTglTrans'       => $request->tglBill,
    //                 'bilUnit'           => $request->unitBill,
    //                 'bilKdProduk'       => $request->kdProdBill,
    //                 'bilKdProdukN'      => $request->namaprod,
    //                 'bilNomor'          => $request->orderidBill,
    //                 'tempIdBaca'        => $request->tempPil,
    //                 'tempBaca'          => $request->template,

    //                 'last_updated'      => now(),
    //             ]);
    //         }
    //         else{
    //             $this->response = RAD_BACA::create([
    //                 'idStuBaca'         => $request->idStud,
    //                 'idStuLongBaca'     => $request->uidStud,
    //                 'idSerBaca'         => $request->idSerBaca,
    //                 'stuNmBaca'         => $request->nmStud,
    //                 'stuDateBaca'       => $request->dtStud,
    //                 'stuInstanBaca'     => 'RS Keluarga Sehat III Semarang',
    //                 'stuBirthDateBaca'  => $request->brtStud,
    //                 'patIdBaca'         => $request->idPat,
    //                 'patNmBaca'         => $request->patNm,
    //                 'bilNoTrans'        => $request->transBill,
    //                 'bilTglTrans'       => $request->tglBill,
    //                 'bilUnit'           => $request->unitBill,
    //                 'bilKdProduk'       => $request->kdProdBill,
    //                 'bilKdProdukN'      => $request->namaprod,
    //                 'bilNomor'          => $request->orderidBill,
    //                 'tempIdBaca'        => $request->tempPil,
    //                 'tempBaca'          => $request->template,
    
    //                 'readed_by'         => $request->dokBaca,
    //                 'created_by'        => auth::user()->username,
    //                 'last_updated'      => now(),
    //             ]);
    //         }

    //         $hasNumBill = RAD_HASIL::where('MRHNO_TRANSAKSI', $request->transBill)->where('MRHNOMER', $request->orderidBill)->exists();

    //         if($hasNumBill){
    //             RAD_HASIL::where('MRHNO_TRANSAKSI', '=', $request->transBill)->where('MRHNOMER', '=', $request->orderidBill)->where('MRHKD_PASIEN', '=', $request->idPat)->update([
    //                 'MRHNO_TRANSAKSI'       => $request->transBill,
    //                 'MRHNOMER'              => $request->orderidBill,
    //                 'MRHKD_PASIEN'          => $request->idPat,
    //                 'MRHKD_UNIT'            => $request->unitBill,
    //                 'MRHTGL_MASUK'          => $request->tglBill,
    //                 'MRHKD_PRODUK'          => $request->kdProdBill,
    //                 'MRHHASIL'              => $request->template,
    //                 'MRHKLINIS'             => '',
    //             ]);
    //         }
    //         else{
    //             RAD_HASIL::create([
    //                 'MRHNO_TRANSAKSI'       => $request->transBill,
    //                 'MRHNOMER'              => $request->orderidBill,
    //                 'MRHKD_PASIEN'          => $request->idPat,
    //                 'MRHKD_UNIT'            => $request->unitBill,
    //                 'MRHTGL_MASUK'          => $request->tglBill,
    //                 'MRHKD_PRODUK'          => $request->kdProdBill,
    //                 'MRHHASIL'              => $request->template,
    //                 'MRHKLINIS'             => '',
    //             ]);
    //         }

    //         $this->message = "Data berhasil disimpan";
    //         DB::commit();
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         $this->message = errorMessage($e->getMessage());
    //         $this->code = 202;
    //     }


    //     return response()->json([
    //         'metadata' => array(
    //             'message' => $this->message,
    //             'code' => $this->code,
    //         ),
    //         'response' => $this->response,
    //     ], $this->code);
    // }

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'orderidBill' =>  'required',
                'transBill'   =>  'required',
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
            $hasNumBill = RAD_HASIL::where('MRHNO_TRANSAKSI', $request->transBill)->where('MRHNOMER', $request->orderidBill)->exists();

            if($hasNumBill){
                RAD_HASIL::where('MRHNO_TRANSAKSI', '=', $request->transBill)->where('MRHNOMER', '=', $request->orderidBill)->update([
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

            $f_barcode = $this->generateQRCode($request->transBill, $request->orderidBill);
            if($f_barcode){
                TEMP_IMPORTDATA::where('TEMP_ID', $request->idBaca)->update([
                    'TEMP_TRANS'    => $request->transBill,
                    'TEMP_NOMER'    => $request->orderidBill,
                    'TEMP_BC'       => $f_barcode,
                ]);
            }

            $datares = [
                'trans' => $request->transBill,
                'nomer' => $request->orderidBill
            ];

            $this->response = $datares;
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

    // public function saveRestSeries(Request $request)
    // {
    //     try {
    //         if (!$request->ajax()) {
    //             return redirect('');
    //         }
    //         $validator = Validator::make($request->all(), [
    //             'idStud'      => 'required',
    //         ]);

    //         if ($validator->fails()) {
    //             $errors = json_decode($validator->errors(), true);
    //             $this->code = 202;
    //             return response()->json([
    //                 'metadata' => array(
    //                     'message' => errorValidasi($validator->errors()),
    //                     'code' => $this->code,
    //                 ),
    //                 'response' => $errors,
    //             ], $this->code);
    //         }
    //         DB::beginTransaction();

    //         $username = 'KSHSEMARANG';
    //         $password = 'K5hT!gaSm$g';
    //         $credentials = base64_encode($username . ':' . $password);
    //         $response = Http::withHeaders([
    //             'Authorization' => 'Basic ' . $credentials,
    //         ])->get('http://53.2.0.8:8042/studies/' . $request->idStud)->body();
            
    //         $res = json_decode($response, true);
            
    //         if (isset($res['Series']) && is_array($res['Series'])) {
    //             foreach ($res['Series'] as $se) {
    //                 if (is_string($se)) {
    //                     $hasNum = RAD_BACA::where('idStuBaca', $request->idStud)->where('idSerBaca', $se)->exists();
    //                     if (!$hasNum) {
    //                         RAD_BACA::create([
    //                             'idStuBaca'         => $request->idStud,
    //                             'idStuLongBaca'     => $res['MainDicomTags']['StudyInstanceUID'],
    //                             'idSerBaca'         => $se,
    //                             'stuNmBaca'         => $res['MainDicomTags']['StudyDescription'] ?? '-',
    //                             'stuDateBaca'       => null,
    //                             'stuInstanBaca'     => $res['MainDicomTags']['InstitutionName'] ?? '-',
    //                             'stuBirthDateBaca'  => null,
    //                             'patIdBaca'         => $res['MainDicomTags']['PatientID'] ?? '-',
    //                             'patNmBaca'         => $res['MainDicomTags']['PatientName'] ?? '-',
    //                             'bilNoTrans'        => '-',
    //                             'bilTglTrans'       => null,
    //                             'bilUnit'           => '-',
    //                             'bilKdProduk'       => '-',
    //                             'bilNomor'          => '-',
    //                             'tempIdBaca'        => '-',
    //                             'tempBaca'          => '-',
    //                             'readed_by'         => 'RADIOLOGI',
    //                             'created_by'        => auth::user()->username,
    //                             'last_updated'      => now(),
    //                         ]);
    //                     }
    //                 }
    //             }
    //         } else {
    //             Log::error('Invalid response or no Series found in the response for idStud: ' . $request->idStud);
    //         }

    //         $this->response = "OKE";
    //         $this->message = "Data berhasil disimpan";
    //         DB::commit();
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         $this->message = errorMessage($e->getMessage());
    //         $this->code = 202;
    //     }


    //     return response()->json([
    //         'metadata' => array(
    //             'message' => $this->message,
    //             'code' => $this->code,
    //         ),
    //         'response' => $this->response,
    //     ], $this->code);
    // }

    public function deleteStudy(Request $request)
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
            $studLink = TEMP_IMPORTDATA::where('TEMP_ID', '=', $request->id)->first();

            $apiUrl = 'http://53.2.0.8:8042/studies/'. $studLink->TEMP_STUD;
            $credentials = base64_encode('KSHSEMARANG:K5hT!gaSm$g');

            $godelete = Http::withHeaders([
                'Authorization' => 'Basic ' . $credentials,
            ])->delete($apiUrl)->json();
            
            if($godelete){
                try {
                    $this->response = TEMP_IMPORTDATA::where('TEMP_ID', '=', $request->id)->delete();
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

    public function deleteBacaan(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'id' => 'required',
                'trans' => 'required',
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
            $del_temp = TEMP_IMPORTDATA::where('TEMP_TRANS', $request->trans)->where('TEMP_NOMER', $request->id)->update([
                'TEMP_TRANS' => NULL,
                'TEMP_NOMER' => NULL,
            ]);
            if($del_temp){
                $this->response = RAD_HASIL::where('MRHNO_TRANSAKSI', '=', $request->trans)->where('MRHNOMER', '=', $request->id)->delete();
                $this->message = "Data berhasil dihapus";
            }
            else{
                DB::rollBack();
                $this->message = "Tidak Berhasil Dihapus";
                $this->code = 202;
            }
           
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

    public function deleteTTD(Request $request)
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
            $getfile = TEMP_IMPORTDATA::where('TEMP_ID', $request->id)->first();
            $filePath = public_path('storage/ttdambil/' . $getfile->TEMP_TTD);
            if (File::exists($filePath)) {
                File::delete($filePath);
                TEMP_IMPORTDATA::where('TEMP_ID', $request->id)->update([
                    'TEMP_TTD'          => NULL,
                    'TEMP_TGL_AMBIL'    => NULL,
                    'TEMP_AN'           => NULL,
                ]);
            }
           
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

    // public function tableMain(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     $user = Auth::user();
    //         if ($user->group_id == 1 || $user->group_id == 8 || $user->group_id == 19) {
    //             $data = TEMP_IMPORTDATA::all();
    //         } else {
    //             $dataexist = RAD_BACA::pluck('idStuBaca')->toArray();
    //             $data = TEMP_IMPORTDATA::whereIn('TEMP_STUD', $dataexist)->get();
    //         }
    //     $dataexist  = RAD_BACA::all();
    //     return DataTables::of($data)
    //         ->addColumn('dpjp', function ($data) use ($dataexist) {
    //             $dpjp = '-';

    //             $isRead = $dataexist->contains('idStuBaca', $data['TEMP_STUD']);
    //                 if ($isRead) {
    //                     $readData = $dataexist->where('idStuBaca', $data['TEMP_STUD'])->first();
    //                     $dpjp = !empty($readData['readed_by']) ? $readData['readed_by'] : '-';
    //                 }

    //             return $dpjp;
    //         })
    //         ->addColumn('btn', function ($data) use ($dataexist) {
    //             $btn = '<center>' .
    //                 '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
    //                 '<button class="btn btn-success btn-sm"' .
    //                 ' data-bs-toggle="modal"' .
    //                 ' data-title="BACA HASIL ALAT"' .
    //                 ' data-post-id="' . $data['TEMP_ID'] . '"' .
    //                 ' data-action-url="explorer/formDetail"' .
    //                 ' data-bs-target="#form-modal">' .
    //                 '<i class="icofont icofont-ui-check"></i>' .
    //                 '</button>' .
    //                 '</div>' .
    //                 '</center>';

    //                 $isRead = $dataexist->contains('idStuBaca', $data['TEMP_STUD']);
        
    //                 if ($isRead) {
    //                     $btn = 'Already Readed. ';
    //                     $btn .= '<a href="#" data-bs-toggle="modal" data-title="BACA HASIL ALAT" data-post-id="' . $data['TEMP_ID'] . '" data-action-url="explorer/formDetail" data-bs-target="#form-modal">';
    //                     $btn .= 'Show</a>';
    //                 }

    //             return $btn;
    //         })

    //         ->addColumn('cetak', function ($data) use ($dataexist) {
    //             $cetak = '<center>' .
    //                 '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
    //                 '<button class="btn btn-warning btn-sm"' .
    //                 ' data-bs-toggle="modal"' .
    //                 ' data-title="KIRIM LINK"' .
    //                 ' data-post-id="' . $data['TEMP_ID'] . '"' .
    //                 ' data-action-url="explorer/formKirimLink"' .
    //                 ' data-bs-target="#form-modal">' .
    //                 '<i class="icofont icofont-external-link"></i>' .
    //                 '</button>' .
    //                 '</div>' .
    //                 '</center>';
                    
    //             $isRead = $dataexist->contains('idStuBaca', $data['TEMP_STUD']);
                    
    //             if ($isRead) {
    //                 $cetak = '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">
    //                             <button class="btn btn-pill btn-warning" data-bs-toggle="modal" data-title="KIRIM LINK" data-post-id="'.$data['TEMP_ID'].'" data-action-url="explorer/formKirimLink" data-bs-target="#form-modal">
    //                                 <i class="icofont icofont-external-link"></i>
    //                             </button>
    //                             <button class="btn btn-pill btn-secondary" data-bs-toggle="modal" data-title="Cetak Per Series" data-post-id="'.$data['TEMP_STUD'].'" data-action-url="explorer/cetakPerSeries" data-bs-target="#form-modal">
    //                                 <i class="icon-printer"></i>
    //                             </button>
    //                            </div>
    //                         ';
    //             }

    //             return $cetak;
    //         })
    //         ->addColumn('btndel', function ($data) {
    //             $delete = 
    //                     '<center>' .
    //                         '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
    //                             '<a onclick="deleteStudy(\'' . $data['TEMP_STUD'] . '\');" style="color:red;" title="Hapus study"><center><i class="icon-trash"></i></center></a>'.
    //                         '</div>' .
    //                     '</center>';
    //             return $delete;
    //         })
    //         ->rawColumns(['dpjp','btn', 'cetak', 'btndel'])
    //         ->make(true);
    // }

    // public function tableListPasien(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     $data = RAD_BACA::all();
    //     return DataTables::of($data)
    //         ->addColumn('btn', function ($data) {
    //             $btn = '<center>' .
    //                 '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
    //                 '<a onclick="printERM(\'' . $data->idBaca . '\');" style="color:blue;" title="Print Hasil Pemeriksaan"><center><i class="icon-printer"></i></center></a>'.
    //                 '</div>' .
    //                 '</center>';
    //             return $btn;
    //         })
    //         ->rawColumns(['btn'])
    //         ->make(true);
    // }

    // public function tablePerSeries(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     $data = RAD_BACA::where('idStuBaca', '=', $request->idstud)->get();
    //     return DataTables::of($data)
    //     ->addColumn('generate', function ($data) {
    //             if(empty($data['sc_barcode'])){
    //                 $generate = '<center>' .
    //                             '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
    //                                 '<a onclick="GenerateQR(\'' . $data->idBaca . '\', \'' . $data->bilNoTrans . '\', \'' . $data->bilNomor . '\');" style="color:black;" title="Generate QR untuk lihat gambar"><center><i class="icofont icofont-qr-code"></i></center></a>' .
    //                             '</div>' .
    //                             '</center>';
    //             }
    //             else{
    //                 $generate = '-';
    //             }
                

    //         return $generate;
    //     })
    //     ->addColumn('btn', function ($data) {
    //             $btn = '<center>' .
    //                 '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
    //                     '<a onclick="printPerSeries(\'' . $data->idSerBaca . '\');" style="color:blue;" title="Print Hasil Bacaan Per Series"><center><i class="icon-printer"></i></center></a>' .
    //                 '</div>' .
    //                 '</center>';
    
    //         return $btn;
    //     })
    //     ->rawColumns(['generate','btn'])
    //     ->make(true);
    // }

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
        '<a href="'. url('explorer/printBacaan', ['trans' => $data->NOTRANS, 'nomer' => $data->NOURUT]).'" target="_blank" style="color:blue;" title="Print Hasil Pemeriksaan Billing"><center><i class="icon-printer"></i></center></a>' .
        '</div>' .
        '</center>';

        return $btn;
        })
        ->rawColumns(['btnbill'])
        ->make(true);
    }

    public function tableLabel(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = DB::connection('sqlsrv_bill')->select("
                SELECT a.FTNO_TRANSAKSI AS NOTRANS, a.FTKD_PASIEN AS NORM, a.FTKD_UNIT AS KDUNIT, a.FTTGL_TRANSAKSI AS TGLTRANS, e.NAMAPASIEN
                FROM TRANSAKSIPASIEN AS a
                INNER JOIN PASIEN AS e ON a.FTKD_PASIEN = e.KD_PASIEN
                WHERE a.FTKD_UNIT = 'PK019' AND FTBATAL = 0");
        return DataTables::of($data)
        ->make(true);
    }

    public function tableKirimRIS(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        // return $request->tgl_transaksi;
        $tgl    = date('Y-m-d H:i:s', strtotime($request->tgl_transaksi));
        $status = $request->status;

        switch ($status) {
            case 'RJ':
                $data = DB::connection('sqlsrv_bill_local')->table('KUNJUNGANPASIEN')
                        ->join('TRANSAKSIPASIEN', 'KPNO_TRANSAKSI', '=', 'FTNO_TRANSAKSI')
                        ->join('PASIEN', 'KPKD_PASIEN', '=', 'KD_PASIEN')
                        ->join('POLIKLINIK', 'KPKD_POLY', '=', 'FMPKLINIK_ID')
                        ->select("KPNO_TRANSAKSI", "KPKD_PASIEN", "KPTGL_PERIKSA", "KD_CUSTOMER", "FMPKLINIKN", "NAMAPASIEN", "TGL_LAHIR")
                        ->where("KPTGL_PERIKSA", $tgl)
                        ->whereNotIn("KPKD_POLY", ['PK018', 'PK019', 'PK020', 'PK029'])
                        ->where("FTBATAL", 0);
                break;
            case 'RI':
                $data = DB::connection('sqlsrv_bill_local')->table('PASIENRAWATINAP')->join('KAMAR', 'PRWIKD_KAMAR', '=', 'FMKKAMAR_ID')->join('PASIEN', 'PRWIKD_PASIEN', '=', 'KD_PASIEN')
                        ->select("PRWINO_TRANSAKSI AS KPNO_TRANSAKSI", "PRWIKD_PASIEN AS KPKD_PASIEN", "PRWITGL_MASUK AS KPTGL_PERIKSA", "PRWIKD_CUSTOMER AS KD_CUSTOMER", "FMKNAMA_KAMAR AS FMPKLINIKN", "NAMAPASIEN", "TGL_LAHIR")
                        ->where("PRWITGL_MASUK", $tgl)
                        ->where("PRWITGL_KELUAR", NULL)
                        ->where("PRWITGL_KELUAR", '>=', $tgl)
                        ->orderBy("PRWINO_URUT", "DESC");
                break;
            default:
                $data = DB::connection('sqlsrv_bill_local')->table('KUNJUNGANPASIEN')
                        ->join('TRANSAKSIPASIEN', 'KPNO_TRANSAKSI', '=', 'FTNO_TRANSAKSI')
                        ->join('PASIEN', 'KPKD_PASIEN', '=', 'KD_PASIEN')
                        ->join('POLIKLINIK', 'KPKD_POLY', '=', 'FMPKLINIK_ID')
                        ->select("KPNO_TRANSAKSI", "KPKD_PASIEN", "KPTGL_PERIKSA", "KD_CUSTOMER", "FMPKLINIKN", "NAMAPASIEN", "TGL_LAHIR")
                        ->where("KPTGL_PERIKSA", $tgl)
                        ->where("KPKD_POLY", 'PK019')
                        ->where("FTBATAL", 0);
                break;
        }
        
        return DataTables::of($data)
        ->make(true);
    }

    // public function printData(Request $request)
    // {
    //     $data = $this->getData($request);
    //     if (!$data) {
    //         return redirect('');
    //     }
    //     $title = 'CETAK-'.$data[0]->patIdBaca;
    //     $mpdf = new Mpdf([
    //         'tempDir' =>  storage_path('framework'),
    //         'default_font' => 'Arial',
    //     ]);

    //     $mpdf->setTitle($title);

    //     $margin_left = 5;
    //     $margin_right = 5;
    //     $margin_top = 5;
    //     $margin_bottom = 5;
    //     $paper_type = 'A4';

    //     $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
    //     $mpdf->Image(public_path("storage/image/kop_atas_bintang1.jpg"), 30, 0);

    //     $ttd = DB::table('TTD_DRRAD')->where('namaDokter', '=', $data[0]->additional_data->FMDDOKTERN)->first();

    //     $mpdf->WriteHTML(view('k-dicom.explorer.pdf', [
    //         'bacaan' => nl2br($data[0]->tempBaca),
    //         'data' => $data,
    //         'ttd'  => public_path($ttd->sourceTTD),
    //     ]));

    //     $mpdf->Output();
    // }

    public function printBacaan(Request $request)
    {
        $data = $this->getDataBacaan($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'CETAK-'.$data->MRHNO_TRANSAKSI;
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

        $ttd = DB::table('TTD_DRRAD')->where('namaDokter', '=', $data->FMDDOKTERN)->first();

        $barcode = TEMP_IMPORTDATA::select('TEMP_BC')->where('TEMP_TRANS', $data->MRHNO_TRANSAKSI)->where('TEMP_NOMER', $data->MRHNOMER)->first();

        $mpdf->WriteHTML(view('k-dicom.explorer.pdf-card', [
            'bacaan'    => nl2br($data->MRHHASIL),
            'data'      => $data,
            'ttd'       => public_path($ttd->sourceTTD),
            'barcode'   => !empty($barcode->TEMP_BC) ? public_path('storage/barcode/'.$barcode->TEMP_BC) : '',
        ]));

        $mpdf->Output();
    }

    public function printLabel1(Request $request)
    {
        $data = $this->getDataBacaan($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'CETAK LABEL1 - '.$data->MRHNO_TRANSAKSI;

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $content = '<table width="100%" border="0" cellpadding="0" cellspacing="0">';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:15px;">';
        $content .= '<h3><strong>' . $data->NAMAPASIEN . '</strong></h3>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:15px;">';
        $content .= '<h4><strong>' . $data->MRHKD_PASIEN . '</strong></h4>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:15px;">';
        $content .= '<h4><strong>' . date('Y-m-d', strtotime($data->TGL_LAHIR)) . ' / ' . ($data->JENIS_KELAMIN == 1 ? 'L' : 'P') . '</strong></h4>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '</table>';

        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($content);
        $mpdf->AddPage('P');

        $mpdf->Output();

    }
    
    public function printLabel2(Request $request)
    {
        $data = $this->getDataLabel($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'CETAK LABEL2 - '.$data->FTNO_TRANSAKSI;

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $usia = date_diff(date_create(date('Y-m-d', strtotime($data->TGL_LAHIR))), date_create(date('Y-m-d')));

        $content = '<table width="100%" border="0">';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<h3><strong>' . $data->FTKD_PASIEN . ' / '. $data->kamar .'</strong></h3>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<h3><strong>' . $data->NAMAPASIEN . '</strong></h3>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<h4><strong>' . date('Y-F-d', strtotime($data->TGL_LAHIR)) . ' / ' . $usia->y . ' Th / ' . ($data->JENIS_KELAMIN == 1 ? 'LAKI-LAKI' : 'PEREMPUAN') . '</strong></h4>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;padding-bottom: 30px;font-size:10px;">';
        $content .= '<h5>' . $data->ALAMAT . '</h5>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<h4p><i>' . $data->KPKD_DOKTERPENGIRIMN . '</i></p>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<p><i>' . date('Y-F-d', strtotime($data->FTTGL_TRANSAKSI)) . '</i></p>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<p><i>' . $data->FDTKDPRODUKN . '</i></p>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;margin-top:10px;font-size:10px;">';
        $content .= '<small><i>' . $data->diag . '</i></small>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '</table>';

        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($content);
        $mpdf->AddPage('P');

        $mpdf->Output();

    }

    public function printLabel3(Request $request)
    {
        $data = $this->getDataLabel($request);
        if (!$data) {
            return redirect('');
        }
        $title = 'CETAK LABEL3 - '.$data->FTNO_TRANSAKSI;

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => storage_path('framework'),
            'default_font' => 'Arial',
        ]);

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="preview.pdf"');

        $usia = date_diff(date_create(date('Y-m-d', strtotime($data->TGL_LAHIR))), date_create(date('Y-m-d')));

        $content = '<table width="100%" border="0">';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<h3><strong>' . $data->FTKD_PASIEN . '</strong></h3>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<h3><strong>' . $data->NAMAPASIEN . '</strong></h3>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<h4><strong>' . date('Y-F-d', strtotime($data->TGL_LAHIR)) . ' / ' . $usia->y . ' Th / ' . ($data->JENIS_KELAMIN == 1 ? 'LAKI-LAKI' : 'PEREMPUAN') . '</strong></h4>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;padding-bottom: 30px;font-size:10px;">';
        $content .= '<h5>' . $data->ALAMAT . '</h5>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<h4p><i>' . $data->KPKD_DOKTERPENGIRIMN . '</i></p>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<p><i>' . date('Y-F-d', strtotime($data->FTTGL_TRANSAKSI)) . '</i></p>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '<tr>';
        $content .= '<td style="text-align: center;font-size:10px;">';
        $content .= '<p><i>' . $data->FDTKDPRODUKN . '</i></p>';
        $content .= '</td>';
        $content .= '</tr>';
        $content .= '</table>';

        $mpdf->setTitle($title);
        $mpdf->SetHTMLHeader($content);
        $mpdf->AddPage('P');

        $mpdf->Output();

    }

    // public function cetakSeries(Request $request)
    // {
    //     $data = $this->getDataSeries($request);
    //     if (!$data) {
    //         return redirect('');
    //     }
    //     $title = 'CETAK-'.$data[0]->patIdBaca;
    //     $mpdf = new Mpdf([
    //         'tempDir' =>  storage_path('framework'),
    //         'default_font' => 'Arial',
    //     ]);

    //     $mpdf->setTitle($title);

    //     $margin_left = 5;
    //     $margin_right = 5;
    //     $margin_top = 5;
    //     $margin_bottom = 5;
    //     $paper_type = 'A4';

    //     $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', '', $paper_type);
    //     $mpdf->Image(public_path("storage/image/kop_atas_bintang1.jpg"), 30, 0);

    //     $ttd = DB::table('TTD_DRRAD')->where('namaDokter', '=', $data[0]->additional_data->FMDDOKTERN)->first();

    //     $mpdf->WriteHTML(view('k-dicom.explorer.pdf', [
    //         'bacaan'    => nl2br($data[0]->tempBaca),
    //         'data'      => $data,
    //         'ttd'       => public_path($ttd->sourceTTD),
    //         'barcode'   => public_path('storage/barcode/'.$data[0]->sc_barcode),
    //     ]));

    //     $mpdf->Output();
    // }

    // public function cetakDataBilling(Request $request)
    // {
    //     $data = $this->getDataBill($request);

    //     if (!$data) {
    //         return response()->json([
    //             'metadata' => [
    //                 'code' => 404,
    //                 'message' => 'Data not found'
    //             ]
    //         ]);
    //     }

    //     $title = 'CETAK-' . $data[0]->FTNO_TRANSAKSI;
    //     $mpdf = new Mpdf([
    //         'tempDir' => storage_path('framework'),
    //         'default_font' => 'Arial',
    //     ]);

    //     $mpdf->setTitle($title);

    //     $margin_left = 5;
    //     $margin_right = 5;
    //     $margin_top = 5;
    //     $margin_bottom = 5;
    //     $paper_type = 'A4';

    //     $mpdf->AddPage('P', '', '', '', '', $margin_left, $margin_right, $margin_top, $margin_bottom, 5, 5, '', '', '', '', '', '', '', '', $paper_type);
    //     $mpdf->Image(public_path("storage/image/kop_atas_bintang1.jpg"), 30, 0);

    //     $ttd = DB::table('TTD_DRRAD')->where('namaDokter', '=', $data[0]->additional_data->FMDDOKTERN)->first();

    //     $html = view('k-dicom.explorer.pdfbill', [
    //         'bacaan' => nl2br($data[0]->MRHHASIL),
    //         'data' => $data,
    //         'ttd' => public_path($ttd->sourceTTD),
    //     ])->render();

    //     $mpdf->WriteHTML($html);
    //     $pdfContent = $mpdf->Output('', 'S'); // Output as a string for AJAX response

    //     return response($pdfContent)->header('Content-Type', 'application/pdf');
    // }

    // private function getData($request)
    // {
    //     $RadiImage = RAD_BACA::where('idBaca', '=', $request->idRad)
    //         ->get();

    //         $additionalData = DB::connection('sqlsrv_bill')
    //         ->table('KUNJUNGANPASIEN')
    //         ->join('PASIEN', 'KUNJUNGANPASIEN.KPKD_PASIEN', '=', 'PASIEN.KD_PASIEN')
    //         ->join('DOKTER', 'KUNJUNGANPASIEN.KPKD_DOKTER', '=', 'DOKTER.FMDDOKTER_ID')
    //         ->where('KUNJUNGANPASIEN.KPNO_TRANSAKSI', '=', $RadiImage[0]->bilNoTrans)
    //         ->get();

    //         $RadiImage->map(function ($item) use ($additionalData) {
    //             $additionalDatum = $additionalData->where('KPNO_TRANSAKSI', $item->bilNoTrans)->first();
    //             $item->additional_data = $additionalDatum;
    //             return $item;
    //         });
            
    //     return $RadiImage;
    // }

    // private function getDataSeries($request)
    // {
    //     $RadiImage = RAD_BACA::where('idSerBaca', '=', $request->idSerBaca)
    //         ->get();

    //         $additionalData = DB::connection('sqlsrv_bill')
    //         ->table('KUNJUNGANPASIEN')
    //         ->join('PASIEN', 'KUNJUNGANPASIEN.KPKD_PASIEN', '=', 'PASIEN.KD_PASIEN')
    //         ->join('DOKTER', 'KUNJUNGANPASIEN.KPKD_DOKTER', '=', 'DOKTER.FMDDOKTER_ID')
    //         ->where('KUNJUNGANPASIEN.KPNO_TRANSAKSI', '=', $RadiImage[0]->bilNoTrans)
    //         ->get();

    //         $RadiImage->map(function ($item) use ($additionalData) {
    //             $additionalDatum = $additionalData->where('KPNO_TRANSAKSI', $item->bilNoTrans)->first();
    //             $item->additional_data = $additionalDatum;
    //             return $item;
    //         });
            
    //     return $RadiImage;
    // }

    // private function getDataBill($requestbill)
    // {
    //     $RadiImage = DB::connection('sqlsrv_bill')
    //         ->table('TRANSAKSIPASIEN')
    //         ->join('RAD_HASIL', 'MRHNO_TRANSAKSI', '=', 'FTNO_TRANSAKSI')
    //         ->where('FTNO_TRANSAKSI', '=', $requestbill->idRad)
    //         ->where('MRHNOMER', '=', $requestbill->urut)
    //         ->get();

    //         $additionalData = DB::connection('sqlsrv_bill')
    //         ->table('KUNJUNGANPASIEN')
    //         ->join('PASIEN', 'KUNJUNGANPASIEN.KPKD_PASIEN', '=', 'PASIEN.KD_PASIEN')
    //         ->join('DOKTER', 'KUNJUNGANPASIEN.KPKD_DOKTER', '=', 'DOKTER.FMDDOKTER_ID')
    //         ->where('KUNJUNGANPASIEN.KPNO_TRANSAKSI', '=', $RadiImage[0]->FTNO_TRANSAKSI)
    //         ->get();

    //         $RadiImage->map(function ($item) use ($additionalData) {
    //             $additionalDatum = $additionalData->where('KPNO_TRANSAKSI', $item->FTNO_TRANSAKSI)->first();
    //             $item->additional_data = $additionalDatum;
    //             return $item;
    //         });
            
    //     return $RadiImage;
    // }

    // private function convertDate($dateStr) {
    //     if ($dateStr && strlen($dateStr) === 8) {
    //         return substr($dateStr, 0, 4) . '-' . substr($dateStr, 4, 2) . '-' . substr($dateStr, 6, 2);
    //     }
    //     return null; 
    // }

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

    private function getDataBacaan($request){
        $data = DB::connection('sqlsrv_bill')
                    ->table('RAD_HASIL')
                    ->join('KUNJUNGANPASIEN', 'MRHNO_TRANSAKSI', '=', 'KPNO_TRANSAKSI')
                    ->join('DOKTER', 'KPKD_DOKTER', '=', 'FMDDOKTER_ID')
                    ->join('PASIEN', 'MRHKD_PASIEN', '=', 'KD_PASIEN')
                    ->select('NAMAPASIEN', 'MRHNO_TRANSAKSI', 'MRHKD_PASIEN', 'TGL_LAHIR', 'KPJAM_MASUK', 'KPKD_DOKTERPENGIRIMN', 'JENIS_KELAMIN', 'FMDDOKTERN', 'MRHTGL_MASUK', 'MRHHASIL', 'ALAMAT', 'MRHNOMER')
                    ->where('MRHNO_TRANSAKSI', $request->trans)
                    ->where('MRHNOMER', $request->nomer)
                    ->first();

        return $data;
    }

    private function getDataLabel($request){
        $data = DB::connection('sqlsrv_bill')
                    ->table('TRANSAKSIPASIEN')
                    ->join('TRANSAKSIPASIEND', 'FTNO_TRANSAKSI', '=', 'FDTNO_TRANSAKSI')
                    ->join('KUNJUNGANPASIEN', 'FTNO_TRANSAKSI', '=', 'KPNO_TRANSAKSI')
                    ->join('DOKTER', 'KPKD_DOKTER', '=', 'FMDDOKTER_ID')
                    ->join('PASIEN', 'FTKD_PASIEN', '=', 'KD_PASIEN')
                    ->select('NAMAPASIEN', 'FTNO_TRANSAKSI', 'FTKD_PASIEN', 'TGL_LAHIR', 'KPJAM_MASUK', 'KPKD_DOKTERPENGIRIMN', 'JENIS_KELAMIN', 'FMDDOKTERN', 'FTTGL_TRANSAKSI', 'ALAMAT', 'FDTKDPRODUKN')
                    ->where('FTNO_TRANSAKSI', $request->trans)
                    ->where('FDTNOMER', $request->nomer)
                    ->first();           

        $check_rj   = DB::connection('sqlsrv_bill')
                        ->table('ERMRADMINTA')
                        ->JOIN('KUNJUNGANPASIEN', 'notrans', '=', 'KPNO_TRANSAKSI')
                        ->whereBetween('tanggal', [
                            \Carbon\Carbon::parse($data->FTTGL_TRANSAKSI)->subDays(3)->startOfDay()->format('Y-m-d'),
                            \Carbon\Carbon::parse($data->FTTGL_TRANSAKSI)->endOfDay()->format('Y-m-d')
                        ])
                        ->where('norm', $data->FTKD_PASIEN)
                        ->first();

        if(!empty($check_rj)){
            $get_kamar   = DB::connection('sqlsrv_bill')
                            ->table('POLIKLINIK')
                            ->select('FMPKLINIKN')
                            ->where('FMPKLINIK_ID', $check_rj->KPKD_POLY)
                            ->first();
            $get_diagn   = DB::connection('sqlsrv_rj')
                            ->table('t_diagnosarm')->select('diagnosadetail_diagnosarm')->where('notrans_diagnosarm', $check_rj->notrans)->first();
            $data->kamar = $get_kamar->FMPKLINIKN;
            $data->diag  = $get_diagn->diagnosadetail_diagnosarm;
        }
        else{
            $check_ri        = DB::connection('sqlsrv_ri')
                                ->table('RE_ERM_REQ_LABRAD')
                                ->whereBetween('TANGGAL_PERMINTAAN', [
                                    \Carbon\Carbon::parse($data->FTTGL_TRANSAKSI)->startOfDay()->format('Y-m-d H:i:s'),
                                    \Carbon\Carbon::parse($data->FTTGL_TRANSAKSI)->addDay()->endOfDay()->format('Y-m-d H:i:s')
                                ])
                                ->where('KD_PASIEN', $data->FTKD_PASIEN)
                                ->where('IS_LABORAT', 0)
                                ->first();

            if(!empty($check_ri)){
                if($check_ri->RUANG_ID == 'PK011'){
                    $get_kamar   = DB::connection('sqlsrv_bill')
                                    ->table('POLIKLINIK')
                                    ->select('FMPKLINIKN')
                                    ->where('FMPKLINIK_ID', $check_ri->RUANG_ID)
                                    ->first();
                }
                else{
                    $get_kamar   = DB::connection('sqlsrv_bill')
                                    ->table('KAMAR')
                                    ->select('FMKNAMA_KAMAR')
                                    ->where('FMKKAMAR_ID', $check_ri->RUANG_ID)
                                    ->first();
                }
                $get_diagn       = DB::connection('sqlsrv_ri')
                                    ->table('RE_ERM_AS_AWAL')->select('DIAG_PRIMER')->where('TRANS', $check_ri->TRANS)->first();
                $data->kamar     = !empty($get_kamar->FMKNAMA_KAMAR) ? $get_kamar->FMKNAMA_KAMAR : '';
                $data->diag      = !empty($get_diagn->DIAG_PRIMER) ? $get_diagn->DIAG_PRIMER : '';
            }
        }

        return $data;
    }
    
}
