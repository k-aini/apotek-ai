<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Exception;
use App\Models\RAD_BACA;
use App\Models\RAD_HASIL;
use App\Models\vwRAD_HASIL;
use Yajra\DataTables\DataTables;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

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
        $apiUrl = 'http://53.2.0.2:8042/studies';
        $username = 'KSHSEMARANG';
        $password = 'K5hT!gaSm$g';
        $credentials = base64_encode($username . ':' . $password);

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $credentials,
        ])->get($apiUrl)->body();
        
        // Pengecekan apakah respons adalah JSON yang valid
        if (json_decode($response)) {
            $res = json_decode($response, true);
        
            $data = [];
            foreach ($res as $key => $r) {
                $response1 = Http::withHeaders([
                    'Authorization' => 'Basic ' . $credentials,
                ])->get('http://53.2.0.2:8042/studies/' . $r)->body();
        
                // Pengecekan apakah respons adalah JSON yang valid
                if (json_decode($response1)) {
                    $res1 = json_decode($response1, true);
        
                    $response2 = Http::withHeaders([
                        'Authorization' => 'Basic ' . $credentials,
                    ])->get('http://53.2.0.2:8042/studies/' . $r . '/series')->body();
        
                    // Pengecekan apakah respons adalah JSON yang valid
                    if (json_decode($response2)) {
                        $res2 = json_decode($response2, true);
        
                        $data[$r] = [
                            'study' => $res1,
                            'series' => $res2,
                        ];
                    } else {
                        // Tangani jika respons tidak dalam format JSON yang valid
                        // Misalnya, tampilkan pesan kesalahan atau lakukan tindakan yang sesuai
                    }
                } else {
                    // Tangani jika respons tidak dalam format JSON yang valid
                    // Misalnya, tampilkan pesan kesalahan atau lakukan tindakan yang sesuai
                }
            }
        } else {
            // Tangani jika respons tidak dalam format JSON yang valid
            // Misalnya, tampilkan pesan kesalahan atau lakukan tindakan yang sesuai
        }
        $dataexist = RAD_BACA::all();
        // Kembalikan view dengan data yang diambil dari API
        return view('k-dicom.explorer.index', [
            'url' => url('/explorer/printData'),
            'data' => $data,
            'dataexist' => $dataexist,
        ]);
    }

    public function formDetail(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $apiUrl      = 'http://53.2.0.2:8042/series';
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
            $ch1 = curl_init('http://53.2.0.2:8042/series/' . $r);
            curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch1, CURLOPT_HTTPHEADER, array(
                'Authorization: Basic ' . $credentials,
            ));
            $response1 = curl_exec($ch1);
            $res1 = json_decode($response1, true);
            curl_close($ch1);

            if($res1['ParentStudy'] == $request->id){
                $data[] = $res1;

                $ch2 = curl_init('http://53.2.0.2:8042/series/' . $r. '/patient');
                curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch2, CURLOPT_HTTPHEADER, array(
                    'Authorization: Basic ' . $credentials,
                ));
                $response2 = curl_exec($ch2);
                $res2 = json_decode($response2, true);
                curl_close($ch2);
                $patient[] = $res2;

                $ch3 = curl_init('http://53.2.0.2:8042/series/' . $r. '/study');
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

        // $datareader = RAD_BACA::where('idStuBaca', '=', $request->id)->first();

        return view('k-dicom.explorer.form', [
            'url' => url('/explorer/insertData'),
            'data' => $data,
            'patient' => $patient,
            'studies' => $studies,
            'reader' => $reader,
            // 'datareader' => $datareader,
        ]);
    }

    public function cetakPerSeries(Request $request)
    {
        return view('k-dicom.explorer.cetakseries', [
            'url' => url('/explorer/cetakSeries'),
            'id' => $request->id,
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
                    'stuInstanBaca'     => $request->inStud,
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
                    'stuInstanBaca'     => $request->inStud,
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

    public function tableMain(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        $apiUrl = 'http://localhost/Orthanc/studies';
        $username = 'KSHSEMARANG';
        $password = 'K5hT!gaSm$g';
        $credentials = base64_encode($username . ':' . $password);

        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . $credentials,
        ])->get($apiUrl)->body();

        $res = json_decode($response, true);

        $data = [];
        foreach ($res as $key => $r) {
            $response1 = Http::withHeaders([
                'Authorization' => 'Basic ' . $credentials,
            ])->get('http://localhost/Orthanc/studies/' . $r)->body();

            $res1 = json_decode($response1, true);

            $response2 = Http::withHeaders([
                'Authorization' => 'Basic ' . $credentials,
            ])->get('http://localhost/Orthanc/studies/' . $r . '/series')->body();

            $res2 = json_decode($response2, true);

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
                    $readData = $dataexist->where('idStuBaca', $study['ID'])->first();
                    $btn = 'Readed by ' . $readData->readed_by . '. ';
                    $btn .= '<a href="#" data-bs-toggle="modal" data-title="BACA HASIL ALAT" data-post-id="' . $study['ID'] . '" data-action-url="explorer/formDetail" data-bs-target="#form-modal">';
                    $btn .= 'Lihat hasil bacaan</a>';
                }

                return $btn;
            })

            ->addColumn('cetak', function ($data) use ($dataexist) {
                $study = $data['study'];
                $series = $data['series'];

                $cetak = '-';

                $isRead = $dataexist->contains('idStuBaca', $study['ID']);

                if ($isRead) {
                    $readData = $dataexist->where('idStuBaca', $study['ID'])->first();
                    $cetak = '<a onclick="printERM(\'' . $readData->idBaca . '\');" style="color:blue;" title="Print Hasil Pemeriksaan"><center><i class="icon-printer"></i></center></a>';
                }

                return $cetak;
            })
            ->rawColumns(['btn', 'cetak'])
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
        ->addColumn('btn', function ($data) {
                $btn = '<center>' .
                    '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                    '<a onclick="printPerSeries(\'' . $data->idSerBaca . '\');" style="color:blue;" title="Print Hasil Bacaan Per Series"><center><i class="icon-printer"></i></center></a>' .
                    '</div>' .
                    '</center>';
    
            return $btn;
        })
        ->rawColumns(['btn'])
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
            'bacaan' => nl2br($data[0]->tempBaca),
            'data' => $data,
            'ttd'  => public_path($ttd->sourceTTD),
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
    
}
