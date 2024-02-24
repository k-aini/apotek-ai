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
use Illuminate\Support\Facades\Artisan;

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

    public function indexviewer($id)
    {
        $data = Prosesdicom::where('dicoId', '=', $id)->first();
        return view('k-dicom.dicomviewer.index', [
            'data'  => $data
        ]);
    }

    public function formImage(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        return view('k-dicom.dicomtojpg.form', []);
    }

    public function saveInstances(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        try{
            $apiUrl      = 'http://53.2.0.210:8042/instances';
            $username    = 'KSHSEMARANG';
            $password    = 'Ksh3sm12g';
            $instances   = $array = explode(",", $request->instances);
            $credentials = base64_encode($username . ':' . $password);
            $pecahpasien = explode(".", $request->pasien);
            $data        = [];
            $index       = 0;
            foreach ($instances as $key => $i) {
                $ch = curl_init($apiUrl.'/'.$i.'/file');
                $fp = fopen(public_path("storage/DICOM/".date('Y-m-d')."-".$pecahpasien[0]."-".$request->noser."-".$index.".dcm"), 'w');

                curl_setopt($ch, CURLOPT_FILE, $fp);
                // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HEADER, 0);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                    'Authorization: Basic ' . $credentials,
                ));

                $response = curl_exec($ch);
                curl_close($ch);
                fclose($fp);

                DB::beginTransaction();
                $this->response = prosesDicom::create([
                    'dicoStuId'                     => $request->idstudi,
                    'dicoSerId'                     => $request->ID,
                    'dicoInstId'                    => $i,
                    'dicoPasId'                     => $pecahpasien[0],
                    'dicoPasNm'                     => $pecahpasien[1],
                    'dicoPasTglLahir'               => $request->lahirtgl,
                    'dicoPasTglStudy'               => $request->studitgl,
                    'dicoStudyNm'                   => $request->studinm,
                    'dicoImage'                     => "storage/DICOM/".date('Y-m-d')."-".$pecahpasien[0]."-".$request->noser."-".$index.".dcm",
                    'dicoSerCount'                  => $request->countser,
                    'created_by'                    => Auth::user()->username,

                ]);

                $countseries = prosesDicom::where('dicoSerId', '=', $request->ID)->count();
                if($countseries == $request->countser){
                    prosesDicom::where('dicoStuId', '=', $request->ID)->update([
                        'is_complete' => 1,
                        'updated_by'  => Auth::user()->username,
                    ]);
                }

                $dbdicomdata = prosesDicom::where('dicoImage', '=', "storage/DICOM/".date('Y-m-d')."-".$pecahpasien[0]."-".$request->noser."-".$index.".dcm")->first();
                $dicomFilePath = public_path($dbdicomdata->dicoImage);
                $outputFolder = public_path("storage/JpegDicom/");
                $jpegFilePath = $outputFolder . '/' . pathinfo($dicomFilePath, PATHINFO_FILENAME) . '.jpg';

                if (!file_exists($dicomFilePath)) {
                    throw new \Exception('DICOM file does not exist.');
                }
                if (!is_dir($outputFolder)) {
                    mkdir($outputFolder, 0777, true);
                }
                $pythonScript = public_path('apiorthanc.py');
                $command = "python {$pythonScript} {$dicomFilePath} {$jpegFilePath}";

                $output = shell_exec($command);
        
                // Check if the JPEG file has been created
                if (!file_exists($jpegFilePath)) {
                    throw new \Exception('JPEG file not created.');
                }

                prosesDicom::where('dicoId', '=', $dbdicomdata->dicoId)->update([
                    'dicoJpeg'               => "storage/JpegDicom/".pathinfo($dicomFilePath, PATHINFO_FILENAME) . '.jpg',
                    'updated_by'             => Auth::user()->username,

                ]);

                $this->message = "Berhasil Mengambil Data";
                DB::commit();
                $index++;
            }
        }
        catch (Exception $e) {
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
            $apiUrl      = 'http://53.2.0.210:8042/series';
            $username    = 'KSHSEMARANG';
            $password    = 'Ksh3sm12g';
            $series      = $array = explode(",", $request->series);
            $credentials = base64_encode($username . ':' . $password);
            $data        = [];
            $arrser      = [];
            $arrpas      = [];
            foreach ($series as $key => $r) {
                $ch = curl_init($apiUrl.'/'.$r);
    
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                    'Authorization: Basic ' . $credentials,
                ));

                $response = curl_exec($ch);
                $res      = json_decode($response, true);

                $getdata = prosesDicom::where('dicoSerId', '=', $r)->first();
                if(empty($getdata)){
                    array_push($arrser, $res);                    
                }
                curl_close($ch);
            }
        array_push($arrpas, $request->patient);
        $data = array_merge($arrser, $arrpas);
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
                $getdata   = prosesDicom::where('dicoStuId', '=', $r)->where('is_complete', 1)->first();
                if(empty($getdata)){
                    array_push($study, $res1);                    
                }
            }

        return DataTables::of($study)
            ->make(true);
    }

    public function tableImage(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('');
        }
        $data = Prosesdicom::all();
        return DataTables::of($data)
        ->addColumn('btn', function ($data) {
            $btn = '<center>' .
            '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
            '<a href="' . url('dicomreader/viewer/' . $data->dicoId) . '" target="_blank" style="color:blue;" title="Print QR"><center><i class="icon-printer"></i></center></a>'.
            '</div>' .
            '</center>';
            return $btn;
        })
        ->rawColumns(['btn'])
        ->make(true);
    }

    private function convertJpeg($dicompath, $jpgpath)
    {
        Artisan::call('convert:dicom-to-jpeg', [
            'input_dicom' => $dicompath,
            'output_folder' => $jpgpath,
        ]);

        // Return a response
        return response()->json([
            'message' => 'DICOM to JPEG conversion successful!',
            'output_folder' => $jpgpath,
        ]);
    }
}
