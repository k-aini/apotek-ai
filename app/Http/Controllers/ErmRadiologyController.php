<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Exception;
use Yajra\DataTables\DataTables;
use App\Models\ERM_RADIOLOGY;
use App\Models\ERM_RADIOLOGY_IMAGE;
use App\Models\ERMRADMINTA;
use App\Models\ERMRAD_TRANSFER;
use App\Models\RAD_HASIL;
use App\Models\RE_ERM_REQ_LABRAD;
use App\Models\RE_ERM_REQ_LABRAD_DETAIL;
use App\Models\RE_ERM_RAD_IMAGE;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;
use Illuminate\Support\Str;

class ErmRadiologyController extends Controller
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

        return view('k-dicom.ermradiology.index', [
            'url'             => url('/ermradiology/insertData'),
        ]);
    }

    public function findPasien(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('k-dicom.ermradiology.findpasien', [
            'url' => url('/ermradiology/insertData'),
        ]);
    }

    // public function listPasien(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     return view('k-dicom.ermradiology.listpasien', [
    //         'url' => url('/ermradiology/printData'),
    //     ]);
    // }

    public function doneERM(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('k-dicom.ermradiology.doneerm', [
            'url' => url('/ermradiology/saveDoneERM'),
        ]);
    }

    // public function templateRadiologi(Request $request)
    // {
    //     try {
    //         if (!$request->ajax()) {
    //             return redirect('');
    //         }

    //         $this->response = TEMPLATE_RADIOLOGY::where('kdProduk', '=', $request->kdproduk)->first();
    //         $this->message = "Data berhasil didapat";
    //         // DB::commit();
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

    // public function getFile(Request $request)
    // {
    //     try {
    //         if (!$request->ajax()) {
    //             return redirect('');
    //         }

    //         $data = [];
    //         $username = 'KSHSEMARANG';
    //         $password = 'Ksh3sm12g';
    
    //         $credentials = base64_encode($username . ':' . $password);
    //         foreach($request->instances as $req){
    //             $ch1 = curl_init('http://53.2.0.2:8042/instances/'.$req.'/file');
    //             $fp = fopen(public_path("storage/DICOM/".date('Y-m-d')."-".$req.".dcm"), 'w');

    //             curl_setopt($ch1, CURLOPT_FILE, $fp);
    //             // curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
    //             curl_setopt($ch1, CURLOPT_HEADER, 0);
    //             curl_setopt($ch1, CURLOPT_HTTPHEADER, array(
    //                 'Authorization: Basic ' . $credentials,
    //             ));
            
    //             $response1 = curl_exec($ch1);
    //             $withoutC      = "storage/DICOM/".date('Y-m-d')."-".$req.".dcm";

    //             array_push($data, $withoutC);
    //             curl_close($ch1);
    //             fclose($fp);
    //         }
    //         $this->response = $data;
    //         $this->message = "Data berhasil didapat";
    //         // DB::commit();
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

    // public function getDataAlat(Request $request)
    // {
    //     try {
    //         if (!$request->ajax()) {
    //             return redirect('');
    //         }
    //         $data = [];
    //         $getdata = FILE_DICOM_RAD::where('idPasFile', '=', $request->idpasien)->get();
    //         foreach($getdata as $getd){
    //             array_push($data, $getd->namafile);
    //         }
    //         $this->response = $data;
    //         $this->message = "Data berhasil didapat";
    //         // DB::commit();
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

    public function putIntoIndex(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'ID' => 'required',
                'nomer' => 'required',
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
            if($request->rirj == 2){
                $this->response = DB::connection('sqlsrv_ri')
                ->table('RE_ERM_REQ_LABRAD')
                ->select('RE_ERM_REQ_LABRAD.TRANS', 'RE_ERM_REQ_LABRAD.PASIEN','RE_ERM_REQ_LABRAD.KD_PASIEN', 'RE_ERM_REQ_LABRAD.ORDER_LABRAD_ID',
                        'RE_ERM_REQ_LABRAD.TANGGAL_PERMINTAAN', 'RE_ERM_REQ_LABRAD.KODE_ASAL', 'RE_ERM_REQ_LABRAD.IS_LABORAT',
                        'RE_ERM_REQ_LABRAD.STATUS','RE_ERM_REQ_LABRAD.KLINIS',
                )
                ->where('RE_ERM_REQ_LABRAD.TRANS', '=', $request->ID)
                ->where('RE_ERM_REQ_LABRAD.ORDER_LABRAD_ID', '=', $request->nomer)
                ->where('RE_ERM_REQ_LABRAD.TANGGAL_PERMINTAAN', '=', $request->tglpermintaan)
                ->get();
            }
            else{
                $this->response = DB::connection('sqlsrv_bill')
                ->table('ERMRADMINTA')
                ->select('tanggal AS TANGGAL_PERMINTAAN', 'notrans AS TRANS', 'NAMAPASIEN AS PASIEN', 'stsselesai AS STATUS', 'norm AS KD_PASIEN', 'nourut AS ORDER_LABRAD_ID', 'ERMRADMINTA.koded', 'detailrad')
                ->join('PASIEN', 'KD_PASIEN', '=', 'norm')
                ->join('ERMRADDETAIL', 'ERMRADDETAIL.koded', '=', 'ERMRADMINTA.koded')
                ->where('notrans', '=', $request->ID)
                ->get();
            }
            

            $this->message = "Data berhasil dikirim";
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

    public function insertData(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'notrans'          => 'required',
                'produk'     => 'required',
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
            if($request->koderirj == '2'){
                RE_ERM_REQ_LABRAD_DETAIL::whereRaw("TRANS = '".$request->notrans."' AND ORDER_ID = '".$request->nomerurutdet."' AND REQ_LABRAD_ID = '".$request->mhrnomer."'")->update([
                    'STATUS'       => 3,
                    'PROCESS_BY'   => Auth::user()->username,
                    'PROCESS_ON'   => now(),
                ]);
            }
            else{
                $this->response = ERMRADMINTA::where('nourut', '=', $request->mhrnomer)->where('notrans', '=', $request->notrans)->update([
                    'STSSELESAI'    => 1,
                    'IDCLOSE_REQ'   => mt_rand(100000,999999),
                ]);
                ERMRAD_TRANSFER::create([
                    'RADTRF_NOTRANSPOLI'    => $request->notrans,
                    'RADTRF_NOTRANSRAD'     => $request->notransbilling,
                    'RADTRF_USER'           => Auth::user()->username,
                    'RADTRF_TGLTF'          => now(),
                    'RADTRF_IDCLOSE'        => mt_rand(100000,999999),
                ]);
            }

                $path_notrans   = public_path("storage/jpegDicom/".date('Y')."/".date('m')."/".$request->notransbilling."/");
                $path_server    = date('Y')."/".date('m')."/".$request->notransbilling."/";

                if (!is_dir($path_notrans)) {
                    mkdir($path_notrans, 0777, true);
                }

                if (!is_dir($path_server)) {
                    mkdir($path_server, 0777, true);
                }

                if ($request->hasFile('uploadGambar')) {
                    $files = $request->file('uploadGambar');
                    $i=1;
                    foreach ($files as $file) {
                        $filename   = $file->getClientOriginalName();
                        $file->move($path_notrans, $filename);
                        
                        $remoteFilePath = $path_server.$filename;

                        if (Storage::disk('ftp')->put($remoteFilePath, file_get_contents($file))) {
                            
                        }


                        if (Storage::disk('ftp_d')->put($remoteFilePath, file_get_contents($file))) {
                            RE_ERM_RAD_IMAGE::create([
                                'KD_TRANSAKSI'          => $request->notransbilling,
                                'ORDER_BY'              => $i,
                                'KD_PERMINTAAN'         => $request->kodeasal,
                                'IMAGE'                 => './Assets/images/RAD_FILE/TRANSFER/'.$remoteFilePath,
                                'DETAIL'                => NULL,
                                'CREATED_BY'            => Auth::user()->username,
                                'CREATED'               => now(),
                                'UPDATED'               => NULL,
                                'UPDATED_BY'            => NULL,
                                'MRHNO'                 => $request->orderbill,
                            ]);
                        }
                        $i++;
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

    // public function saveImageFromDicom(Request $request)
    // {
    //     try {
    //         if (!$request->ajax()) {
    //             return redirect('');
    //         }
    //         $gambarData     = $request->input('gambar');
    //         $path_y         = public_path("storage/JpegDicom/".date('Y')."/");
    //         $path_m         = public_path("storage/JpegDicom/".date('Y')."/".date('m')."/");
    //         $path_norm      = public_path("storage/JpegDicom/".date('Y')."/".date('m')."/".$request->input('norm')."/");

    //         if (!is_dir($path_y)) {
    //             mkdir($path_y, 0777, true);
    //             mkdir($path_m, 0777, true);
    //             mkdir($path_norm, 0777, true);
    //         }
    //         else{
    //             if (!is_dir($path_m)) {
    //                 mkdir($path_m, 0777, true);
    //                 mkdir($path_norm, 0777, true);
    //             }
    //             else{
    //                 if (!is_dir($path_norm)) {
    //                     mkdir($path_norm, 0777, true);
    //                 }
    //             }
    //         }

    //         $imageName = 'dicom_' . $request->input('norm') . '_'. rand() .'.png';
    //         $imagePath = $path_norm . '/' . $imageName;
    //         list($type, $gambarData) = explode(';', $gambarData);
    //         list(, $gambarData)      = explode(',', $gambarData);
    //         $gambarData = base64_decode($gambarData);
    //         file_put_contents($imagePath, $gambarData);

    //         DB::beginTransaction();
    //         $this->response = FILE_DICOM_RAD::create([
    //             'idFile'        => md5($request->input('norm')),
    //             'idPasFile'     => $request->input('norm'),
    //             'namaPasFile'   => $request->input('namapasien'),
    //             'namafile'      => "storage/JpegDicom/".date('Y')."/".date('m')."/".$request->input('norm')."/". $imageName,
    //             'created_by'    => Auth::user()->username,
    //         ]);
    //         $this->message = "Data berhasil didapat";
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

    public function saveDoneERM(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return redirect('');
            }
            $validator = Validator::make($request->all(), [
                'nomerorder'     => 'required',
                'nopermermtrans'     => 'required',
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

            $this->response = RE_ERM_REQ_LABRAD::whereRaw("TRANS = '".$request->nopermermtrans."' AND ORDER_LABRAD_ID = '".$request->nomerorder."'")->update([
                'STATUS'            => 2,
                'LASTMODIFIED'      => now(),
                'TANGGAL_SELESAI'   => now(),
                'USER_SELESAI'      => Auth::user()->username,
                'TRANS_RADLAB'      => $request->nobilling,
            ]);

            RE_ERM_REQ_LABRAD_DETAIL::whereRaw("TRANS = '".$request->nopermermtrans."' AND REQ_LABRAD_ID = '".$request->nomerorder."'")->update([
                'STATUS'            => 3,
                'PROCESS_ON'        => now(),
                'PROCESS_BY'        => Auth::user()->username,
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

    public function tableFind(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }

        if ($request->rirj == '2') {
            if ($request->pilpasien === '2') {
                $data = DB::connection('sqlsrv_ri')
                    ->table('RE_ERM_REQ_LABRAD')
                    ->select('RE_ERM_REQ_LABRAD.TRANS', 'RE_ERM_REQ_LABRAD.PASIEN', 'RE_ERM_REQ_LABRAD.TANGGAL_PERIKSA', 'RE_ERM_REQ_LABRAD.KODE_ASAL', 'RE_ERM_REQ_LABRAD.ORDER_LABRAD_ID',
                        'RE_ERM_REQ_LABRAD.IS_LABORAT', 'RE_ERM_REQ_LABRAD.TANGGAL_PERMINTAAN', 'RE_ERM_REQ_LABRAD.STATUS')
                    ->where('RE_ERM_REQ_LABRAD.IS_LABORAT', '=', 0)
                    ->get();
            } else {
                $data = DB::connection('sqlsrv_ri')
                    ->table('RE_ERM_REQ_LABRAD')
                    ->select('RE_ERM_REQ_LABRAD.TRANS', 'RE_ERM_REQ_LABRAD.PASIEN', 'RE_ERM_REQ_LABRAD.TANGGAL_PERIKSA', 'RE_ERM_REQ_LABRAD.KODE_ASAL', 'RE_ERM_REQ_LABRAD.ORDER_LABRAD_ID',
                        'RE_ERM_REQ_LABRAD.IS_LABORAT', 'RE_ERM_REQ_LABRAD.TANGGAL_PERMINTAAN', 'RE_ERM_REQ_LABRAD.STATUS')
                    ->where('RE_ERM_REQ_LABRAD.IS_LABORAT', '=', 0)
                    ->where(DB::raw("FORMAT(TANGGAL_PERMINTAAN, 'yyyy-MM-dd')"), '=', $request->tgl_transaksi)
                    ->get();
            }
        } else {
            if ($request->pilpasien === '2') {
                $data = DB::connection('sqlsrv_bill')
                    ->table('ERMRADMINTA')
                    ->select('tanggal AS TANGGAL_PERMINTAAN', 'notrans AS TRANS', 'NAMAPASIEN AS PASIEN', 'stsselesai AS STATUS', 'norm', 'nourut AS ORDER_LABRAD_ID')
                    ->join('PASIEN', 'KD_PASIEN', '=', 'norm')
                    ->get();
            } else {
                $data = DB::connection('sqlsrv_bill')
                    ->table('ERMRADMINTA')
                    ->select('tanggal AS TANGGAL_PERMINTAAN', 'notrans AS TRANS', 'NAMAPASIEN AS PASIEN', 'stsselesai AS STATUS', 'norm', 'nourut AS ORDER_LABRAD_ID')
                    ->join('PASIEN', 'KD_PASIEN', '=', 'norm')
                    ->where('tanggal', '=', $request->tgl_transaksi)
                    ->get();
            }
        }
            
        return DataTables::of($data)
            ->addColumn('status', function ($data) use ($request){
                if($request->rirj == '2'){
                    if($data->STATUS == 0){
                        $status = '<center>' .
                                    '<td>BATAL</td>'.
                                '</center>';
                    }
                    else if($data->STATUS == 1){
                        $status = '<center>' .
                                    '<td>SEDANG DI PROSES</td>'.
                                '</center>';
                    }
                    else if($data->STATUS == 2){
                        $status = '<center>' .
                                    '<td>SELESAI DI PROSES</td>'.
                                '</center>';
                    }
                }
                else{
                    if($data->STATUS == 0){
                        $status = '<center>' .
                                    '<td>SEDANG DI PROSES</td>'.
                                '</center>';
                    }
                    else{
                        $status = '<center>' .
                                    '<td>SELESAI DI PROSES</td>'.
                                '</center>';
                    }
                }
                
                return $status;
            })
            ->addColumn('btn', function ($data) use ($request){
                if($request->rirj == '2'){ // 2 Rawat Inap, 1 Rawat Jalan
                    $btn = '<center>' .
                        '<a onclick="sendToIndex(\'' . $data->TRANS . '\', \'' . $data->ORDER_LABRAD_ID . '\', \'' . $data->TANGGAL_PERMINTAAN . '\', 2)" class="btn btn-sm btn-success" title="Klik untuk Validasi"><center><i class="icofont icofont-plus"></i></center></a>'.
                    '</center>';
                }
                else{
                    $btn = '<center>' .
                        '<a onclick="sendToIndex(\'' . $data->TRANS . '\', \'' . $data->ORDER_LABRAD_ID . '\', \'' . $data->TANGGAL_PERMINTAAN . '\', 1)" class="btn btn-sm btn-success" title="Klik untuk Validasi"><center><i class="icofont icofont-plus"></i></center></a>'.
                    '</center>';
                }
                
                return $btn;
            })
            ->rawColumns(['status','btn'])
            ->make(true);
    }

    // public function tableListPasien(Request $request)
    // {
    //     if (!$request->ajax()) {
    //         return redirect('');
    //     }
    //     $data = ERM_RADIOLOGY::all();
    //     return DataTables::of($data)
    //         ->addColumn('btn', function ($data) {
    //             $btn = '<center>' .
    //                 '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
    //                 '<a onclick="printERM(\'' . $data->idRad . '\');" style="color:blue;" title="Print Cetakan ERM"><center><i class="icon-printer"></i></center></a>'.
    //                 '</div>' .
    //                 '</center>';
    //             return $btn;
    //         })
    //         ->rawColumns(['btn'])
    //         ->make(true);
    // }

    public function tableDoneERM(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = DB::connection('sqlsrv_ri')
        ->table('RE_ERM_REQ_LABRAD_DETAIL')
        ->select('RE_ERM_REQ_LABRAD_DETAIL.TRANS','RE_ERM_REQ_LABRAD_DETAIL.KODE_PRODUK','RE_ERM_REQ_LABRAD_DETAIL.PRODUK',
                    'RE_ERM_REQ_LABRAD_DETAIL.IS_LABORAT','RE_ERM_REQ_LABRAD_DETAIL.STATUS',
        )
        ->groupBy('RE_ERM_REQ_LABRAD_DETAIL.TRANS', 'RE_ERM_REQ_LABRAD_DETAIL.KODE_PRODUK','RE_ERM_REQ_LABRAD_DETAIL.PRODUK',
                    'RE_ERM_REQ_LABRAD_DETAIL.IS_LABORAT','RE_ERM_REQ_LABRAD_DETAIL.STATUS',
        )
        ->where('RE_ERM_REQ_LABRAD_DETAIL.IS_LABORAT','=', 0)
        ->where('RE_ERM_REQ_LABRAD_DETAIL.TRANS', '=', $request->trans)
        ->get();

        return DataTables::of($data)
            ->addColumn('status', function ($data) {
                if($data->STATUS == 3){
                    $status = '<center>' .
                                    '<td>Terselesaikan</td>'.
                                '</center>';
                }
                else{
                    $status = '<center>' .
                                    '<td>Belum Terselesaikan</td>'.
                                '</center>';
                }
                return $status;
            })
            ->rawColumns(['status'])
            ->make(true);
    }

    // public function printData(Request $request)
    // {
    //     $data = $this->getData($request);
    //     if (!$data) {
    //         return redirect('');
    //     }
    //     $title = 'CETAK-'.$data[0]->idPas;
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
    //     $mpdf->Image(public_path("storage/image/kop_atas.jpg"), 0, 0);

    //     $ttd = DB::table('TTD_DRRAD')->where('namaDokter', '=', $data[0]->additional_data->FMDDOKTERN)->first();

    //     $mpdf->WriteHTML(view('k-dicom.ermradiology.pdf', [
    //         'data' => $data,
    //         'ttd'  => public_path($ttd->sourceTTD),
    //     ]));

    //     $mpdf->Output();
    // }

    // private function getData($request)
    // {
    //     $RadiImage = ERM_RADIOLOGY_IMAGE::join('ERM_RADIOLOGY', 'idRadHead', '=', 'idRad')
    //         ->where('idRadHead', '=', $request->idRad)
    //         ->get();

    //         $additionalData = DB::connection('sqlsrv_bill')
    //         ->table('KUNJUNGANPASIEN')
    //         ->join('PASIEN', 'KUNJUNGANPASIEN.KPKD_PASIEN', '=', 'PASIEN.KD_PASIEN')
    //         ->join('DOKTER', 'KUNJUNGANPASIEN.KPKD_DOKTER', '=', 'DOKTER.FMDDOKTER_ID')
    //         ->where('KUNJUNGANPASIEN.KPNO_TRANSAKSI', '=', $RadiImage[0]->idBilling)
    //         ->get();

    //         $RadiImage->map(function ($item) use ($additionalData) {
    //             $additionalDatum = $additionalData->where('KPNO_TRANSAKSI', $item->idBilling)->first();
    //             $item->additional_data = $additionalDatum;
    //             return $item;
    //         });
            
    //     return $RadiImage;
    // }
}
